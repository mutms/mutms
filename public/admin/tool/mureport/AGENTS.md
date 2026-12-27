# tool_mureport - MuTMS report engine

Report engine and end-user report UI of MuTMS plugins. This file is the reference for building reports with
finished features; `docs/plan.md` has open work and design decisions of unbuilt features, read it before adding
anything new. Features for users are described in `README.md`.

## Not core_reportbuilder

mureport looks like Moodle report builder on purpose (system reports, entities, columns, filters, fluent calls),
but nothing is shared or compatible. Never import `core_reportbuilder` classes into mureport code and never pass
them to mureport APIs, method names with the same meaning may have different signatures.

## Namespaces

Same pattern as muform in tool_mulib: one `<component>\mureport\` namespace in every plugin, no `local`.
Root classes are what authors extend and use, each family is a root class plus a namespace of the same name,
plugins add classes into the same family namespaces in their own component.

```
tool_mureport\mureport\
  base                        shared definition base of system reports and datasources
  system_report               + system_report\{test_fixture_users,reports,mutask_queue}
  entity                      + entity\{user,report,mutask,mutask_entry}
  filter                      + filter\{text,email,number,select,checkboxes,picker,boolean,date}
  formatter                   + formatter\{text,integer,decimal,timestamp,boolean,enumeration,callback}
  export_value, writer        + writer\{xlsx,ods,csv,html,pdf}
  column, join, action, bulk_action
  request, query, result, cell
  row
  util\{registry,overlay,configuration,query_parts,saved_filters,preferences,export}
tool_mureport\picker\filtervalue\{base,report_filter}   picker family of present filter values
tool_mureport\route\api\webui\report       rows, refresh, structure, filteroptions, saved filters, preferences, export routes
tool_mureport\route\api\webui\configure    configuration editor routes
tool_mureport\output\report_full      full report UI shell, rows are loaded by js/esm/src/report.ts
tool_mureport\output\report_configure configuration editor shell, js/esm/src/configure.ts

tool_muprog\mureport\
  entity\{program,allocation,request}
  system_report\{programs,program_allocations,program_requests,user_programs}
