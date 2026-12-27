<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon

/**
 * Process due mutask queue entries and print the state of the whole queue.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mulib\local\mulib;
use tool_mulib\local\mutask\dequeuer;
use tool_mulib\mutask;

define('CLI_SCRIPT', true);

/** @var stdClass $CFG */

require(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/clilib.php');

[$options, $unrecognized] = cli_get_params(
    [
        'classname' => null,
        'itemid' => null,
        'maxtime' => 300,
        'maxtasks' => null,
        'json' => false,
        'status' => false,
        'help' => false,
    ],
    [
        'h' => 'help',
    ]
);

if ($unrecognized) {
    $unrecognized = implode("\n  ", $unrecognized);
    cli_error(get_string('cliunknowoption', 'admin', $unrecognized));
}

if ($options['help']) {
    $help = <<<EOT
Process due mutask queue entries.

The script exits when nothing is due or when a limit is reached, it is intended
to be started repeatedly by cron or by an orchestrator. Failed entries are recorded
in the queue and processing continues, failed entries are never retried.

Exit codes: 0 no failures, 1 some entries failed, 2 processing error.

With --json the only output on stdout is one JSON object with executed and failed
counts and failures list (classname, itemid, subitemid, claim), the progress is
printed to stderr. On processing error the object contains only an error property.
With --status the object contains also status property with dueentries,
duemutasks, running and nexteffective of the whole queue and also per mutask
class in classes property.

Options:
--classname=CLASS        Process only entries of this mutask class
--itemid=ID              With --classname process only entries of this item
--maxtime=SECONDS        No new entry is started after this time, default 300
--maxtasks=NUMBER        Maximum number of executed entries, 0 means nothing is executed
--json                   Print result as JSON object
--status                 Add state of the whole queue to result
-h, --help               Print out this help

Examples:
\$ php public/admin/tool/mulib/cli/mutask_dequeue.php
\$ php public/admin/tool/mulib/cli/mutask_dequeue.php --maxtasks=0 --status --json
\$ php public/admin/tool/mulib/cli/mutask_dequeue.php --classname='tool_mucohort\\mutask\\sync' --maxtime=600

EOT;
    echo $help;
    exit(0);
}

$json = (bool)$options['json'];

/**
 * Print processing error and exit.
 *
 * @param string $message
 * @param bool $json
 */
function tool_mulib_mutask_dequeue_error(string $message, bool $json): void {
    if ($json) {
        echo mulib::json_encode(['error' => $message]) . "\n";
        exit(2);
    }
    cli_error($message, 2);
}

$classname = $options['classname'];
if ($classname !== null) {
    if (!is_string($classname) || !mutask::is_valid_classname($classname)) {
        tool_mulib_mutask_dequeue_error('Invalid mutask class name.', $json);
    }
}
$itemid = null;
if ($options['itemid'] !== null) {
    if ($classname === null) {
        tool_mulib_mutask_dequeue_error('Option --itemid requires --classname.', $json);
    }
    if (!is_numeric($options['itemid']) || (int)$options['itemid'] < 0) {
        tool_mulib_mutask_dequeue_error('Option --itemid must be a non-negative number.', $json);
    }
    $itemid = (int)$options['itemid'];
}
if (!is_numeric($options['maxtime']) || (int)$options['maxtime'] <= 0) {
    tool_mulib_mutask_dequeue_error('Option --maxtime must be a positive number of seconds.', $json);
}
$maxtime = (int)$options['maxtime'];
$maxtasks = null;
if ($options['maxtasks'] !== null) {
    if (!is_numeric($options['maxtasks']) || (int)$options['maxtasks'] < 0) {
        tool_mulib_mutask_dequeue_error('Option --maxtasks must be a non-negative number.', $json);
    }
    $maxtasks = (int)$options['maxtasks'];
}

\core\cron::setup_user();

if ($json) {
    // Keep stdout for the JSON result only.
    $trace = new class extends progress_trace {
        /**
         * Print progress to stderr.
         *
         * @param string $message
         * @param int $depth
         */
        public function output($message, $depth = 0) {
            fwrite(STDERR, str_repeat('  ', $depth) . $message . "\n");
        }
    };
} else {
    $trace = new text_progress_trace();
}

try {
    $result = (object)['executed' => 0, 'failed' => 0, 'failures' => []];
    if ($maxtasks !== 0) {
        $result = dequeuer::dequeue($classname, $itemid, $maxtime, $maxtasks, $trace);
    }
    $status = $options['status'] ? dequeuer::get_status() : null;
} catch (Throwable $ex) {
    tool_mulib_mutask_dequeue_error(get_class($ex) . ': ' . $ex->getMessage(), $json);
}

$exitcode = $result->failed ? 1 : 0;

if ($json) {
    $output = [
        'executed' => $result->executed,
        'failed' => $result->failed,
        'failures' => $result->failures,
    ];
    if ($status) {
        $status->classes = (object)$status->classes;
        $output['status'] = $status;
    }
    echo mulib::json_encode($output) . "\n";
    exit($exitcode);
}

echo "Executed: {$result->executed}, failed: {$result->failed}\n";
if ($status) {
    $format = function (\stdClass|array $s): string {
        $s = (object)$s;
        $next = ($s->nexteffective === null) ? '-' : date('Y-m-d H:i:s', $s->nexteffective);
        return "due entries: {$s->dueentries}, due mutasks: {$s->duemutasks}, running: {$s->running}, next effective: {$next}";
    };
    echo 'Queue ' . $format($status) . "\n";
    foreach ($status->classes as $class => $classstatus) {
        echo "  {$class} " . $format($classstatus) . "\n";
    }
}
exit($exitcode);
