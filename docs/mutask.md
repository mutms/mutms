# MuTMS tasks (mutask)

Mutask is a small task framework for MuTMS plugins. It complements Moodle scheduled and adhoc tasks,
which are used only as triggers, and takes over the parts they do not handle well: concurrency,
merging of repeated requests, requests arriving during a run, long runs, history per item and
splitting of work by item and subitem.

It combines established techniques (claims with renewable expiry, serialisation per key,
coalescing of requests) with idempotency and subitems as first-class concepts.

Idempotency is the foundation. When running a task again only recalculates the same result
from current data, it does not matter how many requests arrive, when exactly they are written
or which run picks them up - duplicates can be merged, requests can wait until the end of
the request and one run can cover everything queued before it. Write new tasks as idempotent
whenever possible, jobs are the exception for work that must happen exactly once.

## Concepts

- **Task class** - extends `tool_mulib\mutask`, lives in `<component>\mutask\` namespace
  (test fixtures in `<component>\tests\mutask\`).
- **Idempotent task** - running it twice gives the same result, the result depends only on
  current data, `itemid` and `subitemid`. Queued entries are merged, there is no job data.
  This should be the default choice for synchronisation style cron jobs.
- **Job** - non-idempotent task, each queued entry is executed exactly once, in `timeeffective`
  and `id` order, with optional JSON data. Pass ids in the data, not copies of records.
- **Item** - `itemid`, one record in `tool_mulib_mutask` per task class and item. The meaning of
  the item is defined by the class, for example `tool_mucohort.id`; 0 means the task is not item
  specific. Different items run in parallel, everything of one item runs serially.
  A global task may be split per tenant by its producer with `itemid = tenantid`, 0 then means
  data outside of tenants.
- **Subitem** - optional `subitemid` limiting one run of the item, for example
  `tool_mucertify_certification.id` of a global recertification task. NULL means a full run,
  a full run covers all subitems.

## Queue

Table `tool_mulib_mutask_queue` is both the queue and the execution history. The state of an entry
is given by `claim` and `timedequeued`:

| claim | timedequeued | state |
|-------|--------------|-------|
| NULL  | NULL         | queued, may still be cancelled |
| set   | NULL         | running |
| set   | set          | executed, `errorjson` tells if it failed |
| NULL  | set          | not executed: cancelled or covered by another run |

An entry is due when `timedequeued IS NULL AND claim IS NULL AND timeeffective <= now AND
(timetoignore IS NULL OR timetoignore > now)`. This condition and the meaning of the columns
are a stable contract, external tools may read the tables directly (never write).

## Claims

Each run is identified by a UUIDv7 claim stored in `tool_mulib_mutask.claim` together with
`timeclaimexpires`, and in the executed queue entry. Claims are obtained with a conditional
UPDATE and a read-back, a mutask that is already claimed is skipped, never waited for.
An expired claim is taken over by the next dequeuer only if both the claim and its expiration
time are unchanged since the dequeuer read them, the entry of the expired run is then dequeued
with a "claimexpired" error. A running task may extend its claim at any time, even after it
expired, as long as nobody took it over. Each entry gets exactly one attempt.
Moodle locks are not used at all.

The claim is also a correlation id: the start and end of each run are written to the trace and,
when `tool_mulib/mutaskerrorlog` is enabled, to the PHP error log.

## Writing a task class

```php
namespace tool_example\mutask;

final class credits extends \tool_mulib\mutask {
    public static function is_idempotent(): bool {
        return true;
    }