```

- Entities are often repeated in one report (learner and allocator users): the alias and `entity::set_title()` name the
  role, filters set only a category within the entity (`set_category()`), the report prefixes groups and repeated
  titles with the entity title in the UI structure.
- Entities never build all columns or filters: `get_column_names()` / `get_filter_names()` list names and
  placeholders only, protected `define_columns($selector)` / `define_filters($selector)` return the items of one
  selector without any checks (a `match`, every arm returns an array: one item, the items of a group, the new
  item for an old name, `[]` for unknown selectors), `get_selector_columns()` / `get_selector_filters()` define
  each selector once and keep the instances, `get_column($name)` / `get_filter($name)` return one item. Arms
  reusing other selectors call `get_selector_columns()`, so instances stay shared. Checks are closures
  evaluated by the report after definition: `set_available()` (site, no user, for example profile field cached
  and ready) and `set_allowed()` (viewer).
- Placeholders (groups such as `allprofilefields`, dynamic columns from constraints): in definition-only mode the
  selector returns exactly one placeholder item named as the selector (`create_placeholder_column()`,
  `column::TYPE_PLACEHOLDER`, `filter\placeholder`), otherwise zero or more real items, never a placeholder.
  Entities know the mode of their report (`is_definition_only()`, set when the report adds the entity).
- Entity aliases are real SQL aliases of the entity source (`[a-z][a-z0-9]*`, no SQL reserved words, the users
  report uses `auser`), helper tables of an entity use `alias_suffix`. Column and filter ids are `alias:name`.
- One report instance through the whole lifecycle, nothing is called "state" or "reference": system reports have
  their own `public static function make_instance(...): self` (parameters = constraints, calls
  `from_constraints()`), pages do `$report = users::make_instance(); $report->require_access();
  $report->init_page();` (static `get_url()`, or the URL with constraint parameters for reports that need
  constraints, `get_url()` returns null for them) and render `output\report_full`, routes do `registry::make_report()` +
  `require_access()`. `make_definition()` makes the same report without constraints for listing selectors,
  columns, filters and defaults (editors, tests); constraints, access, resolving and queries throw there.
  Reports implement protected `check_access()` (capabilities only, login is done) and optionally
  `get_context()` / `is_guest_allowed()`. Pages never call `require_login()` and never read `sfid` themselves;
  `$report->get_cached_record($table, $id)` returns cached records for headings.
- The constructor calls `define()`: entities, joins, fixed restrictions, row factory, multi-search label, bulk actions and defaults,
  it never reads constraints. Defaults are selectors, not columns: `set_default_columns()` / `set_default_filters()`
  list `alias:name` of entity items, entity groups (`auser:allprofilefields`) or the report's own selectors, optionally
  with flags (`'auser:email' => ['checkcolumn' => false]`). Reports override `define_columns()` / `define_filters()`
  with a `match` for their own selectors (`auser:identityfields`, dynamic columns, always `alias:name`) and for changes
  of entity columns (extra fields, formatters), `parent::` otherwise, and add their own selectors to
  `get_column_names()` / `get_filter_names()`; each selector is defined once. Entity items a report must never offer are
  removed in `define()` with `remove_columns()` / `remove_filters()` (ids of items or groups, items disappear from their
  groups too): administrators cannot add them and stored selectors are skipped. The report is resolved on first use of
  columns, filters or the query: `apply_constraints()` (restrictions from constraints), default selectors → items
  (duplicates and unknown selectors skipped, a stored selector never breaks the report) → flags → checks.
- Formatters receive `cell` (value, fields, column, `get_row()`), action callbacks receive the actions column
  fields and `row` (key, fields of present columns, entity keys and contexts via `get_context($alias)`), never
  loose records. Records shared by many rows (the program of allocations) come from `row::get_cached_record()`,
  the report cache, never per-row records (the cache lives as long as the report, exports go through all rows).
  Reports may set a row factory with report specific per-row helpers (`set_row_factory()`,
  subclasses reach the definition through protected `row::get_report()`), MuTMS code avoids them.
- Row actions live in actions columns (`column::TYPE_ACTIONS`, `create_actions_column()`, `add_action()`), an ordinary
  selector, so overlays remove, move or add them. Entities offer column `actions` with everything the callbacks need in
  the column fields, so it works for any entity of the report (learner and allocator users, rows without the joined
  record get no actions); reports add actions and fields to entity actions columns or drop some (`remove_actions()`, `remove_all_actions()` when replacing them all, also actions the viewer is not
  allowed to use) in
  their `define_columns()`, or define own actions columns there. Actions columns are not sortable or exported, the
  header title is for screen readers only unless the `showtitle` flag is set (several actions columns in one report).
  Actions define only the UI (`set_available()`, `set_url()`, `set_allowed()`, fields come from the column); scripts
  live in `action/<entity>/<action>.php` of the plugin owning the UI and answer `['changed' => 'rows']`, `['changed'
  => 'page']` or `['changed' => 'reload']` (the whole browser page, when page content outside the report changes)
  through the muform handler.
- Formatters (no "renderers"): `display(cell)` HTML for screen and `export(cell): export_value` for all files
  (spreadsheets, CSV, HTML, PDF), export defaults to the column type value (`export_value::from_cell()`).
  Columns pick one by stable id (`add_formatter($id, display closure, ?export closure, ?title)`,
  `set_default_formatter()`). Formatters with a title are offered in the column settings of the configuration editor when
  there are at least two and the default is one of them ("Display", stored as `formatter` in the column entry of the overlay, a choice the column does
  not offer any more falls back to the code default); timestamps offer Date and time / Date, users full name Name, Linked
  name, Picture and name, Picture, name and status. Titles are for formatters that make sense to switch, not for every
  formatter.
  Formatters may declare options (`get_options()`: name => title, default, choices; `with_options()` returns the
  formatter with the values), shown as selects next to "Display" and stored as `format: {name: value}` in the column
  entry, values not offered by the shown formatter are ignored, changing the formatter clears them. Timestamps offer
  `core_langconfig` date formats (date or date and time by the formatter, never custom strftime strings), labelled with
  the sample 23 March 16:05 of this year in the viewer timezone (`timestamp::get_sample_time()`). Exports read rows in chunks by keys (`query::export_chunks()`), writers stream
  and are 100% ours, no Moodle dataformat or OpenSpout.
- Row templates (`set_row_template($template, fn(row, cells): array template data)`): reports whose rows do not fit one cell per
  column render each report row with a mustache template that outputs its `<tr>` elements, shown as a `<tbody>` of
  their own below the normal column headers (sorting, filters, paging and exports unchanged, exports use the
  formatters); such reports render their own row menus - no actions columns, no bulk actions. Row content that changes
  data without a muform dialog of a row action dispatches the bubbling `tool_mureport:changed` event (detail
  `{changed: 'rows' | 'page' | 'reload'}`) from an element inside the row.
- Text to the browser is HTML: plain text through `clean_string()` (not `s()`); exports are plain UTF-8
  (`export_value::text()`, `text_from_html()` for HTML labels); search and filter values stay as typed.
- Filter values: operands `value`, `values`, `from`, `to` with the same meaning in all types, optional `mode`
  (missing = default mode, never stored); types implement `clean_operands()`, multi value types accept a single
  `value` too. Keep stored values compatible when changing filter types.
- Picker filters (`filter\picker`) for long lists of values (countries, categories, programs): the chip editor lists
  picked values and opens the tool_mulib picker panel (`tool_mulib/picker/panel`) of the `filtervalue` family,
  which offers values present in rows the viewer may see (report restrictions decide, user filters ignored, at most
  `query::MAX_PRESENT_VALUES`), searched in labels. `set_labels(fn(array $values): array)` labels only the
  listed values, `set_integer_values()` for record ids. Short lists use `select` or `checkboxes`; reports never
  import muform modules.
- Date filters (`filter\date`): After and Before inputs (`tool_mulib/date/input` with the tool_mulib date panel,
  settings from `date_util::get_picker_settings()`) and Today / This week / This month / This year buttons setting
  After to the start of that day, week, month or year in the user's timezone and clearing Before (open ended, saved
  filters never get outdated); the chip shows dates with `formatDate()`.
- Row actions: icon and title in the kebab menu (never icon only), the pix icon is optional, actions without
  icon get a spacer. `set_destructive()` for actions that delete data or make it hard to restore: red, last
  after a divider, always with confirmation; reversible actions (suspend) stay neutral.
- Bulk actions: separate from row actions, `bulk_action` definitions live in entities
  (`entity\user::get_bulk_actions()`), reports pick them with `add_bulk_actions($definitions, $names)`; the
  viewer picks the bulk action first, checkboxes then select keys of its entity (joined entities too, repeated
  keys are one selection, rows without the joined record are not selectable).
  Bulk scripts (`action/<entity>/bulk<action>.php`) are ordinary muform dialog forms with their own
  `require_capability()`: the posted ids from `tool_mulib\muform\util\initial_values::get_ids()` are only the
  default of a picker element (`userpickermany` with a source of eligible users, editable before submit),
  submit uses the element value and checks each record again, queues `\core\notification` messages (toasts)
  and answers `['changed' => 'page']`. Bulk actions are allowed only with the same capability.
  Checklist for a new bulk action (first example: suspend/unsuspend users, revisit with more examples):
  - the selectable check and the picker source accept exactly the same records (one record the picker
    refuses, for example an unconfirmed user, empties the whole default selection);
  - the script never reads request parameters itself, only `initial_values::get_ids()` and `$form->get_data()`;
  - explicit `require_capability()` at the top of the script, the picker source check is not enough;
  - plural titles of their own ("Suspend user accounts"), never the single row action strings;
  - tests: selectable flags (PHPUnit on the report), picker source, Behat through the real UI.
- Sorting is stored as `{column, sort, direction}`, columns offer named sorts (`add_sort()`, any number of SQL
  expressions, direction is not part of a sort), keep sort names stable: an unknown sort falls back to the column
  default, an unknown column is dropped. The row key is always the final tie-breaker, NULLs sort last on all
  databases. Users full name sorts follow the site setting `tool_mureport/userorder`.
- Rows and joins: rows of the main entity are the report rows (group members for a group members report), entities are
  not tables: the report decides the source of rows of every entity (`set_main_entity($entity, $source)`, `join`
  `source`), entities only suggest a default (`get_default_source()`, `new sql('{user}')`), sources are written as in
  FROM, tables or derived tables in parentheses (`get_key()` names their key field, parameters prefixed by the alias),
  all joins are added unless marked `lazy: true` (then only when a declared alias uses them), the builder never guesses
  cardinality. Row keys (`[0-9a-z_-]`, main entity key by default, `set_rowid()` when a join adds rows) must be unique,
  that is the developer's responsibility; `rowid` is a reserved column name. Names of columns, filters, aliases and
  constraints are `[a-z][a-z0-9]*`, at most 50 characters (`base::MAX_NAME_LENGTH`).
- Muted rows (archived, draft, rejected or revoked records shown in grey): `set_row_muted($condition, $aliases)` in
  `define()`, an SQL condition selected for every row whatever columns are present, never a PHP callback over row
  fields; exports ignore it, the state must also be visible in a column. No other row styling.
- Restrictions (`add_restriction()`, invisible scope and security, in `apply_constraints()` when they use
  constraints) and constraints (`make_instance()` parameters, what the viewer looks at) fail closed and are
  re-applied by every route; filters only narrow. Row keys and filter values from clients are locators only.
- Constraint helpers, all fail closed (missing value, record or context means no rows): `get_constraint_record()`,
  `get_constraint_context()`, and in `apply_constraints()` `add_constraint_restriction($name, $alias, $field)`
  and `add_context_restriction($alias, ?context, $subcontexts = true)` (entity context or its subcontexts).
  Constraint classes are extracted later from real reports.
- Always empty reports: `set_always_empty($message)` in `apply_constraints()` when the scope is known empty
  ("You have no subordinates"), the fail-closed helpers and capability restrictions without the capability in
  any context set it too. `is_always_empty()` resolves restrictions only (plus one context map query per
  capability restriction), never report rows; blocks, links and navigation use it after access checks,
  `report_full` shows the message instead of the table.
- Capability restrictions: `add_capability_restriction($alias, $capability)` keeps rows where the viewer has the
  capability in the row's own context (`entity::get_context_sql()`), evaluated in SQL through the tool_mulib
  context map at resolve time; course is the finest level, row actions still check in PHP.
- Multi-search (the search box): offered filters with the `multisearch` flag
  (`set_default_filters(['auser:email' => ['multisearch' => true]])`) whose filters support it
  (`filter::supports_multisearch()`: text filters, number filters with `set_multisearch()` for exact integer ids
  such as `auser:id`); every word (max 10) must match one of them via `get_multisearch_sql()`. Filter access checks
  and custom titles apply exactly as for chips, filters that are not offered are never searched. Label from
  `set_multisearch_label()`, settings `multisearch` (on by default) and `multisearchlabel` override it. Values are
  matched as stored (bound parameters, never `clean_string()` or entity decoding); words split also on `& < > " '`.
