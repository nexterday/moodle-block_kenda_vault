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

namespace block_kenda_vault\local;

use context;
use moodle_url;

/**
 * Links in a text with one line for each: name, address and icon with | between them.
 *
 * @package    block_kenda_vault
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class link_list {
    /** @var int Number of links that are shown. */
    public const MAX_LINKS = 24;

    /** @var string Icon of links without one. */
    private const DEFAULT_ICON = 'fa-link';

    /** @var string[] The lines that are not empty, by their number. */
    private readonly array $lines;

    /**
     * Reads the lines.
     *
     * @param string $text The text.
     */
    public function __construct(string $text) {
        $lines = array_map('trim', preg_split('/\R/u', $text) ?: []);
        $this->lines = array_filter($lines, fn(string $line) => $line !== '');
    }

    /**
     * Returns the links for the template. Lines with a mistake are left out.
     *
     * @param context $context Where the names are shown.
     * @return array[] Name as HTML, url and icon.
     */
    public function export(context $context): array {
        $links = array_filter(array_map(self::read(...), $this->lines));
        return array_values(array_map(fn(array $link) => [
            'name' => format_string($link['name'], true, ['context' => $context]),
        ] + $link, array_slice($links, 0, self::MAX_LINKS)));
    }

    /**
     * Returns what is wrong with the text.
     *
     * @return string Empty if all lines are fine.
     */
    public function get_error(): string {
        foreach ($this->lines as $index => $line) {
            if (!self::read($line)) {
                return get_string('errorline', 'block_kenda_vault', $index + 1);
            }
        }
        return count($this->lines) > self::MAX_LINKS
            ? get_string('errorcount', 'block_kenda_vault', self::MAX_LINKS) : '';
    }

    /**
     * Reads a line.
     *
     * @param string $line The line.
     * @return string[]|null Name, url and icon. Null if there is a mistake.
     */
    private static function read(string $line): ?array {
        $parts = array_map('trim', explode('|', $line));
        $url = self::clean_address($parts[1] ?? '');
        $icon = $parts[2] ?? '';
        if (count($parts) > 3 || $parts[0] === '' || $url === '' || !preg_match('/^(fa-[a-z0-9-]+)?$/D', $icon)) {
            return null;
        }
        return ['name' => $parts[0], 'url' => $url, 'icon' => $icon ?: self::DEFAULT_ICON];
    }

    /**
     * Checks an address: a page of the site that starts with a slash, or a complete address with http or https.
     *
     * @param string $address The address.
     * @return string Empty if it is not safe.
     */
    private static function clean_address(string $address): string {
        if (preg_match('~^/(?!/)~', $address)) {
            return clean_param($address, PARAM_LOCALURL) === '' ? '' : (new moodle_url($address))->out(false);
        }
        return preg_match('~^https?://~i', $address) ? clean_param($address, PARAM_URL) : '';
    }
}
