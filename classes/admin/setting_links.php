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

namespace block_kenda_vault\admin;

use block_kenda_vault\local\link_list;

/**
 * Setting with a list of links, which checks each line.
 *
 * @package    block_kenda_vault
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_links extends \admin_setting_configtextarea {
    /**
     * Checks the links.
     *
     * @param string $data What was sent.
     * @return bool|string True, or what is wrong.
     */
    public function validate($data) {
        $message = (new link_list((string) $data))->get_error();
        return $message === '' ? parent::validate($data) : $message;
    }
}