- Filter state: browser `sessionStorage` per report, constraint values, user and login session, the server is
  stateless and gets the full state with every request. Reset returns to the report defaults, preferences and
  bulk selection stay. Report defaults: `set_preset_filters()` (filters shown with values), `set_default_sorting()`.
- Saved filters store filter values only, never sorting, multi-search text or constraints; they are cleaned on every
  load and anything wrong (removed filters, rejected values, broken JSON) becomes a visible problem, never an
  exception; no upgrade step ever migrates them. Bookmarks use `?sfid=`, the main report of a page owns the URL.
- Preferences are Moodle user preferences shared by all reports (`tool_mureport_pagesize`), never which rows.
- Exports: CSV escapes formulas in texts, XLSX and ODS write typed cells (data never becomes a formula), dates
  in the exporting user's timezone, rows read in chunks by keys, interactive time limit `export::TIME_LIMIT`.
- Presence and cell visibility: reports skip columns and filters that are not available or not allowed (also in
  preset filters, default sorting and multi-search), saved filters naming them show a problem. Values hidden for some
  rows use `column::set_cell_visibility(fn(stdClass $fields, row $row): bool)`: hidden cells are never formatted,
  screen and exports show "Hidden"; sorting needs `set_sort_allowed()` (viewer may see all values), filters use
  `set_allowed()` the same way. These are defaults, not enforcement: flags of default selector entries
  `checkcolumn`, `checkcell`, `checkfilter` (integrations in code, administrators in configured reports),
  availability is always checked. One column per value, never variants with and without checks.
  User fields follow Moodle user details (`entity\user::set_column_privacy()`): identity-only fields need
  `showuseridentity` with `moodle/site:viewuseridentity` or `moodle/user:viewalldetails` (system context),
  username needs `viewalldetails`, email cells follow each user's `maildisplay` like profiles.
