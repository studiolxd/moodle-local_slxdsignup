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
 * Admin settings of local_slxdsignup.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_slxdsignup', get_string('pluginname', 'local_slxdsignup'));
    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configmultiselect(
            'local_slxdsignup/hiddenfields',
            get_string('hiddenfields', 'local_slxdsignup'),
            get_string('hiddenfields_desc', 'local_slxdsignup'),
            [],
            \local_slxdsignup\signup_fields::get_options()
        ));
        foreach (\local_slxdsignup\signup_options::SETTINGS as $name) {
            $settings->add(new admin_setting_configcheckbox(
                'local_slxdsignup/' . $name,
                get_string($name, 'local_slxdsignup'),
                get_string($name . '_desc', 'local_slxdsignup'),
                0
            ));
        }
        $settings->add(new admin_setting_configtext(
            'local_slxdsignup/termsurl',
            get_string('termsurl', 'local_slxdsignup'),
            get_string('termsurl_desc', 'local_slxdsignup'),
            '',
            PARAM_URL,
            60
        ));
        $settings->add(new admin_setting_confightmleditor(
            'local_slxdsignup/privacynotice',
            get_string('privacynotice', 'local_slxdsignup'),
            get_string('privacynotice_desc', 'local_slxdsignup'),
            ''
        ));
    }
    $ADMIN->add('localplugins', $settings);
}
