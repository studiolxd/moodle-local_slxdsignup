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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

#[CoversClass(signup_terms::class)]
/**
 * Tests for the checkbox of the terms and conditions.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdsignup\signup_terms
 */
final class signup_terms_test extends \advanced_testcase {
    /**
     * With an empty setting there is no checkbox.
     */
    public function test_empty_setting(): void {
        $this->resetAfterTest();
        $mform = new \MoodleQuickForm('signup', 'post', '');
        $this->assertFalse(signup_terms::add_to_form($mform));
        $this->assertFalse($mform->elementExists(signup_terms::ELEMENT));
    }

    /**
     * With an address, a required checkbox, not ticked, that links to it.
     */
    public function test_checkbox(): void {
        $this->resetAfterTest();
        set_config('termsurl', 'https://example.com/terms?a=1&b=2', 'local_slxdsignup');
        $mform = new \MoodleQuickForm('signup', 'post', '');
        $this->assertTrue(signup_terms::add_to_form($mform));
        $this->assertTrue($mform->isElementRequired(signup_terms::ELEMENT));
        $html = $mform->getElement(signup_terms::ELEMENT)->toHtml();
        $this->assertStringContainsString('href="https://example.com/terms?a=1&amp;b=2"', $html);
        $this->assertStringNotContainsString('checked', $html);
    }
}
