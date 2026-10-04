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

use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;

/**
 * Basic data protection information ("first layer") shown in the sign-up form, before the buttons.
 *
 * The text is the "privacynotice" setting of the plugin; with an empty setting nothing is shown.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class privacy_notice implements renderable, templatable {
    /** @var string Name of the form element that holds the notice. */
    public const ELEMENT = 'local_slxdsignup_privacynotice';

    /**
     * Constructor.
     *
     * @param string $content HTML of the notice, as stored in the setting.
     */
    public function __construct(
        /** @var string HTML of the notice, as stored in the setting. */
        protected string $content
    ) {
    }

    /**
     * Notice of the settings of the plugin, or null if the setting is empty.
     *
     * @return self|null
     */
    public static function from_config(): ?self {
        $content = trim((string) get_config('local_slxdsignup', 'privacynotice'));
        return $content === '' ? null : new self($content);
    }

    /**
     * Adds the notice to the sign-up form, outside any open section, if the setting is not empty.
     *
     * Called from the sign-up form hook, so the notice comes after the fields of the form and before the site policy
     * agreement (if any) and the buttons.
     *
     * @param \MoodleQuickForm $mform Sign-up form.
     * @return bool Whether the notice has been added.
     */
    public static function add_to_form(\MoodleQuickForm $mform): bool {
        global $OUTPUT;

        $notice = self::from_config();
        if ($notice === null) {
            return false;
        }
        $mform->addElement('static', self::ELEMENT, '', $OUTPUT->render($notice));
        // Out of the last section of custom profile fields, which may be collapsed.
        $mform->closeHeaderBefore(self::ELEMENT);
        return true;
    }

    /**
     * Data for the template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        return [
            'content' => format_text($this->content, FORMAT_HTML, ['context' => \core\context\system::instance()]),
        ];
    }
}
