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

use block_kenda_vault\local\link_list;

/**
 * Block with links to the places that people need often.
 *
 * @package    block_kenda_vault
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_kenda_vault extends block_base {
    /**
     * Sets the title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_kenda_vault');
    }

    /**
     * Uses the title from the settings of the block.
     */
    public function specialization() {
        $title = trim($this->config->title ?? '');
        if ($title !== '') {
            $this->title = format_string($title, true, ['context' => $this->context]);
        }
    }

    /**
     * Returns where the block can be added.
     *
     * @return bool[]
     */
    public function applicable_formats() {
        return ['all' => true];
    }

    /**
     * Tells that a page can have more than one block with links.
     *
     * @return bool
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Tells that the site has settings for the block.
     *
     * @return bool
     */
    public function has_config() {
        return true;
    }

    /**
     * Returns the content. Without links there is none, and the block does not show.
     *
     * @return stdClass
     */
    public function get_content() {
        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = (object) ['text' => '', 'footer' => ''];
        $own = trim($this->config->links ?? '');
        $list = new link_list($own !== '' ? $own : (string) get_config('block_kenda_vault', 'links'));
        $links = $list->export($this->context);
        if ($links) {
            $output = $this->page->get_renderer('core');
            $this->content->text = $output->render_from_template('block_kenda_vault/links', ['links' => $links]);
        } else if ($this->page->user_is_editing()) {
            $this->content->text = html_writer::tag('p', get_string('note', 'block_kenda_vault'), ['class' => 'mb-0']);
        }
        return $this->content;
    }
}
