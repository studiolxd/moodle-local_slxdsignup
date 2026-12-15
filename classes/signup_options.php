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

use local_slxdsignup\form\copy_element;

/**
 * Optional changes to the sign-up form, each one a setting of the plugin (all off by default).
 *
 * - namesfirst: the name fields are the first ones.
 * - emailasusername: no username field; the username is the email address, lower-cased.
 * - emailonce: the email address is asked once (no "Email (again)").
 * - passwordpolicyafter: the password policy goes under the password field, which it describes.
 * - hidecancel: no Cancel button.
 *
 * The fields that are no longer filled in are still in the form's data, as core reads them when it validates the form
 * and creates the account: they take the email address's value (copy_element).
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class signup_options {
    /** @var string[] The settings, in the order of the settings page. */
    public const SETTINGS = ['namesfirst', 'emailasusername', 'emailonce', 'passwordpolicyafter', 'hidecancel'];

    /** @var string Type of the copy field in the forms library. */
    private const COPY_TYPE = 'local_slxdsignup_copy';

    /** @var string Body class of the sign-up page without the Cancel button (styles.css). */
    public const NOCANCEL_CLASS = 'local-slxdsignup-nocancel';

    /**
     * Whether a setting is on.
     *
     * @param string $name One of SETTINGS.
     * @return bool
     */
    public static function enabled(string $name): bool {
        return (bool) get_config('local_slxdsignup', $name);
    }

    /**
     * Applies the settings that are on to the sign-up form.
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     */
    public static function apply(\MoodleQuickForm $mform): void {
        global $PAGE;

        if (self::enabled('emailasusername') && $mform->elementExists('username') && $mform->elementExists('email')) {
            $mform->removeElement('username');
            self::add_copy($mform, 'username', true);
        }
        if (self::enabled('emailonce') && $mform->elementExists('email2') && $mform->elementExists('email')) {
            $mform->removeElement('email2');
            self::add_copy($mform, 'email2', false);
        }
        if (
            self::enabled('passwordpolicyafter') && $mform->elementExists('passwordpolicyinfo')
            && $mform->elementExists('password')
        ) {
            $policy = $mform->removeElement('passwordpolicyinfo', false);
            $next = self::element_after($mform, 'password');
            if ($next === null) {
                $mform->addElement($policy);
            } else {
                $mform->insertElementBefore($policy, $next);
            }
            // The field is described by the policy (the static element's item: its text has no id of its own).
            $mform->getElement('password')->updateAttributes(['aria-describedby' => 'fitem_id_passwordpolicyinfo']);
        }
        if (self::enabled('namesfirst')) {
            self::move_names_first($mform);
        }
        if (self::enabled('hidecancel')) {
            $PAGE->add_body_class(self::NOCANCEL_CLASS);
        }
    }

    /**
     * Errors of the sign-up form that the settings bring, by field.
     *
     * With the email address as the username, core checks the username, a field the user no longer sees: its errors
     * (taken, or characters a username cannot have) are told on the email address. A taken username is told as core
     * tells a taken email address.
     *
     * @param array $data Submitted data of the sign-up form.
     * @return string[]
     */
    public static function validate(array $data): array {
        global $CFG, $DB;

        if (!self::enabled('emailasusername')) {
            return [];
        }
        $username = \core_text::strtolower(trim((string) ($data['email'] ?? '')));
        if ($username === '') {
            return [];
        }
        if ($DB->record_exists('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id])) {
            return ['email' => get_string('emailexists')];
        }
        if ($username !== \core_user::clean_field($username, 'username')) {
            return ['email' => get_string('emailasusername_invalid', 'local_slxdsignup')];
        }
        return [];
    }

    /**
     * Adds a field that takes the submitted email address.
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     * @param string $name Name of the field.
     * @param bool $lowercase Whether the value is lower-cased.
     */
    private static function add_copy(\MoodleQuickForm $mform, string $name, bool $lowercase): void {
        \MoodleQuickForm::registerElementType(self::COPY_TYPE, __DIR__ . '/form/copy_element.php', copy_element::class);
        $mform->addElement(self::COPY_TYPE, $name, 'email', $lowercase);
        $mform->setType($name, PARAM_RAW);
    }

    /**
     * Moves the name fields (those of core's sign-up form, in its order) before all the other fields.
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     */
    private static function move_names_first(\MoodleQuickForm $mform): void {
        global $CFG;
        require_once($CFG->dirroot . '/user/editlib.php');

        $names = array_values(array_filter(useredit_get_required_name_fields(), [$mform, 'elementExists']));
        $first = null;
        foreach ($mform->_elements as $element) {
            if ($element->getType() !== 'hidden' && !in_array($element->getName(), $names, true)) {
                $first = $element->getName();
                break;
            }
        }
        if ($first === null) {
            return;
        }
        foreach ($names as $name) {
            $mform->insertElementBefore($mform->removeElement($name, false), $first);
        }
    }

    /**
     * Name of the first field drawn after a field, or null if it is the last one.
     *
     * @param \MoodleQuickForm $mform Form.
     * @param string $name Name of the field.
     * @return string|null
     */
    private static function element_after(\MoodleQuickForm $mform, string $name): ?string {
        $found = false;
        foreach ($mform->_elements as $element) {
            if ($found && $element->getType() !== 'hidden') {
                return $element->getName();
            }
            if ($element->getName() === $name) {
                $found = true;
            }
        }
        return null;
    }
}
