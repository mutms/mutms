# Interactive book for Moodle™ LMS

[![MDL Shield](https://img.shields.io/endpoint?url=https%3A%2F%2Fmdlshield.com%2Fapi%2Fbadge%2Fmod_mubook)](https://mdlshield.com/plugins/mod_mubook) ![Moodle Plugin CI](https://github.com/mutms/moodle-mod_mubook/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/mod_mubook.svg)](https://camp-registry.org/plugin/mod_mubook.html)

A modern replacement for the standard Moodle™ Book module — fully open source under GPL 3.0, with
no restrictions on commercial use. Part of the [MuTMS suite](https://github.com/mutms).

Brings a redesigned reading experience with full Markdown support, improved navigation, interactive
content types, and safer student editing capabilities.

## Features

* Modern look and feel with redesigned chapter navigation
* Full-page table of contents and chapter overview page
* GitHub Flavored Markdown (tables, strikethrough, task lists and alerts) plus math formulas,
  with relative links to attached files; autolinking is left to Moodle filters
* Support for new chapter content types including interactive elements
* Hidden chapter content (replaces hidden chapters)
* Print-friendly styles, the whole book can be printed from the View all chapters page (replaces print sub-plugin)
* Editing of unsafe HTML controlled by a separate capability — safe to allow student editing

## Requirements

Moodle™ LMS 5.3.

> This plugin is included in the [MuTMS distribution](https://github.com/mutms/mutms) —
> no manual installation needed if you use the distribution.

Required plugins:

* [Additional tools library plugin](https://github.com/mutms/moodle-tool_mulib)

## Security model

* _mod/mubook:usexss_ (XSS risk, managers only by default) is required to create or update
  "Unsafe raw HTML" content and to mark it as trusted. Trusted content is output without cleaning.
* Untrusted unsafe content is cleaned like any other HTML and its files are always downloaded.
* HTML and Markdown content is always cleaned, including Markdown with "Allow HTML",
  files attached to it are always downloaded. This makes it safe to let students edit books.
* _mod/mubook:editcontent_ allows deleting any visible content, including unsafe content.
* Hidden content requires _mod/mubook:viewhiddencontent_.
* Restore of unsafe content is controlled by the _mubook/restoreothertrustunsafe_ setting,
  restore capabilities carry XSS risk in Moodle in general.

## Documentation

See [online documentation](https://docs.mutms.org/mubook/) for more information.

## Credits

The original Book module was developed for the Technical University of Liberec, Czech Republic.
The Interactive book module was inspired by the design of [The Modern JavaScript Tutorial](https://javascript.info/)
and initiated at [Moodle Moot DACH 2025](https://moodlemootdach.org/mod/forum/discuss.php?d=7076).

Developers: Petr Skoda (lead), Mojmir Volf, Eloy Lafuente, Antonio Vicent, Moodle HQ, and others.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> MuTMS is an independent open-source project, not affiliated with Moodle HQ.
