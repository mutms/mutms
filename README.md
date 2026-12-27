# Training credits plugin for Moodle™ LMS

[![MDL Shield](https://img.shields.io/endpoint?url=https%3A%2F%2Fmdlshield.com%2Fapi%2Fbadge%2Ftool_mutrain)](https://mdlshield.com/plugins/tool_mutrain) ![Moodle Plugin CI](https://github.com/mutms/moodle-tool_mutrain/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/tool_mutrain.svg)](https://camp-registry.org/plugin/tool_mutrain.html)

Training credit management for standard Moodle™ LMS installations — fully open source under GPL 3.0,
with no restrictions on commercial use. Part of the [MuTMS suite](https://github.com/mutms).

Allows administrators and teachers to assign credit values to courses and programs. Program
completion can be configured to depend on the total credits a learner accumulates by completing
courses and programs.

## Requirements

> This plugin is included in the [MuTMS distribution](https://github.com/mutms/mutms) —
> no manual installation needed if you use the distribution.

Required plugins:

* [Additional tools library plugin](https://github.com/mutms/moodle-tool_mulib)
* [Training credits custom field plugin](https://github.com/mutms/moodle-customfield_mutrain)
* [Advanced report builder plugin](https://github.com/mutms/moodle-tool_mureport)

This plugin is optional, it is used by the [Programs plugin](https://github.com/mutms/moodle-tool_muprog)
and the [Certifications plugin](https://github.com/mutms/moodle-tool_mucertify).

## Documentation

See [online documentation](https://docs.mutms.org/mutrain/) for more information.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> This plugin is a fork of [Training value custom field by Open LMS](https://github.com/open-lms-open-source/moodle-customfield_training),
> released under GPL 3.0. MuTMS is an independent open-source project, not affiliated with Moodle HQ or Open LMS.
