=== Affiliates Manager Simple Membership Integration ===
Contributors: wp.insider, affmngr
Donate link: https://wpaffiliatemanager.com/
Tags: simple membership, membership, affiliate, affiliates, users, affiliates manager, integration
Requires at least: 3.8
Tested up to: 6.7
Stable tag: 1.0.5
License: GPLv2 or later

Process an affiliate commission via Affiliates Manager after a Simple Membership payment

== Description ==

This addon allows you to integrate Simple Membership plugin with the Affiliates Manager plugin.

When a user pay for membership on your site, this addon will check to see if the user was referred to your site by an affiliate. It will then give commission to the affiliate who referred the user.

This addon requires the [Affiliates Manager Plugin](https://wordpress.org/plugins/affiliates-manager/) and [Simple Membership Plugin](https://wordpress.org/plugins/simple-membership/).

Read the usage documentation [here](https://wpaffiliatemanager.com/affiliates-manager-and-simple-membership-integration/)

== Installation ==

1. Upload `affiliatemgr-simple-membership-integration` folder to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress

== Frequently Asked Questions ==
None

== Screenshots ==
Check the following page for screenshots
https://wpaffiliatemanager.com/

== Changelog ==

= 1.0.5 =
* Added a new settings page (Affiliates Manager > Simple Membership) with an option to enable or disable commissions on subscription renewal payments. On existing sites, renewals work as before until this option is saved.
* Added support for commissions on Stripe and PayPal subscription renewal payments (when the option is enabled). PayPal subscription renewals require a recent version of Simple Membership.
* Fixed an issue where a one-time payment could give the commission to the affiliate of the member's older subscription.
* Improved the affiliate tracking of subscription payments.
* The "Disable Own Referrals" option now also checks the WordPress user ID of the member who paid (requires Affiliates Manager 2.9.59 or later).

= 1.0.4 =
* Added support for subscription payments.

= 1.0.3 =
* Added support for customer email address.

= 1.0.2 =
* Added payment tracking for Stripe and Braintree gateways.

= 1.0.1 =
* First commit to wordpress.org

== Upgrade Notice ==
None
