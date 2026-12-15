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
use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/login/signup_form.php');

#[CoversClass(signup_options::class)]
#[CoversClass(copy_element::class)]
/**
 * Tests for the optional changes to the sign-up form.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdsignup\signup_options
 * @covers     \local_slxdsignup\form\copy_element
 */
final class signup_options_test extends \advanced_testcase {
    /**
     * Builds core's sign-up form (which calls the plugin's hook) and returns its MoodleQuickForm.
     *
     * @return \MoodleQuickForm
     */
    private function get_form(): \MoodleQuickForm {
        set_config('registerauth', 'email');
        $form = new \login_signup_form(null, null, 'post', '', ['autocomplete' => 'on']);
        return (new \ReflectionProperty($form, '_form'))->getValue($form);
    }

    /**
     * Names of the fields that are drawn, in order.
     *
     * @param \MoodleQuickForm $mform
     * @return string[]
     */
    private function drawn(\MoodleQuickForm $mform): array {
        $names = [];
        foreach ($mform->_elements as $element) {
            if ($element->getType() !== 'hidden' && $element->getName() !== '') {
                $names[] = $element->getName();
            }
        }
        return $names;
    }

    /**
     * Turns settings on.
     *
     * @param string ...$names
     */
    private function enable(string ...$names): void {
        foreach ($names as $name) {
            set_config($name, 1, 'local_slxdsignup');
        }
    }

    /**
     * By default the form is core's.
     */
    public function test_defaults(): void {
        $this->resetAfterTest();
        set_config('passwordpolicy', 1);

        $drawn = $this->drawn($this->get_form());
        $this->assertSame('username', $drawn[0]);
        $this->assertContains('email2', $drawn);
        $this->assertLessThan(array_search('password', $drawn), array_search('passwordpolicyinfo', $drawn));
    }

    /**
     * The name fields go first, in core's order; the others keep theirs.
     */
    public function test_names_first(): void {
        $this->resetAfterTest();
        $this->enable('namesfirst');

        $drawn = $this->drawn($this->get_form());
        $this->assertSame(['firstname', 'lastname', 'username'], array_slice($drawn, 0, 3));
    }

    /**
     * The password policy goes right under the password field, which it describes.
     */
    public function test_password_policy_after(): void {
        $this->resetAfterTest();
        set_config('passwordpolicy', 1);
        $this->enable('passwordpolicyafter');

        $mform = $this->get_form();
        $drawn = $this->drawn($mform);
        $this->assertSame(array_search('password', $drawn) + 1, array_search('passwordpolicyinfo', $drawn));
        $this->assertSame('fitem_id_passwordpolicyinfo', $mform->getElement('password')->getAttribute('aria-describedby'));
    }

    /**
     * Without the username and the repeated email fields, their data is the submitted email address (the username in
     * lower case), whatever is posted under their names.
     */
    public function test_email_as_username_and_once(): void {
        $this->resetAfterTest();
        set_config('passwordpolicy', 1);
        $this->enable('emailasusername', 'emailonce', 'namesfirst', 'passwordpolicyafter');

        $drawn = $this->drawn($this->get_form());
        $this->assertNotContains('username', $drawn);
        $this->assertNotContains('email2', $drawn);
        $this->assertSame(['firstname', 'lastname', 'password', 'passwordpolicyinfo', 'email'], array_slice($drawn, 0, 5));

        \login_signup_form::mock_submit(['email' => ' Ana@Example.com ', 'username' => 'other', 'email2' => 'x@example.com']);
        $data = $this->get_form()->exportValues();
        $this->assertSame('ana@example.com', $data['username']);
        $this->assertSame('Ana@Example.com', $data['email2']);
    }

    /**
     * Without the setting there is no body class; with it, the sign-up page has the class that hides Cancel.
     */
    public function test_hide_cancel(): void {
        global $PAGE;
        $this->resetAfterTest();

        $this->get_form();
        $this->assertStringNotContainsString(signup_options::NOCANCEL_CLASS, $PAGE->bodyclasses);
        $this->enable('hidecancel');
        $this->get_form();
        $this->assertStringContainsString(signup_options::NOCANCEL_CLASS, $PAGE->bodyclasses);
    }

    /**
     * With the email address as the username, the username's errors are told on the email address.
     */
    public function test_validate(): void {
        $this->resetAfterTest();
        $this->getDataGenerator()->create_user(['username' => 'taken@example.com', 'email' => 'other@example.com']);

        $this->assertSame([], signup_options::validate(['email' => 'Taken@example.com']));

        $this->enable('emailasusername');
        $this->assertSame(['email' => get_string('emailexists')], signup_options::validate(['email' => 'Taken@example.com']));
        $this->assertSame(
            ['email' => get_string('emailasusername_invalid', 'local_slxdsignup')],
            signup_options::validate(['email' => 'ana+news@example.com'])
        );
        $this->assertSame([], signup_options::validate(['email' => 'ana@example.com']));
        $this->assertSame([], signup_options::validate(['email' => '']));
    }
}
