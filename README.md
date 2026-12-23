# Kenda links

A block for Moodle with links to the places people need often, such as the library or the timetable. It belongs to the
[Kenda theme](https://github.com/Nexterday/moodle-theme_kenda) and was also tested with Boost. A hobby project, inspired by
watching a little kid navigate a Moodle LMS.

**Status:** development version 0.1.0, not ready for production.

![The block Quick links](docs/screenshots/block.png)

## What it does

- **One list for the site.** Blocks without links of their own show the links of the site.
- **Or links of your own.** Each block can have its own title and links.
- **Checked.** Only pages of the site and addresses with http or https are accepted, and a mistake is reported with its line.

## Requirements

- Moodle 5.0 to 5.3
- PHP 8.2 or later, as required by your Moodle version
- The Kenda theme (`theme_kenda`) and its companion plugin (`local_kenda`) have to be installed. The theme does not have to be
  in use.

## Tested with

On 23 December 2026, with automatic tests. "Not tested" does not mean that it fails, only that nobody has tried.

| | Tested | Not tested |
| --- | --- | --- |
| Moodle | 5.0.12 and 5.3.2 | 5.1, 5.2 |
| PHP | 8.3 | 8.2, 8.4 |
| Database | MariaDB 11.4 | MySQL, PostgreSQL |
| Browser | Firefox 162 with Moodle 5.3, Chromium 156 with Moodle 5.0, both on Linux | Safari, Edge, Chrome on Windows and macOS |
| Device | Windows of the size of a computer and of a phone | Real phones and tablets, the Moodle app |
| Theme | Kenda and Boost | All others |

## Installation

1. Install the Kenda theme and `local_kenda`.
2. Copy this plugin to `blocks/kenda_vault` (`public/blocks/kenda_vault` in Moodle 5.1 and later).
3. Open **Site administration > Notifications** and follow the steps.

## Using the block

Links are lines of text with name, address and icon, for the whole site under **Site administration > Plugins > Blocks > Quick
links** or in the settings of a block:

```
Library|https://library.example.com|fa-book
Timetable|https://timetable.example.com|fa-calendar
All courses|/course/index.php
```

The icon is a name from [Font Awesome](https://fontawesome.com/search?ic=free), which is part of Moodle, and can be left out. A
block shows up to 24 links.

## Capabilities

| Capability | Allows to | Default roles |
| --- | --- | --- |
| `block/kenda_vault:addinstance` | Add the block to a page | Teacher, manager |
| `block/kenda_vault:myaddinstance` | Add the block to the own dashboard | Authenticated user |

## Privacy

The block does not store data about people.

## Limitations

- Everybody who sees the block sees all of its links. The page behind a link decides who may open it.

## Contributing and support

See [CONTRIBUTING.md](CONTRIBUTING.md) and [SUPPORT.md](SUPPORT.md). Report security problems as described in
[SECURITY.md](SECURITY.md).

## License

Copyright 2026 [Nexterday](https://github.com/Nexterday). GNU GPL v3 or later, see [LICENSE](LICENSE).
Use at your own risk.
