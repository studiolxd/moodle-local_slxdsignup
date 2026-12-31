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
 * English strings for local_slxdsignup.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['emailasusername'] = 'Email address as the username';
$string['emailasusername_desc'] = 'The form has no Username field: the username of the new account is its email address, in lower case. Users log in with their email address. A username is not changed when its email address is.';
$string['emailasusername_invalid'] = 'This email address has characters that a username cannot have.';
$string['emailonce'] = 'Ask for the email address once';
$string['emailonce_desc'] = 'Without the "Email (again)" field.';
$string['hiddenfields'] = 'Standard fields to hide in the sign-up form';
$string['hiddenfields_desc'] = 'Standard fields of the sign-up form (Create new account) that are not shown. Only optional fields can be hidden; a new user gets the default of the site for them (Default city and Default country, in Location settings). With nothing selected, the form is not changed.';
$string['hidecancel'] = 'Without the Cancel button';
$string['hidecancel_desc'] = 'The form only has the button to create the account.';
$string['namesfirst'] = 'Names first';
$string['namesfirst_desc'] = 'The name fields (first name and last name) are the first ones of the form.';
$string['passwordpolicyafter'] = 'Password policy under the password';
$string['passwordpolicyafter_desc'] = 'The text of the password policy goes under the Password field, which it describes, instead of above it.';
$string['pluginname'] = 'Sign-up form';
$string['privacy:metadata'] = 'The Sign-up form plugin does not store any personal data: it only removes fields from the sign-up form and shows a data protection notice.';
$string['privacynotice'] = 'Basic data protection information';
$string['privacynotice_desc'] = 'Text shown in the sign-up form, after the fields and before the buttons, under the heading "Basic data protection information": the first layer of the information about the processing of personal data (controller, purpose, legal basis, recipients, rights and a link to the full privacy policy). It is informative, not a checkbox. Leave it empty to show nothing.';
$string['privacynotice_heading'] = 'Basic data protection information';
$string['terms_accept'] = 'I accept the <a href="{$a}" target="_blank">Terms and conditions</a>';
$string['terms_missing'] = 'Accept the Terms and conditions to create your account.';
$string['termsurl'] = 'Terms and conditions';
$string['termsurl_desc'] = 'Address of the terms that whoever creates an account has to accept: the form has a required checkbox that links to them. Users who already have an account are not asked for anything. Leave it empty for no checkbox.';