- Dynamic items are named `prefix:item` (`profilefield:shortname`), their groups are placeholders
  (`allprofilefields`); keep item names stable, they are stored in saved filters, renamed items keep their old
  name as a selector.
- Configured system reports: `tool_mureport_report.columnsjson` / `filtersjson` hold lists of
  `{selector, checkcolumn, checkcell, showtitle, title}` / `{selector, checkfilter, multisearch, title, preset, presetvalue}`
  replacing the code defaults completely, null means defaults; `title` is an optional template, `{$a->title}` is
  the original title (also for each item of a placeholder). A configured filter list carries its own presets
  (the first change copies the code presets), presets are relaxed: unknown or not allowed filters are skipped,
  values the filter rejects are ignored and the chip is shown without value; code presets keep throwing.
  Presets are only for people looking at the report, never for scheduled reports (they store their own filter
  values). Column order is manual, added filters go to their place in `get_filter_names()` order.
  `settingsjson` holds changed report settings (`export`, default from `set_export_allowed()`, enforced by the
  export route; `multisearch` and `multisearchlabel`); `revision` changes with every edit. Stored lists never break a report: broken entries and
  unknown selectors are skipped, preset filters, default sorting and multi-search flags of filters not
  supporting it are skipped (code defaults keep throwing). Editing is `util\overlay` single item operations with
  revision checks, `util\configuration::export()` is the editor data. Capability
  `tool/mureport:managesystemreports`, editors use `registry::make_definition($reportid)`; filter option callbacks
  must work without constraints (report definition) for preset values.
