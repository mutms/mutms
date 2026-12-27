# tool_mureport plan

Open work and the design decisions it must follow. Finished features are not described here: the rules for
using them are in `AGENTS.md`, the reference code is the muprog and mucertify system reports and the test users
report (`system_report\test_fixture_users`).

## Principles

- Familiar vocabulary of Moodle report builder (system reports, datasources, entities, columns, filters,
  `lang_string`, fluent calls), no compatibility with its classes, APIs or data. Do not "fix" mureport back
  towards core report builder, see the comparison in `README.md`.
- Every setting has exactly one home: code (entity, datasource, report) → overlay → saved filter (which rows)
  → user preference (how to show) → session (current state). New features find their home before they are built.
- Lazy definitions: access checks, listings and navigation use cheap report metadata only; entities, columns,
  filters and dynamic column items are built only for what is displayed or edited.
- Stored references are selectors owned by code: defaults, overlays and custom reports store selectors, code
  translates them into real columns and filters (renames, splits, groups); unknown selectors are skipped, a report
  never breaks on stored data, saved filters may lose a value at worst. No data upgrades for renamed items.
- Definition never depends on constraints: `make_definition()` lists what a report offers for editors and tests,
  `make_instance()` adds constraints, viewer checks and dynamic columns at resolve time.
- Query and presentation are separate: the engine produces a presentation-neutral result (keys, typed raw
  values), consumers only apply formatters (table, record view, charts, exports, blocks, schedules, web services).
- Any number of reports on one page; nothing may assume one report per page.
- Reports stay usable for normal developers who copy existing reports: simple definitions, examples first.

## Stages

Stages 3 to 6 are grouped by topic, their order is not decided yet.

2. **Rest of engine + end-user UI (5.3)**, only what converting all MuTMS system reports needs:
   - constraint helpers (built: records, contexts, field and context restrictions failing closed), constraint
     classes extracted from muprog reports later, `is_always_empty()` (built);
   - row context capability restrictions, user privacy for email and identity fields;
   - custom field columns and filters (built: program, allocation, certification, assignment and cohort fields of
     their own areas, `allcustomfields` placeholders), dynamic columns from constraints as report placeholders;
   - saved filter revision checks, advanced filter modes in the Filters tab, picker filters and date panels
     (built), user filters through the tool_mulib user picker family;
   - column width type hints, table density from code;
   - program and certification datasources, generic access tests over all report classes (built: all MuTMS
     system reports converted, old reportbuilder system reports removed with upgrade steps deleting their
     `reportbuilder_report` rows);
3. **Custom reports and overlays** – editor, overlays with single item operations, audiences, export settings,
   report custom fields and export header, Display preferences (density), generic view page with page setup
   hooks, unrestricted datasource warnings.
4. **Aggregation** – aggregated entities and datasources, data-dependent (pivot) columns.
5. **Blocks, charts, composed pages, caching, schedules** – chart and record views, linked reports and
   drill-down, key set fragments, blocks in tool_muhome, caching, schedules, background exports, usage hotspots.
6. **Tenants and Moodle replacements** – tenant reports of system report classes, own replacement reports
   of Moodle reports with bad UX; existing Moodle reports are never adapted or changed.
7. **Future ideas** – not planned, see the last section.

Dependencies: MuTMS plugins with complex reports require tool_mureport. tool_mulib never requires it;
its reports (extdb and similar) use tool_mureport when present and are hidden or disabled without it.

API nitpicks to settle against two working reports (users, muprog), not in advance: size of `query.php`,
formatter options and `requires()`, constraint classes, JSON contract of routes as seen from the React UI.

## Concepts of unbuilt features

### Restrictions and constraints

- Restrictions: fixed scope and security, not visible, from code, admin settings and overlays; overlays can add,
  never remove or loosen them. Constraints: what the viewer is looking at, typed `make_instance()` parameters in the URL
  (`c[programid]`), validated against their scope, no "any" value.
- Configurable restrictions (with custom reports) are never part of the live configuration editor: they decide
  who sees which rows, the administrator's own preview cannot show that and every save applies to all viewers at
  once. Own deliberate flow: explicit save with a summary of what changes for whom, "view as" user or role
  checks, audit of changes; system reports only tighten.
