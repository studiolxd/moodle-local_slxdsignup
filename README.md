# Sign-up form (`local_slxdsignup`)

Español: [README.es.md](README.es.md)

Moodle local plugin that lets you **remove optional standard fields from the sign-up form** (*Create new account*,
`login/signup.php`), **show the basic data protection information** (the "first layer" of GDPR article 13) before
the buttons and **simplify the form** (email address as the username, email address once, names first, password policy
under the password, no Cancel), without changing the core. Developed by Studio LXD; it is generic (no texts or data of any organisation).

## Requirements

- Moodle 4.5 to 5.3 (`requires = 2024100700`, `supported = [405, 503]`) and PHP 8.1 or later (the minimum required by
  the Moodle version).
- No dependencies on other plugins.
- Version 0.5.0, maturity ALPHA.

## Installation

1. Copy the folder to `local/slxdsignup` (in Moodle 5.1 or later, `public/local/slxdsignup`).
2. Run the upgrade: *Site administration > Notifications*, or `php admin/cli/upgrade.php`.

## Configuration

*Site administration > Plugins > Local plugins > Sign-up form*:

| Setting | Name | Default | What it does |
|---|---|---|---|
| Standard fields to hide in the sign-up form | `local_slxdsignup/hiddenfields` | None | Multiple selection of the fields that are not shown in the sign-up form: **City/town** (`city`) and **Country** (`country`). Stored as a comma-separated list (`city,country`). |
| Names first | `local_slxdsignup/namesfirst` | No | The name fields (first name and last name, in core's order) are the first ones of the form. |
| Email address as the username | `local_slxdsignup/emailasusername` | No | Without the *Username* field: the new account's is its email address, in lower case. Users log in with their email address. A username is not changed when its email address is. |
| Ask for the email address once | `local_slxdsignup/emailonce` | No | Without the *Email (again)* field. |
| Password policy under the password | `local_slxdsignup/passwordpolicyafter` | No | The text of the password policy goes under the *Password* field, which points to it with `aria-describedby`, instead of above it. |
| Without the Cancel button | `local_slxdsignup/hidecancel` | No | The form only has the button to create the account. |
| Terms and conditions | `local_slxdsignup/termsurl` | Empty | Address of the terms: the form has a required checkbox, not ticked, "I accept the Terms and conditions", that links to them. It only concerns new accounts (core's site policy also asks users who already have one). When empty, there is no checkbox. |
| Basic data protection information | `local_slxdsignup/privacynotice` | Empty | Formatted text (HTML editor) shown in the sign-up form before the buttons. When empty, nothing is shown. |

Only **optional** fields are offered: the username, the password, the e-mail address (and its confirmation) and the
required name fields are checked by the core when the account is created, so removing them would break sign-up. Any
other value stored in the setting is ignored.

A user who signs up without those fields gets the **site default** (`core_user::create_user()`): *Default city*
(`defaultcity`) and *Default country* (`country`), in *Site administration > Location > Location settings*. They can
be changed later in the user's profile.

### Basic data protection information

This is the first layer of the information that the GDPR (article 13) requires when collecting data: usually a short
two-column table (*Controller*, *Purpose*, *Legal basis*, *Recipients*, *Rights*, *Additional information*) with a
link to the full privacy policy. It is informative only (not a required checkbox; for accepting a policy there is the
core site policy or `tool_policy`).

It is shown as a region with the heading "Basic data protection information" (string `privacynotice_heading`) and the
text of the setting passed through `format_text()` in the system context (cleaned HTML and site filters). The layout is
in the template `local_slxdsignup/privacy_notice` (Bootstrap classes: border, rounded corners, small text), which a
theme can override in `templates/local_slxdsignup/privacy_notice.mustache`; links should be absolute or relative to
the site root.

## How it works

It implements the callback `local_slxdsignup_extend_signup_form($mform)`, which `core_login_extend_signup_form()` calls
after adding the standard fields and the sign-up profile fields (and before the site policy acceptance and the
buttons). For each chosen field it checks that it exists (`elementExists`) and removes it (`removeElement`); the core
validation (`signup_validate_data()`) does not require city or country.

Then, if the `privacynotice` setting is not empty, it adds the notice (`\local_slxdsignup\output\privacy_notice`, a
renderable/templatable) as the `static` element `local_slxdsignup_privacynotice` and closes the open section before it
(`closeHeaderBefore`), so that it does not end up inside the last category of profile fields. This places it after all
the fields and just before the buttons; if the site uses the core site policy (`sitepolicy`), its acceptance checkbox
is added by the core after the callback, so in that case it goes between the notice and the buttons.

The simplifying options (`\local_slxdsignup\signup_options`), in that same callback:

- **Email address as the username** and **email address once**: core still reads `username` and `email2` when it
  validates the form (`signup_validate_data()`) and creates the account, so their fields are replaced by one that is not
  drawn (`\local_slxdsignup\form\copy_element`) and whose value is always the submitted email address (the username,
  lower-cased); whatever is posted under their names is ignored. The username's errors, a field no longer seen, are told
  on the email address (callback `local_slxdsignup_validate_extend_signup_form()`): it is taken, with core's text for a
  taken email address, or it has characters a username cannot have (`+`, for example, unless the site allows *extended
  characters in usernames*, `extendedusernamechars`).
- **Names first** and **policy under the password**: they move the fields (`removeElement` keeping their rules, and
  `insertElementBefore`).
- **Without Cancel**: the callback cannot remove the button, as core adds the buttons after calling it; it adds the class
  `local-slxdsignup-nocancel` to the page, with which `styles.css` hides it.

## Privacy

It stores no personal data (`null_provider`): it only removes fields from a form and shows a text that is a site
setting.

## Tests

- PHPUnit: `tests/signup_options_test.php` (core's form unchanged by default, names first, policy under the password,
  email address as the username and once with a mocked submission, the no-Cancel class, validation),
  `tests/signup_fields_test.php` (no changes by default, removed fields, unsupported values ignored, setting
  options and the real core sign-up form), `tests/output/privacy_notice_test.php` (empty setting, template with heading
  and cleaned text, position before the buttons in the core form) and `tests/privacy/provider_test.php`.
- CI: `.github/workflows/ci.yml` (moodle-plugin-ci 4; Moodle 4.5, 5.1, 5.2 and 5.3 (PHP 8.1 to 8.4, PostgreSQL 17 and
  MariaDB 11.4)).

## Licence

© 2026 Studio LXD · GNU GPL v3 or later.
