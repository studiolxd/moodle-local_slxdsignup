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

namespace local_slxdsignup\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/form/hidden.php');

/**
 * A form field that is not drawn and whose value is another field's, as submitted.
 *
 * It takes the place of a field that the user no longer fills in (the username when it is the email address, the
 * repeated email address) and that core still reads from the form's data. Its value is always the source's: one
 * posted under its own name is ignored.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class copy_element extends \MoodleQuickForm_hidden {
    /** @var string The field whose value this one takes. */
    private string $source;

    /** @var bool Whether the value is lower-cased. */
    private bool $lowercase;

    /**
     * Constructor.
     *
     * @param string|null $elementname Name of the field.
     * @param string $source The field whose value this one takes.
     * @param bool $lowercase Whether the value is lower-cased.
     */
    public function __construct($elementname = null, $source = '', $lowercase = false) {
        parent::__construct($elementname, '');
        $this->source = (string) $source;
        $this->lowercase = (bool) $lowercase;
    }

    /**
     * Nothing is drawn: the field has no input of its own.
     *
     * @return string
     */
    public function toHtml() { // phpcs:ignore moodle.NamingConventions.ValidFunctionName.LowercaseMethod
        return '';
    }

    /**
     * The source's submitted value, trimmed (and lower-cased, if asked), whatever was posted under this name.
     *
     * @param array $submitvalues Submitted values.
     * @param bool $assoc Whether to return the value as an array keyed by the field's name.
     * @return mixed
     */
    public function exportValue(&$submitvalues, $assoc = false) { // phpcs:ignore moodle.NamingConventions
        $value = $submitvalues[$this->source] ?? '';
        $value = is_string($value) ? trim($value) : '';
        if ($this->lowercase) {
            $value = \core_text::strtolower($value);
        }
        return $this->_prepareValue($value, $assoc);
    }
}
