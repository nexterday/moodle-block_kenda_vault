# Kenda links

A block for Moodle with links to the places people need often.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/overview-dark.svg"><img src="docs/images/overview-light.svg" width="100%" alt="On the left, three lines of text, each with a name, an address and an icon: Library, Timetable and Map. On the right, the block on a page, where each line has become a link with its icon."></picture>

The library, the timetable and the campus map are often outside of Moodle. This block brings them into a course or onto the dashboard.
Administrators write the list of the site, and teachers can write another one for their course.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.0 is a development version and
**not ready for production**.

> [!IMPORTANT]
> **Which plugins are needed.** This block needs two others: the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`), which decides how Moodle looks, and the
> [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`), which adds presets, a list of work to grade and an inbox. The theme
> must be installed, but the site may use another one.
>
> [Next step](https://github.com/nexterday/moodle-block_kenda_nextup) and [Your teachers](https://github.com/nexterday/moodle-block_kenda_instructor) are optional blocks. They show a student what to do next, and whom to ask.

## What happens when ...

Three cases. The addresses are examples.

### ... one course needs other links?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-1-dark.svg"><img src="docs/images/scene-1-light.svg" width="100%" alt="Three steps with two courses. The blocks in History and Biology both show the links of the site: Library, Timetable and Map. The teacher of Biology writes own links into the settings of that block. Biology then shows Lab rules and Herbarium, and History still shows the links of the site."></picture>

**Teacher:** writes the links into the block of the course. To have both, add a second block. When the own links are deleted, those of
the site are back.

### ... an address changes?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-2-dark.svg"><img src="docs/images/scene-2-light.svg" width="100%" alt="Three steps. The library has moved, and the blocks in Law, History and Arts lead to an old address. An administrator changes the address once, in the links of the site. All three blocks lead to the new address."></picture>

**Administrator:** changes one line. A block with own links has to be changed by itself. The block does not test whether an
address still works.

### ... there is a mistake in a line?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-3-dark.svg"><img src="docs/images/scene-3-light.svg" width="100%" alt="Three steps. In line 2 of the list, the address of the timetable has no https in front. When it is saved, the form says: check line 2, and saves nothing. With https in front, the list is saved."></picture>

**Whoever writes the list:** corrects the line that the form names. The same check applies to the list of the site and to that of a single block.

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
| Icon | A name from [Font Awesome](https://fontawesome.com/search?ic=free), or nothing. Font Awesome is part of Moodle |

![The block with four links and their icons](docs/screenshots/block.png)

## What it cannot do

- **Show a link to some people only.** Everybody who sees the block sees all of its links. The page behind a link decides who may
  open it.
- **Hold long lists.** A block shows up to 24 links.

## Evidence

Version 0.1.0 passes 11 unit tests and 1 browser scenario on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the Kenda
theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Set it up

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_vault` (`public/blocks/kenda_vault` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.
4. Write the links of the site under **Site administration > Plugins > Blocks > Quick links**.
5. Add the block **Quick links** to a page. Its own links and its title are in the settings of the block.

By default, teachers and managers may add the block to a page, and everybody to their own dashboard. One page can have several. The block
stores no data about people.

## Read more

| You want to | Page |
|:--|:--|
| Repeat the tests | [Test plan](docs/TEST_PLAN.md) |
| Install a new version | [Upgrading](UPGRADING.md), [changes](CHANGELOG.md) |
| Ask for help or take part | [Support](SUPPORT.md), [contributing](CONTRIBUTING.md) |
| Report a security problem | [Security policy](SECURITY.md) |

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_vault/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_vault/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_vault?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_vault/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
