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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/local/slxdsignup/lib.php');

/**
 * Tests for the hidden fields of the sign-up form.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdsignup\signup_fields
 * @covers     ::local_slxdsignup_extend_signup_form
 */
#[CoversClass(signup_fields::class)]
#[CoversFunction('local_slxdsignup_extend_signup_form')]
final class signup_fields_test extends \advanced_testcase {
    /**
     * Returns a form with the city and country fields, as the sign-up form adds them.
     *
     * @return \MoodleQuickForm
     */
    private function get_form(): \MoodleQuickForm {
        $mform = new \MoodleQuickForm('signup', 'post', '');
        $mform->addElement('text', 'email', 'Email');
        $mform->addElement('text', 'city', 'City');
        $mform->addElement('select', 'country', 'Country', ['' => 'Select a country', 'ES' => 'Spain']);
        return $mform;
    }

    /**
     * Builds core's sign-up form and returns its MoodleQuickForm (protected property of moodleform).
     *
     * @return \MoodleQuickForm
     */
    private function get_core_signup_form(): \MoodleQuickForm {
        $form = new \login_signup_form(null, null, 'post', '', ['autocomplete' => 'on']);
        $property = new \ReflectionProperty($form, '_form');
        return $property->getValue($form);
    }

    /**
     * By default nothing is hidden and the form is not changed.
     */
    public function test_nothing_hidden_by_default(): void {
        $this->resetAfterTest();

        $this->assertSame([], signup_fields::get_hidden_fields());
        $mform = $this->get_form();
        local_slxdsignup_extend_signup_form($mform);
        $this->assertTrue($mform->elementExists('city'));
        $this->assertTrue($mform->elementExists('country'));
    }

    /**
     * The chosen fields are removed; the others are kept.
     */
    public function test_removes_chosen_fields(): void {
        $this->resetAfterTest();

        set_config('hiddenfields', 'city,country', 'local_slxdsignup');
        $mform = $this->get_form();
        local_slxdsignup_extend_signup_form($mform);
        $this->assertFalse($mform->elementExists('city'));
        $this->assertFalse($mform->elementExists('country'));
        $this->assertTrue($mform->elementExists('email'));

        set_config('hiddenfields', 'country', 'local_slxdsignup');
        $mform = $this->get_form();
        $this->assertSame(['country'], signup_fields::remove_hidden_fields($mform));
        $this->assertTrue($mform->elementExists('city'));
        $this->assertFalse($mform->elementExists('country'));
    }

    /**
     * Values that are not hideable fields (a required field, an unknown one) are ignored, and a field missing from the
     * form does not raise an error.
     */
    public function test_ignores_other_values(): void {
        $this->resetAfterTest();

        set_config('hiddenfields', 'email, username,city,unknown', 'local_slxdsignup');
        $this->assertSame(['city'], signup_fields::get_hidden_fields());

        $mform = new \MoodleQuickForm('signup', 'post', '');
        $mform->addElement('text', 'email', 'Email');
        $this->assertSame([], signup_fields::remove_hidden_fields($mform));
        $this->assertTrue($mform->elementExists('email'));
    }

    /**
     * The options of the setting are the hideable fields, with their names in the sign-up form.
     */
    public function test_options(): void {
        $this->assertSame(['city' => get_string('city'), 'country' => get_string('country')], signup_fields::get_options());
    }

    /**
     * The real sign-up form of core has no city nor country when both are hidden, and keeps its required fields.
     */
    public function test_core_signup_form(): void {
        global $CFG;
        require_once($CFG->dirroot . '/login/signup_form.php');
        require_once($CFG->dirroot . '/user/editlib.php');
        require_once($CFG->dirroot . '/user/profile/lib.php');
        $this->resetAfterTest();
        $CFG->registerauth = 'email';

        $mform = $this->get_core_signup_form();
        $this->assertTrue($mform->elementExists('city'));
        $this->assertTrue($mform->elementExists('country'));

        set_config('hiddenfields', 'city,country', 'local_slxdsignup');
        $mform = $this->get_core_signup_form();
        $this->assertFalse($mform->elementExists('city'));
        $this->assertFalse($mform->elementExists('country'));
        foreach (['username', 'password', 'email', 'email2', 'firstname', 'lastname'] as $field) {
            $this->assertTrue($mform->elementExists($field), "The sign-up form has lost {$field}.");
        }
    }
}