- Report tools menu in the report footer (only with items): Configure report, Open configuration page, Show
  report SQL (`base::can_debug_sql()`: developer debugging and `moodle/site:config`, checked by the routes). The
  `/report/debugsql` route only builds the count and page SQL (`query::get_debug_sql()`, executable text from
  `sql::export_debug_query()`), never runs it; the rows route answers database errors as `dberror` to the same
  users (the report shows them with the SQL button), everybody else gets the normal error. With developer
  debugging the rows answer has `performance` (query and format ms, DB reads, peak MB) shown in the footer.
- Configuration editor (`js/esm/src/configure/`, lazy loaded): one React app used in a card above the report
  ("Configure report" in the report tools menu, `structure.configurable`, open state in `sessionStorage`) and on
  `management/configure.php` (no report, reports needing constraints or broken ones). Sections Columns (tabs in report
  order, drag or move buttons, details of the selected tab, "+" tab adds), Filters (cards grouped by entity, switches
  for offered, preset and checks, preset values in the chip value editors) and Settings; above the report one section
  is open at a time, the configuration page has all expanded. Every change is saved at once through
  `route\api\webui\configure` with the current revision, changes are queued, conflicts answer the fresh configuration with
  an error. On report pages each change reloads the structure (`/report/structure`) and rows unless "Reload report
  after each change" is off (large reports), the session filter state stays. Resets use the `action/report/reset.php`
  dialog, the reports list (`management/reports.php` is itself the system report `reports`) links to
  `management/configure.php`.
- Profile fields come from the tool_mulib profile field cache (`docs/profilefields.md` in tool_mulib), records from
  the DI service `profilefield\fields`: names list all supported fields, only cached and ready ones are available.
  Report level in system context: visible to everyone → always; visible to user and not
  visible → `moodle/user:viewalldetails`; visible to teachers → also `moodle/site:viewuseridentity`. Each row then
  uses core `profile_field_base::is_visible()` for the target user, in the course context of course reports
  (`row::get_report_context()`), in the user context otherwise. Filters and sorting only for fields visible to
  everyone or with `viewalldetails`.
- Custom fields: `mureport\customfields` owned by an entity (`new customfields($this, component, area)`), only fields of
  the handler's own area, never shared custom fields. Items `customfield:shortname`, placeholder `allcustomfields`,
  helper joins `alias_cfID` to `customfield_data` (instance id = entity key), values fall back to the field default
  for existing entity records. Types: checkbox boolean, date timestamp (Date unless the field includes time), select
  enumeration and checkboxes filter, number and `decvalue` decimal, `intvalue` integer, text, textarea and other
  types display through the data controller `export_value()`, textarea is not sortable. Access closures from the
  entity: `set_unrestricted()` (filters, sorting, no row checks), `set_cell_visibility()` (default handler
  `can_view()`), `set_allowed()`. MuTMS entities mirror their handler visibility flags with row contexts; reports
  whose rows are already restricted to the managers capability call `set_customfields_managed()` on the entity
  (cohorts only when the viewer holds `moodle/cohort:view` or `:manage` in the report context).
