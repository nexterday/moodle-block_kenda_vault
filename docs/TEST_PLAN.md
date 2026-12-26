# Test plan

Tester: ______  Date: ______  Version: ______  Moodle: ______  Theme: ______

## Setup

Moodle 5.0 to 5.3 with `theme_kenda` and `local_kenda`. Enter this list under **Site administration > Plugins > Blocks > Quick links**:

```
Library & Archive|https://library.example.com|fa-book
Timetable|https://timetable.example.com|fa-calendar
All courses|/course/index.php
```

Automatic tests, from the Moodle root:

```
vendor/bin/phpunit --testsuite block_kenda_vault_testsuite
php admin/tool/behat/cli/run.php --tags=@block_kenda_vault
```

## Cases

- [ ] TP-01 Add the block to a course. Three links, the first one with "&", two of them with an icon.
- [ ] TP-02 "All courses" leads to the list of courses, also on a site in a subfolder.
- [ ] TP-03 A student adds the block to the own dashboard.
- [ ] TP-04 Give one block a title and one link of its own. Other blocks keep the links of the site.
- [ ] TP-05 Remove these links again. The links of the site are back.
- [ ] TP-06 Enter `Bad|javascript:alert(1)` in line 2. The form names line 2 and saves nothing.
- [ ] TP-07 Enter `<b>Bold</b>|/my`. The name is shown as typed.
- [ ] TP-08 Enter a line without an address: refused. Enter an icon that does not exist: the link still works.
- [ ] TP-09 Enter 25 links. At most 24 are shown.
- [ ] TP-10 Empty the list of the site. Students see no empty box.
- [ ] TP-11 Back up and restore a course with a block of its own links.
- [ ] TP-12 390 pixels wide, dark mode, and only with the keyboard.

## Real test

Take the ten links that people of your organisation ask for most and put the block on the default dashboard. After two weeks ask five people
where they look for these pages. Check the addresses for pages that moved.

## Tracing a problem

A block shows other links than expected: open its settings. If there is a list, it replaces that of the site. A page that says "no
access" decides this itself, the block does not check it.
