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

/**
 * Plugin version and other meta-data are defined here.
 *
 * @package     auth_coursetransit
 * @copyright  2025 Justaddwater <contact@justaddwater.in>
 * @author     Himanshu Saini
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace auth_coursetransit\event;

/**
 * Event triggered when CourseTransit processes an external API request.
 *
 * @package auth_coursetransit
 */
class api_call extends \core\event\base {
    /**
     * Initialise event metadata.
     *
     * @return void
     */
    protected function init(): void {
        $this->data['crud'] = 'r';
        $this->data['edulevel'] = self::LEVEL_OTHER;
    }

    /**
     * Return the event name.
     *
     * @return string
     */
    public static function get_name(): string {
        return get_string('eventapicall', 'auth_coursetransit');
    }

    /**
     * Return a human-readable description of the API request.
     *
     * @return string
     */
    public function get_description(): string {
        $other = $this->data['other'] ?? [];
        $parts = [
            'Gateway/action: ' . ($other['action'] ?? 'unknown'),
            'Status: ' . ($other['status'] ?? 'unknown'),
            'Registered site: ' . ($other['site'] ?? 'unknown'),
            'Origin: ' . ($other['origin'] ?? 'unknown'),
            'Client IP: ' . ($other['ipaddress'] ?? 'unknown'),
        ];
        if (!empty($other['endpoint'])) {
            $parts[] = 'Endpoint: ' . $other['endpoint'];
        }
        if (isset($other['httpstatus'])) {
            $parts[] = 'HTTP status: ' . $other['httpstatus'];
        }
        if (isset($other['durationms'])) {
            $parts[] = 'Duration: ' . $other['durationms'] . ' ms';
        }
        if (!empty($other['message'])) {
            $parts[] = 'Message: ' . $other['message'];
        }
        return implode('; ', $parts);
    }

    /**
     * Return the URL associated with this event.
     *
     * @return \moodle_url|null
     */
    public function get_url(): ?\moodle_url {
        return new \moodle_url('/auth/coursetransit/index.php');
    }
}
