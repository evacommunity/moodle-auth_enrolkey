<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Enrolkey utility for Enrol Easy
 *
 * @package    auth_enrolkey
 * @copyright  EV Community
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

/**
 * Use to determine if the enrol easy is available for use
 */
function enroleasy_is_enabled() {
    return enrol_is_enabled('easy');
}

/**
 * Use to determine if the enrol easy is selected as enrol key
 */
function enroleasy_is_selected() {
    return $this->enroleasy_is_enabled() && get_config('auth_enrolkey', 'enroleasykey');
}