- Restrictions using constraints are added in `apply_constraints()` at resolve time, `define()` never reads
  constraints.
- Both fail closed: a value that cannot be resolved for the viewer means no rows, never "no restriction".
- Built: `is_always_empty()` for the current user: restrictions resolved without querying rows
  (`set_always_empty($message)`, fail-closed helpers, capability nowhere); an empty scope hides blocks, links and
  navigation and shows the report's own message ("You have no subordinates") instead of an empty table.
- Actions, row fetches and exports always re-apply restrictions and constraints.

### User privacy

- Built for profile fields: column presence for the viewer (`set_allowed()`), per-row cell visibility
  (`set_cell_visibility()`, "Hidden" on screen and in exports), filters and sorting only on values unrestricted
  for the viewer, see `AGENTS.md`.
- No built-in enforcement: checks are defaults, flags of default selector entries switch them off (`checkcolumn`,
  `checkcell`, `checkfilter`), overlays store the same flags; administrators decide.
- Built for user fields: identity-only fields (ID number, institution, department, phones, address) need
  `showuseridentity` with `moodle/site:viewuseridentity` or `moodle/user:viewalldetails` in system context,
  username needs `viewalldetails`; email cells follow the profile rules (own record, `maildisplay`, shared course,
  `moodle/course:useremail`, `hiddenuserfields`), sorting and filtering by email only when all emails are visible.
  Next: `hiddenuserfields` for city, country, first and last access, `moodle/user:viewlastip` for the last IP.
- Report level presence is decided in system context; tenant reports need the tenant context later.
- Aggregation over restricted values must use only values unrestricted for the viewer, like filters.

### Row context capabilities

- Built: rows checked against the viewer's capability in each row's own context in SQL
  (`base::add_capability_restriction($alias, $capability)`, an `EXISTS` over
  `tool_mulib\local\context_map::get_contexts_by_capability_query()` built at resolve time for the current user);
  entities with a context declare their row context expression (`entity::get_context_sql()`, user and report
  entities so far). Makes site-wide reports across categories possible, required for custom reports without
  constraints. Row actions keep checking in PHP for the page rows only.
- Roles and overrides evaluated live, only the context tree is cached. Activity and block contexts are never in
  the map; course is the finest granularity, wider access comes from audiences, not capabilities.

### Aggregation

- No generic "aggregate anything". A datasource is detailed or aggregated: the main entity is the grain
  (program, user, generated calendar months), aggregated entities joined one-to-one by key do all counting;
  their sources are derived tables (built: entity sources, `get_default_source()`, report given sources);
  the top level query never has GROUP BY, so paging, counting, row keys and filters work as usual.
- Measures written by the datasource author with fan-out handled explicitly, counts of distinct entity keys,
  `COALESCE(..., 0)` so empty groups show 0.
- Outer filters ("programs with more than 10 allocations") vs inner filters ("count only active allocations",
  inside the derived table); different inner filters = the aggregated entity added twice with other aliases.
- Measures are typed columns, formatters and charts need no aggregation logic; detailed and aggregated
  datasources over the same entities are linked through entity keys (drill-down).
- The editor offers aggregated datasources like any other, optionally with predefined grains; no wizard.

### Dynamic columns

- Built: dynamic items named `prefix:item` (`profilefield:shortname`) defined one by one, group placeholders
  (`auser:allprofilefields`) expanded at resolve time.
- Built: custom fields (`customfield:shortname`, `allcustomfields`).
- Next: other groups the same way (program items, certification periods, grade items); overlays add
  an item or the group placeholder, or remove the group and add items one by one (new items then stay out).
- Dynamic columns from constraints are report selectors (placeholders) in the defaults, `define_columns()` expands
  them at resolve time only when the constraints are present, otherwise they produce nothing; the report definition
  shows the placeholder itself. Single expanded items are addressed by real id.
- Data-dependent columns (pivot): headers from data resolved before the main query from restrictions and
  constraints only (stable while filtering), returned with the result, maximum number of columns declared.

### Saved filters, preferences, state

