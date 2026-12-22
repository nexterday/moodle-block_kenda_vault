<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace block_kenda_vault;

use block_kenda_vault\admin\setting_links;
use block_kenda_vault\local\link_list;
use context_system;
use moodle_page;
use moodle_url;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Tests for the links of the block.
 *
 * @package    block_kenda_vault
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(link_list::class)]
#[CoversClass(setting_links::class)]
#[CoversClass(\block_kenda_vault::class)]
final class link_list_test extends \advanced_testcase {
    /**
     * Lines with a mistake.
     *
     * @return array
     */
    public static function mistakes_provider(): array {
        return [
            'no address' => ['Library'],
            'no name' => ['|https://example.com'],
            'script' => ['Library|javascript:alert(1)'],
            'data' => ['Library|data:text/html,hello'],
            'other site without protocol' => ['Library|//example.com/trap'],
            'icon with more than a name' => ['Library|https://example.com|fa-book" onclick="alert(1)'],
            'too many parts' => ['Library|https://example.com|fa-book|more'],
        ];
    }

    /**
     * Lines with a mistake are named in the message and never shown.
     *
     * @param string $line The line.
     */
    #[DataProvider('mistakes_provider')]
    public function test_mistakes(string $line): void {
        $list = new link_list("Good|https://example.com\n\n{$line}");
        $this->assertStringContainsString('line 3', $list->get_error());
        $this->assertSame(['Good'], array_column($list->export(context_system::instance()), 'name'));
    }

    /**
     * Links have a name, an address and an icon.
     */
    public function test_links(): void {
        global $CFG;

        $list = new link_list("Library & more | https://example.com/?a=1&b=2 | fa-book\r\nCourses|/course/index.php");
        $this->assertSame('', $list->get_error());
        $this->assertSame([
            ['name' => 'Library &amp; more', 'url' => 'https://example.com/?a=1&b=2', 'icon' => 'fa-book'],
            ['name' => 'Courses', 'url' => "{$CFG->wwwroot}/course/index.php", 'icon' => 'fa-link'],
        ], $list->export(context_system::instance()));

        $list = new link_list(str_repeat("Library|https://example.com\n", link_list::MAX_LINKS + 1));
        $this->assertNotSame('', $list->get_error());
        $this->assertCount(link_list::MAX_LINKS, $list->export(context_system::instance()));
        $this->assertSame('', (new link_list(''))->get_error());
    }

    /**
     * The links of the block win over those of the site.
     */
    public function test_block(): void {
        global $CFG;

        require_once("{$CFG->dirroot}/blocks/moodleblock.class.php");
        $this->resetAfterTest();
        $get = function (array $config): \block_base {
            $page = new moodle_page();
            $page->set_url(new moodle_url('/my/'));
            $page->set_context(context_system::instance());
            $block = block_instance('kenda_vault');
            $block->page = $page;
            $block->context = $page->context;
            $block->config = (object) $config;
            $block->specialization();
            return $block;
        };
        $this->assertSame('', $get([])->get_content()->text);

        set_config('links', 'Library|https://example.com/library', 'block_kenda_vault');
        $this->assertStringContainsString('Library', $get([])->get_content()->text);
        $this->assertSame('Quick links', $get([])->title);

        $block = $get(['title' => 'Campus', 'links' => 'Sports|https://example.com/sports']);
        $this->assertStringContainsString('Sports', $block->get_content()->text);
        $this->assertStringNotContainsString('Library', $block->get_content()->text);
        $this->assertSame('Campus', $block->title);
    }

    /**
     * The setting of the site refuses lines with a mistake.
     */
    public function test_setting(): void {
        global $CFG;

        require_once("{$CFG->libdir}/adminlib.php");
        $this->resetAfterTest();
        $setting = new setting_links('block_kenda_vault/links', 'Links', '', '', PARAM_RAW_TRIMMED);
        $this->assertStringContainsString('line 1', $setting->write_setting('Library'));
        $this->assertSame('', $setting->write_setting('Library|https://example.com'));
    }

    /**
     * The block has the capabilities that Moodle asks for when somebody adds it.
     */
    public function test_capabilities(): void {
        foreach (['block/kenda_vault:addinstance', 'block/kenda_vault:myaddinstance'] as $name) {
            $this->assertNotNull(get_capability_info($name));
        }
    }
}
