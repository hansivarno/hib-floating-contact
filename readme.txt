=== HIB Floating Contact ===
Contributors: hansivar
Tags: floating contact, contact buttons, phone, messaging
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add floating contact buttons for calls, email, messaging, and directions. Choose where the menu appears on desktop and mobile.

== Description ==

A customer halfway down a long page may want directions, a quick call or a written reply. Put the channels you actually answer within reach without embedding a third-party chat service.

**Features**

* Show the contact methods your team monitors, in the order you prefer.
* Customize labels and icons, or open a single destination directly.
* Limit the menu to selected pages and control its position on phones.

**Ways to use it**

* Put the front desk phone first and email second for a hotel.
* Offer both Google Maps and Apple Maps for a new visitor entrance.

**Getting started**

Open HIB Tools → Floating Contact. Expand a contact method, enable it and enter its public destination. Use international numbers, a public email address, a social username or a street address as indicated. Drag the handles or use the up and down buttons. Save and visit an included page. The button appears automatically. No shortcode or block is needed.

If no button appears, check the main switch, method switches, valid values, included IDs and mobile setting. WhatsApp needs a country code. For Signal use a number starting with + or a signal.me HTTPS link. LinkedIn expects a full LinkedIn URL. Custom links require HTTPS. The button automatically makes room for the Web Wizard chat button and the Frontlight lock. Back to Top moves above the contact button when needed. The preview prints destinations without opening them. Sample contacts are never published.

[Read the HIB Floating Contact guide](https://www.hansivar.no/hib-floating-contact.html#how)

**Privacy**

All features work locally without sharing. See External services for optional, private website sharing. Following a contact link opens the app or website you selected. A provider receives the destination and request when the visitor follows that link. No remote chat widget or map is embedded.

== External services ==

Website sharing is optional and off by default. Only an administrator who checks the consent box and selects Share once sends the website domain (no URL path), plugin identifier and a random removal key to HIB Tools at plugins.hansivar.no. This lets the developer privately see where this plugin is used. There is no background reporting. The service records the submission time and a hash of the key. It expires after 90 days. To remove it sooner, choose Withdraw and delete submission in this plugin before uninstalling. A withdrawal sends the same three fields to identify your own submission. Uninstalling alone does not contact the service.

[Service terms](https://www.hansivar.no/shop/terms/) · [Privacy policy](https://www.hansivar.no/shop/privacy/)

== Installation ==

1. Install HIB Floating Contact from Plugins > Add New Plugin or upload the plugin ZIP.
2. Activate it and open HIB Tools > Floating Contact in your dashboard.
3. Review the defaults in the live preview and save your changes.

== Frequently Asked Questions ==

= Can one tap open a single method? =

Yes. Enable direct access and move the preferred channel to the top. The first valid enabled method is used.

= Can I use my own icons? =

Choose a local image for each method and a portrait or logo for the menu. A remote media URL is ignored. No external contact service loads before the visitor selects it.

= How does keyboard navigation work? =

Focus the button, open it with Enter or Space, and use Tab to move through options. Escape closes the list and returns focus to the button.

= What happens if I deactivate or delete the plugin? =

Deactivation keeps your settings. To remove them on deletion, select Erase settings in Plugin preferences and save before deleting the plugin.

== Screenshots ==

1. Visitors can open the floating menu to call, email, or find the studio.
2. The settings page shows the contact button and menu preview.
3. Contact methods can be reordered and given custom labels.
4. The expanded contact menu on a phone.

== Changelog ==

= 1.0.4 =

* Place the HIB Tools menu lower in the WordPress dashboard and reuse an existing HIB menu when available.
* Use a longer PHP namespace and menu identifier while preserving saved settings, blocks and shortcodes.
* Align stacked phone buttons and keep contact menus separate from their neighbors.
* Automatically use contrasting text and icons on the contact button when the saved colors are difficult to read. Keep the original preference.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.3 =

* Stack the contact button with other floating controls on phones and larger screens.
* Keep the contact menu scrollable when the button moves up to make room.
* Allow space for the Footer Manager mobile dock, FrontPage navigation arrows and Header Master search controls.

= 1.0.2 =

* Add optional, private website sharing for site administrators. Sharing is off by default.
* Allow administrators to withdraw submissions or let them expire after 90 days.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Filter public markup while preserving icons and controls.

= 1.0.0 =

* First public release of HIB Floating Contact.
* Put phone, email, directions and messaging in one small menu that stays within reach as visitors scroll.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.4 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