    protected function execute(int $itemid, ?int $subitemid, ?array $data, \progress_trace $trace): ?array {
        // Recalculate credits of item $itemid, only $subitemid if not null.
        return ['updated' => $count]; // Stored in debugjson.
    }
}
```

Hooks that may be overridden:

- `get_initial_time_limit()` - initial claim duration and PHP time limit, default 10 minutes.
  Long runs call `$this->extend_time_limit()` between steps, so the limit needs to cover only
  the longest step (usually the slowest query), not the whole run. When the claim was taken
  over in the meantime, `extend_time_limit()` throws `claim_lost_exception` and the run stops.
  It may be called as often as needed, for example after every record, the claim is updated
  in the database only after a third of the requested time passed.
- `get_subitem_limit()` - idempotent only, default null. When more due subitems are waiting,
  one full run is executed instead.

Rules for `execute()`:

- Write it "cron like": never rely on the current user, never leave transactions open,
  tasks run as the cron user with an empty session and site language. A task may act as
  another user with `\core\cron::setup_user($user)`, it must switch back with
  `\core\cron::setup_user(null)`. Open transactions are always rolled back and the cron user
  restored; if `execute()` did not throw, they are recorded as error with a debugging message.
- Never throw exceptions for expected conditions. Failed entries are never retried,
  the exception is recorded in `errorjson`, reported by the dequeuer and processing continues
  with other entries. Code must not fail.
- All writers of the data must be in the task. Claims coordinate only mutask runs, other
  code writing the same data is not coordinated. Single row races in web requests can be
  handled with `mudb::insert_record_if_missing()` and `mudb::upsert_record()`.

## Producers

All producers, dequeuing from plugin code and status queries use the manager service
`$manager = \core\di::get(\tool_mulib\mutask_manager::class)`, class names are passed as `X::class`.

- `$manager->process_idempotent($classname, $itemid, $subitemid)` - recommended way to request processing
  of idempotent tasks as soon as possible. Nothing is added when an unclaimed queued entry
  already covers the request (same subitem or full run).
  Inside transactions the request is written immediately and committed or rolled back together
  with the change; the entry is tagged with a UUIDv7 of the transaction (`transactionuuid`),
  repeated requests of the same transaction reuse it and dequeuers ignore it. Core has no commit
  hooks, so the next manager call or shutdown outside of the transaction finalises it
  (clears the UUID, makes it effective now and queues adhoc processing). The process may reuse
  the entries in its next transaction until then, so the sweeper finalises only committed entries
  left behind by killed processes, after one hour (`dequeuer::TRANSACTION_TIMEOUT`).
  Web requests buffer by default and write everything at the end of the request, the dequeuer
  buffers during each task run and writes after it, other CLI and cron bulk operations call
  `start_buffering()` first. `flush()` writes the buffer and stops buffering,
  web code may call it to disable buffering in special cases. Buffered requests are merged,
  full requests replace subitem requests of the item, items with more subitems than
  `get_subitem_limit()` become full requests and one adhoc task is created per item.
  Remaining buffers are flushed during shutdown (the normal case in web requests), unless
  a transaction was left open - then they are dropped with an error log entry, the items get
  synchronised later anyway.
- `$manager->queue_idempotent($classname, $itemid, $subitemid)` - idempotent tasks without adhoc processing,
  deduplicated and transaction aware like `process_idempotent()`. Cron code uses it when the entries
  are processed by its own `dequeue()` right after.
- `$manager->queue_job($classname, $itemid, $subitemid, $data, $timeeffective, $timetoignore)` - jobs.
  May be called inside transactions, the entry is rolled back together with other changes.
  Entries not started before `timetoignore` are never processed. Future jobs may be pre-created by
  producers, change them with `cancel_job()` and a new `queue_job()`.
- `$manager->process_job($classname, $itemid, $subitemid, $data)` - `queue_job()` plus one adhoc
  task processing the item as soon as possible.
- `$manager->dequeue($classname, $itemid)` - process entries of the class, supposed to be called only
  from Moodle cron tasks of the plugin, usually scheduled tasks that queue their periodic work.
  No new entry is started after the site setting `tool_mulib/mutaskmaxtime`.
- `$manager->cancel_job($classname, $queueid)` - cancel a queued job that was not started yet.
- `$manager->get_last_clean_run($classname, $itemid, $subitemid)` - start time of the last
  successful run covering the item or subitem.
- `$manager->is_pending($classname, $itemid)` - true if the item has a queued or running entry,
  for status displays.

Mutask never schedules anything by itself, never retries and does not know anything about tenants.
Due entries are processed however late, backlogs after outages are an operational problem
solved by running more dequeuers.

### Event observers

Event observers are the typical producers of idempotent requests, they only map the event
to an item and request processing:

    public static function cohort_member_added(\core\event\cohort_member_added $event): void {
        \core\di::get(\tool_mulib\mutask_manager::class)->process_idempotent(sync::class, $event->objectid);
    }

The observer stays cheap and a failing synchronisation cannot break the code that triggered
the event. Bursts of events are merged - web requests and mutask runs buffer the requests,
so for example nested cohort changes are synchronised once per item. Observers may be internal
or not, inside transactions the request is committed or rolled back together with the change.

## Dequeuers

- Scheduled tasks of plugins, usually filtered to their own class.
- Adhoc task `tool_mulib\task\mutask_process_asap` started by `process_idempotent()`, `process_job()`
  and transaction finalisation.
- Scheduled task "Sweep advanced task queue" (`tool_mulib\task\mutask_sweep`), every 20 minutes
  by default, processes the oldest due entries of all classes for at most
  `tool_mulib/mutaskmaxtime`. It occupies one cron runner for that time.
- CLI `admin/tool/mulib/cli/mutask_dequeue.php` with `--classname`, `--itemid`, `--maxtime`
  and `--maxtasks`, see below.

Cron dequeuers are only a baseline: they share cron runners with everything else and stop
after `tool_mulib/mutaskmaxtime`. Busy sites should run CLI dequeuers next to cron, the CLI time
limit is decided by whoever runs it. The report "Advanced task queue" (Site administration >
Server > Advanced tasks, tool_mureport) is the starting point for admins to see whether the site
keeps up with sync requests and jobs.

Failures never stop dequeuing, failed entries are recorded in the queue and listed
in the result of the dequeuer. Scheduled and adhoc dequeuing tasks do not fail because
of failed entries, failures are printed in task logs.

### CLI for orchestrators

`--json` prints only one JSON object on stdout, progress goes to stderr:

    {"executed": 10, "failed": 1,
     "failures": [{"classname": "...", "itemid": 3, "subitemid": null, "claim": "<uuid>"}]}

`--status` adds the state of the whole queue regardless of filters:

    "status": {"dueentries": 5, "duemutasks": 2, "running": 1, "nexteffective": 1765000000,
               "classes": {"<classname>": {"dueentries": 5, "duemutasks": 2, "running": 1,
                                           "nexteffective": null}}}

`duemutasks` is the number of additional dequeuers that could run in parallel now,
`nexteffective` is the earliest future `timeeffective`. `--maxtasks=0 --status --json`
only reports the state.

Exit codes: 0 no failures, 1 some entries failed, 2 processing error (invalid options,
database problems); with `--json` errors are printed as `{"error": "..."}`.
The orchestrator decides what to do with failures, failed entries are never picked again.

Dequeuing is not allowed inside transactions and with an active session. It runs only in CLI
and cron, web pages must emulate CLI like `admin/cron.php` (`WEB_CRON_EMULATED_CLI`).
The dequeuer switches to the cron user before and after each task.

Entries effective after the dequeuing started are left for the next dequeuing, so tasks that
request more work (including their own items) cannot keep one dequeuing busy forever.

Every dequeuing has a time limit, processes must end regularly to drop stale in-memory caches.
Any number of dequeuers may run in parallel, claims prevent overlapping runs.

Idempotent runs dequeue all due entries they cover right after obtaining the claim, before
any data is read. Entries queued later stay in the queue for the next run, so no change can be
lost and coverage does not depend on clocks.

## Clocks

All times come from `\core\clock`. Multi-node sites must run NTP like the rest of Moodle.
Correctness does not depend on clocks: coverage is by visibility, ownership by claim equality
and ties are ordered by `id`; clock skew only shifts due times and the one hour timeout
of unfinalised transaction entries.

## Cleanup

Scheduled task `tool_mulib\task\mutask_cleanup` deletes skipped entries after
`tool_mulib/mutaskskippedretention` (7 days) and executed entries after
`tool_mulib/mutaskretention` (30 days), the latest successful run of each item and subitem is
always kept. Records of task classes that do not exist any more are deleted.

## Testing

Dequeuing refuses to run inside transactions, PHPUnit tests must call
`$this->preventResetByRollback()`. Use `$this->mock_clock_with_frozen()`
to control time, simulate concurrency by writing claims and `timeclaimexpires` directly.
