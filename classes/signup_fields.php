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
 * Standard fields of the sign-up form that can be hidden.
 *
 * Only optional fields are offered: the username, the password, the email address and the required name fields are
 * checked by core when the account is created, so removing them would break the sign-up. A user who signs up without
 * a hidden field gets the default of the site (core_user::create_user(): "defaultcity" and "country").
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class signup_fields {
    /** @var string[] Standard fields of the sign-up form that can be hidden. */
    public const HIDEABLE = ['city', 'country'];

    /**
     * Options of the "Standard fields to hide" setting: field => its name, as in the sign-up form.
     *
     * @return string[]
     */
    public static function get_options(): array {
        $options = [];
        foreach (self::HIDEABLE as $field) {
            $options[$field] = get_string($field);
        }
        return $options;
    }

    /**
     * Fields chosen in the settings of the plugin, leaving out any value that is not a hideable field.
     *
     * @return string[]
     */
    public static function get_hidden_fields(): array {
        $config = (string) get_config('local_slxdsignup', 'hiddenfields');
        if ($config === '') {
            return [];
        }
        $fields = array_map('trim', explode(',', $config));
        return array_values(array_intersect(self::HIDEABLE, $fields));
    }

    /**
     * Removes the chosen fields from the sign-up form (those that the form has).
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     * @return string[] Fields that have been removed.
     */
    public static function remove_hidden_fields(\MoodleQuickForm $mform): array {
        $removed = [];
        foreach (self::get_hidden_fields() as $field) {
            if ($mform->elementExists($field)) {
                $mform->removeElement($field);
                $removed[] = $field;
            }
        }
        return $removed;
    }
}