- Usage of saved filters by blocks and charts (`saved_filters::get_usages()`) listed in update and delete
  confirmations; schedules never reference saved filters, they keep their own copies.
- Later: published saved filters (capabilities `publishfilters`, `managefilters`, fields `published` and sticky
  `tenantid`, about noise not security; they stay when the owner is deleted, privacy provider deletes them on request).
- Requests carry saved filter and overlay revisions; on mismatch the UI reloads the structure or marks the
  saved filter as changed without losing the viewer's state.
- Preferences: Moodle user preferences shared by all reports (page size now, density later) or tab session
  state; no per-report preference table. Per-report needs (toggled columns) start as session state.
- Several reports on one page: one main report owns the URL (`?sfid=`), others keep session state only;
  `changed: 'page'` reloads every report on the page. Later shared filters and master/detail panels.

### Table layout, widths, density

- No pixel widths stored. Column type hints (min/max in `ch`, wrap policy, numbers right-aligned with tabular
  figures); overlays may set narrow, normal or wide.
- Density `auto` / `normal` / `compact` (code → overlay → user preference), table view only, CSS variables in `rem`.

### UI still to build

- Problems (unavailable columns or filters, invalid saved filters, missing cached profile fields, changed
  structure) as one warning icon in the filter row opening a Problems tab of the side panel that exists only
  while there are problems.
- Built: picker filters open tool_mulib picker panels (backdrop and focus trap of the native modal dialog, stacked
  over chip menus and the side panel). Date filters have After and Before inputs with the tool_mulib date panel and
  Today / This week / This month / This year buttons (open ended: they set After only). Next: user filters through the user picker family.
- Bottom sheet as the phone variant of the side panel.

### Datasources, custom reports, overlays

- Datasources and system reports share the definition API; custom report = datasource + overlay, datasource
  defaults copied into the overlay.
- Purpose-specific datasources ("My programs", "My team's programs") extend a base datasource with restrictions
  and defaults, so authors get correct security by picking a purpose.
- Report creation is an admin task; the editor labels unrestricted datasources and warns when a report from one
  goes to a non-admin audience or a block. Capabilities: `tool/mureport:managesystemreports` (built),
  `tool/mureport:managecustomreports` later (`RISK_CONFIG`, no archetypes). UI wording "configure", never
  "override".
- Built: configured column and filter lists of system reports stored on the report record (`columnsjson`,
  `filtersjson`, null = code defaults, `revision`) with custom title templates, report settings
  (`settingsjson`: export allowed, multi-search on/off and label), configured preset filters with relaxed values,
  multi-search as a flag of offered filters (text filters, integer id filters), reports management report;
  actions are columns, so overlays remove or move them; code removes what may never be offered
  (`remove_columns()`, `remove_filters()`, `remove_actions()`). React configuration editor in a card above the
  report (live reload, can be switched off for large reports) and on the configuration page: column tabs,
  filter cards, settings.
  Next: overlay revision in report requests (reload structure when it changes), default sorting in the
  configuration, privacy state and code access shown in the editor, highlight of the edited column in the
  table. Tenant variants are separate report records, audience layers (if needed) get their own table;
  security only tightens.
- More column formatter options (built: choice of formatter and `core_langconfig` date formats of timestamps):
  decimal places, enumeration display, text length; options change screen and text exports, XLSX and ODS keep typed
  values with matching cell formats where possible. Same for aggregated reports: the editor with live preview and
  switchable reload is the intended way to build them.
- Report tools menu: built with Configure report, configuration page and Show report SQL (developer debugging
  and site configuration only, SQL never executed for showing, database errors shown with the SQL), performance
  line in the footer. Later: Explain query, database errors of exports the same way.
- Export settings per report (formats, maximum rows), large exports as adhoc tasks with stored results.
- Report custom fields: core customfield handler (`tool_mureport`, area `report`, itemid = report id), values
  edited on the configuration page. Each field has two flags in its field settings: visible (info panel of the
  report UI) and printable (exports). Built-in header items (report title, export time, applied filters,
  exported by) use the same two flags as report settings.
- Export header: XLSX and ODS get an Info sheet (plus document properties where the format has them), PDF and
  HTML a header block above the table, CSV never gets anything (stays machine readable); data rows unchanged.
  Schedules and stored exports reuse the same header.
