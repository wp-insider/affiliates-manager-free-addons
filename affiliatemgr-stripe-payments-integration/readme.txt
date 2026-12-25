=== Affiliates Manager Stripe Payments Integration ===
Contributors: wp.insider, wpaffiliatemgr, affmngr
Donate link: https://wpaffiliatemanager.com/
Tags: affiliate, affiliates, stripe, payment, affiliates manager, integration
Requires at least: 3.8
Tested up to: 6.7
Stable tag: 1.0.2
License: GPLv2 or later

Process an affiliate commission via Affiliates Manager after a Stripe Payments checkout

== Description ==

This addon allows you to integrate Stripe Payments with the Affiliates Manager plugin.

When a user pays for an item on your site, this addon will check to see if the user was referred to by an affiliate. It will then give commission to the affiliate who referred the user.

This addon requires the [Affiliates Manager](https://wordpress.org/plugins/affiliates-manager/) and [Stripe Payments](https://wordpress.org/plugins/stripe-payments/) plugins.

Read the usage instructions [here](https://wpaffiliatemanager.com/affiliates-manager-stripe-payments-integration/)

== Installation ==

1. Upload `affiliatemgr-stripe-payments-integration` folder to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress

== Frequently Asked Questions ==
None

== Screenshots ==
Check the following page for screenshots
https://wpaffiliatemanager.com/

== Changelog ==

= Unreleased =
* One-time Stripe payments now pass the buyer's WordPress user ID to Affiliates Manager when available, so Disable Own Referrals can detect a matching account even if the billing email differs.
* Fixed: a subscription renewal payment did not award a commission, because the affiliate ID saved with the subscription was not read correctly.

= 1.0.2 =
* The addon can now award a commission for a subscription/recurring payment.

= 1.0.1 =
* First commit to wordpress.org

== Upgrade Notice ==
None
