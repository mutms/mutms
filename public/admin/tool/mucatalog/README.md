# Universal catalogue plugin for Moodle™ LMS

![Moodle Plugin CI](https://github.com/mutms/moodle-tool_mucatalog/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/tool_mucatalog.svg)](https://camp-registry.org/plugin/tool_mucatalog.html)

A unified catalogue of courses, programs, and certifications for standard Moodle™ LMS installations
— fully open source under GPL 3.0, with no restrictions on commercial use. Part of the
[MuTMS suite](https://github.com/mutms).

Provides a single browsable catalogue combining courses, Programs, and
Certifications. Access is controlled by visibility flags and cohort membership, with full
compatibility with MuTMS multi-tenancy — each tenant may have their own catalogue content.

> **Preview release** — the API and features will change before the stable release.

## Features

* Unified catalogue of courses, programs, and certifications in one place
* Access control based on visibility flags and cohort membership
* Multi-tenancy aware, a section visible to guests can be seen by any anonymous visitor
  who opens the login page of its tenant

## Requirements

Required plugins:

* [Additional tools library plugin](https://github.com/mutms/moodle-tool_mulib)
* [Advanced report builder plugin](https://github.com/mutms/moodle-tool_mureport)
* [Programs plugin](https://github.com/mutms/moodle-tool_muprog) *(if using programs)*
* [Certifications plugin](https://github.com/mutms/moodle-tool_mucertify) *(if using certifications)*

## Documentation

See [online documentation](https://docs.mutms.org/mucatalog/) for more information.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> MuTMS is an independent open-source project, not affiliated with Moodle HQ.
