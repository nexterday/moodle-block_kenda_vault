# Kenda links

A block for Moodle with links to the places people need often.

The library, the timetable and the campus map are often outside of Moodle. This block shows links to such places, each with an icon. The site keeps one list, and a single course can have its own.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.0 is a development version and
**not ready for production**.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/figure-1-dark.svg"><img src="docs/images/figure-1-light.svg" width="100%" alt="Figure 1. A tree with two lists of links. The links of the site, Library, Timetable and Sports, appear in the blocks on the dashboard and in a history course. The block in a biology course has its own links, Microscopes and Herbarium."></picture>

*Figure 1. A block shows the links of the site until it has links of its own.*

> [!IMPORTANT]
> **Which plugins are needed.** This block needs the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`) and the [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`). The theme must be
> installed, but the site may use another one. The blocks [Next step](https://github.com/nexterday/moodle-block_kenda_nextup) and
> [Your teachers](https://github.com/nexterday/moodle-block_kenda_instructor) are optional.

## Writing the links

Each link is one line: a name, an address and an icon, with `|` between them.

```
Library|https://library.example.com|fa-book
Timetable|https://timetable.example.com|fa-calendar
All courses|/course/index.php
```

| Part | Rule |
|:--|:--|
| Name | Any text |
| Address | Starts with `https://` or `http://`, or with `/` for a page of the site |
| Icon | A name from [Font Awesome](https://fontawesome.com/search?ic=free), or nothing |

A line with a mistake is reported with its number, and nothing is saved. Font Awesome is part of Moodle.

The links of the site are under **Site administration > Plugins > Blocks > Quick links**. Links for one block are in the settings
of that block, together with its title.

![The block with four links and their icons](docs/screenshots/block.png)

*Figure 2. The block on a page, with example links.*

## Scope

A block shows up to 24 links. Everybody who sees the block sees all of them. The page behind a link decides who may open it.

By default, teachers and managers may add the block to a page, and everybody to their own dashboard. One page can have several.

## Evidence

Version 0.1.0 passes 11 unit tests and 1 browser scenario on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the Kenda
theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Operation

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_vault` (`public/blocks/kenda_vault` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.

The block stores no data about people.

Further reading: [changes](CHANGELOG.md), [upgrading](UPGRADING.md), [support](SUPPORT.md), [contributing](CONTRIBUTING.md).
Please report security problems as described in the [security policy](SECURITY.md).

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_vault/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_vault/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_vault?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_vault/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
