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

namespace local_slxdsignup;

/**
 * Required checkbox of the sign-up form: accepting the terms and conditions, with a link to them.
 *
 * The address is the "termsurl" setting of the plugin; with an empty setting there is no checkbox. Unlike core's site
 * policy, it only concerns new accounts: users who already have one are not asked for anything.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class signup_terms {
    /** @var string Name of the checkbox. */
    public const ELEMENT = 'local_slxdsignup_terms';

    /**
     * Adds the checkbox to the sign-up form, outside any open section, if the setting is not empty.
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     * @return bool Whether the checkbox has been added.
     */
    public static function add_to_form(\MoodleQuickForm $mform): bool {
        $url = trim((string) get_config('local_slxdsignup', 'termsurl'));
        if ($url === '') {
            return false;
        }
        $mform->addElement('checkbox', self::ELEMENT, '', get_string('terms_accept', 'local_slxdsignup', s($url)));
        $mform->addRule(self::ELEMENT, get_string('terms_missing', 'local_slxdsignup'), 'required', null, 'client');
        // Out of the last section of custom profile fields, which may be collapsed.
        $mform->closeHeaderBefore(self::ELEMENT);
        return true;
    }
}
