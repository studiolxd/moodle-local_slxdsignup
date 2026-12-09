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

namespace local_slxdsignup\output;

use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/login/signup_form.php');

#[CoversClass(privacy_notice::class)]
/**
 * Tests for the basic data protection information of the sign-up form.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdsignup\output\privacy_notice
 */
final class privacy_notice_test extends \advanced_testcase {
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
     * With an empty setting there is no notice and the form is not changed.
     */
    public function test_empty_setting(): void {
        $this->resetAfterTest();
        set_config('privacynotice', " \n", 'local_slxdsignup');

        $this->assertNull(privacy_notice::from_config());
        $mform = new \MoodleQuickForm('signup', 'post', '');
        $this->assertFalse(privacy_notice::add_to_form($mform));
        $this->assertFalse($mform->elementExists(privacy_notice::ELEMENT));
    }

    /**
     * The notice is rendered with its heading and the formatted text of the setting.
     */
    public function test_render(): void {
        global $PAGE;
        $this->resetAfterTest();
        set_config('privacynotice', '<p>Controller: <a href="https://example.com/privacy">policy</a></p>'
            . '<script>alert(1);</script>', 'local_slxdsignup');

        $html = $PAGE->get_renderer('core')->render(privacy_notice::from_config());
        $this->assertStringContainsString('data-region="local_slxdsignup-privacynotice"', $html);
        $this->assertStringContainsString(get_string('privacynotice_heading', 'local_slxdsignup'), $html);
        $this->assertStringContainsString('href="https://example.com/privacy"', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    /**
     * In core's sign-up form the notice comes after the fields and right before the buttons.
     */
    public function test_core_signup_form(): void {
        $this->resetAfterTest();
        // Core's sign-up form needs the self-registration plugin (it is only reachable with sign-up enabled).
        set_config('registerauth', 'email');
        set_config('privacynotice', '<p>Notice</p>', 'local_slxdsignup');

        $mform = $this->get_core_signup_form();
        $this->assertTrue($mform->elementExists(privacy_notice::ELEMENT));
        $names = array_map(fn($element) => $element->getName(), $mform->_elements);
        $this->assertSame(array_search('buttonar', $names) - 1, array_search(privacy_notice::ELEMENT, $names));
        $this->assertGreaterThan(array_search('email', $names), array_search(privacy_notice::ELEMENT, $names));
    }
}
