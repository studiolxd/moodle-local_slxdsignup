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
 * Callbacks of local_slxdsignup.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_slxdsignup\output\privacy_notice;
use local_slxdsignup\signup_fields;

/**
 * Removes from the sign-up form the standard fields chosen in the settings of the plugin and adds the basic data
 * protection information, if any.
 *
 * Called by core_login_extend_signup_form() once the standard fields and the custom profile fields have been added
 * (and before the site policy agreement and the buttons).
 *
 * @param MoodleQuickForm $mform Sign-up form.
 */
function local_slxdsignup_extend_signup_form($mform): void {
    signup_fields::remove_hidden_fields($mform);
    privacy_notice::add_to_form($mform);
}
