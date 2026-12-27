# Advanced report builder plugin for Moodle™ LMS

![Moodle Plugin CI](https://github.com/mutms/moodle-tool_mureport/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/tool_mureport.svg)](https://camp-registry.org/plugin/tool_mureport.html)

Advanced report builder for standard Moodle™ LMS installations — fully open source under GPL
3.0, with no restrictions on commercial use. Part of the [MuTMS suite](https://github.com/mutms).

Report engine and report interface of MuTMS plugins, a separate engine, not an extension of the Moodle
report builder. Developer documentation is in `AGENTS.md`.

## Features

* One search box for the whole report, results update while typing
* Filters as chips above the table with immediate updates, preset filters and one-click reset
* Personal saved filters, selected automatically when they match and bookmarkable
* Row actions in dialogs, the row refreshes in place
* Bulk actions: pick the action first, then select only rows it applies to, selection kept across pages
* Administrators configure columns, filters, presets and settings of system reports right above the live report
* Export to Excel, OpenDocument, CSV, HTML and PDF with real dates and numbers in spreadsheets
* Custom user profile fields as columns, filters and sorting, respecting profile field visibility

## Requirements

> This plugin is included in the [MuTMS distribution](https://github.com/mutms/mutms) —
> no manual installation needed if you use the distribution.

Required plugins:

* [Additional tools library plugin](https://github.com/mutms/moodle-tool_mulib)

Supported databases: PostgreSQL and MariaDB/MySQL.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> MuTMS is an independent open-source project, not affiliated with Moodle HQ.
