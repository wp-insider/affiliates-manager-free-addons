=== Affiliates Manager Google reCAPTCHA Integration ===
Contributors: wp.insider, affmngr
Donate link: https://wpaffiliatemanager.com/
Tags: affiliate, affiliates, affiliates manager, google, captcha, recaptcha 
Requires at least: 4.4
Tested up to: 7.2
Stable tag: 1.0.8
License: GPLv2 or later

An addon for the Affiliates Manager plugin to add Google reCAPTCHA to the registration page

== Description ==

This addon allows you to specify your Google reCAPTCHA V2 API credentials in the addon settings. 

When affiliates go to the registration page, they will need to manually verify that they are not a robot before submitting the form.

This addon requires the [Affiliates Manager Plugin](https://wordpress.org/plugins/affiliates-manager/).

After you install this addon, go to the Google reCAPTCHA settings interface, specify your V2 API credentials and save the settings.

Read the following page for step by step usage documentation:
https://wpaffiliatemanager.com/affiliates-manager-google-recaptcha-integration/

== Installation ==

1. Upload `affiliatemgr-google-recaptcha-addon` folder to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress

== Frequently Asked Questions ==
None

== Screenshots ==

Check the following page for screenshots:
https://wpaffiliatemanager.com/affiliates-manager-google-recaptcha-integration/

== Changelog ==

= 1.0.8 =
* The reCAPTCHA verification request now uses the WordPress HTTP API. This fixes registration failing on servers with allow_url_fopen disabled.
* A clear error message is now shown on the registration form when the reCAPTCHA verification fails (requires Affiliates Manager 2.9.58+).

= 1.0.7 =
* Added more security to the settings.

= 1.0.6 =
* The addon will now show a warning notice if Google reCAPTCHA settings are not configured.

= 1.0.5 =
* Updated the Google reCAPTCHA library to version 1.2.1.

= 1.0.4 =
* Fixed a type in the plugin settings.

= 1.0.3 =
* Added admin notices for sites that are not using PHP 5.3.2 or higher

= 1.0.2 =
* Fixed an issue that was causing a fatal error on some sites
* Updated the Google reCAPTCHA library

= 1.0 =
* First commit to wordpress.org

== Upgrade Notice ==
None