- Row options declared by row classes (typed, validated) with reasonable defaults from code; custom reports and
  overlays let administrators change them, it is up to them what they allow and where.
- Editing is never bulk: single item operations with optimistic revision checks, no "save whole report" form.
- Report structure stored as versioned JSON, upgrades through a tool_mureport helper, ids inside JSON remapped in
  backup/restore and covered by the privacy provider.
- Audiences: users OR cohorts plus flags (all users, guests for `is_guest_allowed()` reports), normalised table,
  always ANDed with code access; no role audiences (use tool_mucohort rules). "Reports I can access" lists
  custom reports only.

### Moodle report replacements

- Optional replacements of Moodle reports with bad UX (site users first) through a setting and navigation only.
- Tenant variants reuse entities with their own action scripts and capabilities in the tenant context; the
  variant seam is the actions column (the report removes entity actions and adds its own, or a tenant entity
  subclass defines different actions).
- May move to a dedicated plugin if it grows; reports reference actions by URL only.

### Caching and usage hotspots

- Caching outside SQL generation, wrapping the data route; caches bounded results only (aggregated rows, count +
  first key lists); key = definition version + saved filter version + resolved restrictions and constraints +
  sorting/limit. Log-like sources use a required date constraint with maximum range instead.
- Opt-in usage hotspots: per report and hour (requests, times, slow requests, exports, cache hits), no personal
  data; the admin page is a mureport system report; measurements feed cost hints.

### Blocks, views, schedules

- Basic report block (server-side from cache, first rows, "View full report") and full report block (complete
  UI, own session state per block instance); layout by block width; never a synchronous live query on busy
  pages, statement time limits, cost hints refused or warned on broad-audience pages (tool_muhome).
- Block visibility decides who sees the block, never what data; guest pages only with `is_guest_allowed()` reports.
- Chart + table views of one report, record view (one key, label/value pairs), linked reports through key sets
  (`entitykey IN (key set of the table query)`), drill-down adds a key constraint.
- Schedules store report, own filter values (not-null `filtersjson`, never presets) and sorting copies and
  format; any problem in the stored values fails closed; results stored centrally, emails
  contain links only, download requires login and current access; runs with problems are skipped and the owner
  notified unless opted in.

### Schema later

- Tenant reports of system report classes (tenant category context), most specific report resolved by pages.
- Custom report definitions table, audiences, schedules and runs.
- Cleanup duties stay as now (see `AGENTS.md`), extended to overlays, schedules and audiences.

## Future ideas

Not planned, the design only leaves room for them.

- Configurable date filter buttons: a site setting with the start of the financial year (day and month) used by
  every report, adding "This financial year" and quarters next to Today / This week / This month / This year;
  buttons always set only After, so saved filters never get an outdated Before.
- Relative date filter values: a third row "Last N hours / days / weeks" under After and Before, stored as the
  rule and resolved on the server when the report runs, chip "Last access: last 7 days". The buttons stay quick
  selects of absolute After dates.

- Per-column user state `hidden | narrow | normal | wide` and drag resizing stored as relative hints.
- Optional columns in saved filters; draft columns and filters in overlays.
- Export preview; pushing matching filters into linked reports instead of key set subqueries.
- Capability lockdown for unrestricted datasources; web services on the presentation-neutral result.
- Facets: counts per option in select and boolean filters, later a facet sidebar.
- Structured search tokens (`novak country:cz suspended:yes`) becoming chips; natural language search through
  the Moodle AI subsystem returning filter values only.
- Search tokenisation with PHP intl (word breaks, NFKC, accent folding with a search table provider), full text
  search providers for very large tables.
- Initial display mode with required filters (no query until the viewer fills them in).
- Layout modes by container width (`ResizeObserver`, one replaceable JS module): fits → sticky header below the
  navbar; wider → horizontal scroll with sticky first column; narrow → stacked rows (label/value pairs, first N
  columns with expand toggle). Card corners use `overflow: clip`. Without JS horizontal scrolling.
- Compact sticky filter bar, viewport sticky scrollbars for very wide tables, zooming a block into the full UI.