- Site availability (`is_available()`, cheap, no user) is separate from access; unavailable reports are left out
  everywhere. Examples are available on Behat sites and with developer debugging only.
- Removing a report class needs an upgrade step purging its data through a tool_mureport helper (no automatic
  cleanup of missing classes), renaming it an upgrade step updating `tool_mureport_type.classname`.
- Member order (weak standard, all entities and reports should look alike so they can be compared and copied):
  entities `get_default_source()`, `get_default_title()`, `get_column_names()`, `define_columns()`,
  `get_filter_names()`, `define_filters()`, bulk actions and other public helpers for reports,
  `get_helper_join()`, `get_context_for_key()`, then private column and filter definitions in the order of the
  `match` arms, other helpers last; system reports `make_instance()`, `get_title()`, `get_url()`,
  `is_available()`, access (`get_context()`, `is_guest_allowed()`, `check_access()`), `define()`,
  `apply_constraints()`, `get_column_names()`, `define_columns()`, `get_filter_names()`, `define_filters()`,
  private definitions, other helpers last.
- UI conventions: options apply live, no Apply buttons; the side panel (Filters, Saved filters, Report
  preferences) is non-modal, stays open while the report is used and keeps a fixed size; dialogs only for
  explicit commits; CSS classes and variables use the `tool_mureport-` prefix, mirroring Bootstrap 6 naming.
- "core" means Moodle core only; user, course, category and cohort entities are "Moodle entities".

## Development

- In an mpd development VM (https://github.com/mutms/mpd, `/opt/mpd` exists) read `/opt/mpd/docs/moodle-agents.md` first: tools for
  install, upgrade, backups, PHPUnit, Behat and code checks (`mpci`, `behat`, `behat-util`, `phpunit`), and
  what `mpd reset` destroys.
- PHP: `phpunit --testsuite tool_mureport_testsuite`, `mpci phpcs --max-warnings 0 public/admin/tool/mureport`.
- JS lives in `js/esm/src` (TypeScript, React islands via `core/mount`), like tool_mulib. Build from this directory:
  `nvm use && npx grunt esm`. From the Moodle root: `npx eslint public/admin/tool/mureport/js/esm`,
  `npx jest public/admin/tool/mureport/js/esm/tests`, `npx stylelint public/admin/tool/mureport/styles.css`.
- CSS: colours only through the palette variables at the top of `styles.css` (`--tool-mureport-*`), which map
  Moodle design system tokens (`--mds-*`) with `--bs-*` fallbacks; Bootstrap components are adjusted through
  their `--bs-*` variables on selectors more specific than the theme's, no `!important`.
- Behat: `behat public/admin/tool/mureport/tests/behat/<file>.feature`; `behat-util --enable` after adding a
  feature, `behat-util --drop` + `behat-init` after schema changes.
- Test fixture reports: system report classes named `mureport\system_report\test_fixture_*` in any plugin exist only
  on Behat sites and in PHPUnit (`registry::is_test_fixture()`), elsewhere they are never listed, synced or opened.
  `tests/behat/fixtures/report.php?component=<component>&report=<class name>` shows any system report on Behat sites,
  other parameters are constraints (`&userid=2`), also as `I am on the "tool_muprog:user_programs" "tool_mureport >
  System report" page` (no constraints), so reports can be tested before their page exists. The test users report
  (`system_report\test_fixture_users`, title "Users test report", hardcoded) is also a reference example for authors.
- Report Behat steps for all plugins are in `tests/behat/behat_tool_mureport.php` (set, remove and reset filters,
  search, sort, row actions, save and apply saved filters, row count and row content checks), all say "mureport"
  (`I set the :filter mureport filter to :value`) to avoid confusion with core report builder steps; they are tested
  in `behat_steps.feature` on the test users report. `test_fixture_users.feature` keeps clicking through the real UI
  and is the only place that does; other plugins use the steps. Changes applied after typing are pending JS
  (`core/pending`), Behat waits for them without retries.
- Only English strings during development, all translations are added at the end before publishing.
- No mureport services in `core\di`, definitions are plain objects built explicitly; use `core\di` only for Moodle
  services where core expects it (routes, `core\clock`, hook manager).
- SQL must pass on PostgreSQL, MariaDB and MySQL, see tool_mulib `local\sql` and `sql::for_db()`.
- Never change license headers or `@copyright` tags of existing files. New files get
  `@copyright 2026 Petr Skoda`. Petr bumps versions and commits.
