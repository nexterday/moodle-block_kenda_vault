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
 * Settings of a block.
 *
 * @package    block_kenda_vault
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_kenda_vault_edit_form extends block_edit_form {
    /**
     * Adds the fields.
     *
     * @param MoodleQuickForm $mform The form.
     */
    protected function specific_definition($mform) {
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        $mform->addElement('text', 'config_title', get_string('blocktitle', 'block_kenda_vault'));
        $mform->setType('config_title', PARAM_TEXT);

        $title = get_string('ownlinks', 'block_kenda_vault');
        $mform->addElement('textarea', 'config_links', $title, ['rows' => 8, 'cols' => 60]);
        $mform->setType('config_links', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('config_links', 'ownlinks', 'block_kenda_vault');
    }

    /**
     * Checks the links.
     *
     * @param array $data What was sent.
     * @param array $files Files that were sent.
     * @return string[] Messages by field.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $message = (new link_list($data['config_links'] ?? ''))->get_error();
        return $message === '' ? $errors : $errors + ['config_links' => $message];
    }

    /**
     * Shows the settings as soon as somebody adds the block.
     *
     * @return bool
     */
    public static function display_form_when_adding(): bool {
        return true;
    }
}
