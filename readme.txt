=== Sim0 Choking Hazard and Small Parts Warnings for WooCommerce ===
Contributors: joesimo
Tags: choking hazard, small parts warning, small parts, toys, toy safety
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
WC requires at least: 8.5
WC tested up to: 11.3
Stable tag: 1.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add choking hazard and small parts warnings to WooCommerce toy pages: small parts, balloons, small balls and marbles, worded per 16 CFR 1500.19.

== Description ==

US law asks sellers of certain toys and games for young children to show a choking hazard warning, including a small parts warning when the product has small parts. Under 15 U.S.C. 1278(c) and 16 CFR 1500.20, this also applies to a website that offers a direct way to buy the product, so the warning belongs on the product page.

Sim0 Choking Hazard and Small Parts Warnings adds a Choking hazard tab to the product editor. You tick what applies to the product (small parts, balloons, small balls or marbles), and the plugin shows the matching cautionary statement from 16 CFR 1500.19 on the product page, under the signal word, the safety alert triangle and the words CHOKING HAZARD.

= The six statements =

* Small parts. Not for children under 3 yrs.
* Children under 8 yrs. can choke or suffocate on uninflated or broken balloons. Adult supervision required. Keep uninflated balloons from children. Discard broken balloons at once.
* This toy is a small ball. Not for children under 3 yrs.
* Toy contains a small ball. Not for children under 3 yrs.
* This toy is a marble. Not for children under 3 yrs.
* Toy contains a marble. Not for children under 3 yrs.

When more than one statement applies, they are shown together under one signal word and hazard line, as 16 CFR 1500.19 allows.

= Quick start =

1. Go to WooCommerce > Settings > Products > Choking hazard and choose the signal word and where the warning shows.
2. Edit a product and open the Choking hazard tab in the Product data box.
3. Tick Small parts or Latex balloon, or choose an option for Small ball or Marble.
4. Update the product. The Saved warning preview under the fields shows the exact text shoppers will see.

= Store settings =

* Signal word: WARNING: or SAFETY WARNING:
* Show the warning below the price or below the add to cart button
* Opt-in clean uninstall

= Other details =

* Works with classic themes such as Storefront and with block themes such as Twenty Twenty-Five
* For a variable product, the warning set on the product covers all of its variations
* Bulk edit: set small parts, latex balloon, small ball and marble warnings on many products at once from Products > All Products
* Products list filter: filter Products > All Products by choking hazard status or warning type (small parts, latex balloon, small ball, or marble)
* Declares compatibility with High-Performance Order Storage (HPOS) and the Cart and Checkout blocks
* No tracking, no ads, no external requests
* Translation ready. The warning statements stay in English, as written in the regulation
* Developer filter: `sim0chw_warning`

= Important =

This plugin helps you display choking hazard warnings. It is not legal advice and does not decide whether a product needs a warning. That depends on the product, the ages it is meant for and its test results. The plugin does not cover warnings that must be on the product, its packaging or in catalogs. Check your obligations with a qualified advisor.

= Pro version =

This plugin is complete and stays free. A separate paid plugin, [Toy Safety Warnings for WooCommerce](https://joesimo.gumroad.com/l/toy-safety-warnings), is $49 a year and adds an EU age warning, "Not suitable for children under 36 months," plus other EU toy warnings you enter, warnings on shop and category pages, category rules, a warning for each variation, a store default warning, a cart and checkout notice, warnings in customer order emails, a Toys missing a warning report, CSV import and export, and the [toy_safety_warning] shortcode.

Launch offer: 25% off your first year with code LAUNCH25, through December 31, 2026, on the [Toy Safety Warnings for WooCommerce](https://joesimo.gumroad.com/l/toy-safety-warnings?offer_code=LAUNCH25) page.

== Installation ==

1. Install and activate WooCommerce.
2. In WordPress, go to Plugins > Add New, search for "Sim0 Choking Hazard and Small Parts Warnings", then install and activate it.
3. Go to WooCommerce > Settings > Products > Choking hazard and check the store settings.
4. Edit a product, open the Choking hazard tab in the Product data box, choose what applies and update the product.

== Frequently Asked Questions ==

= Can I add the same choking hazard warning to many products at once? =

Yes. In Products > All Products, tick the products, choose Edit under Bulk actions and click Apply. The choking hazard fields are at the bottom of the bulk edit box: set Small parts or Latex balloon to Yes, or pick an option for Small ball or Marble, then click Update. Fields left on No change keep each product's current value, and No removes that statement. The Choking hazard column then shows which products have a warning.

= I activated the plugin but my shoppers see nothing. What do I do? =

Nothing shows until a choking hazard warning is set up on a product. After activation, a short notice on the Plugins screen links to your newest product: open the Choking hazard tab in the Product data box and tick the hazards that apply, then update the product. The notice goes away once that is done, or for good when you dismiss it. The plugin shows no notices on other admin screens. The settings page also says whether anything is showing yet.

= What is a small parts warning? =

A small parts warning is the choking hazard statement for a toy or game with small parts that is meant for children 3 and up. In this plugin, tick Small parts. The product page then shows the statement "Small parts. Not for children under 3 yrs." under the words CHOKING HAZARD. The wording follows 16 CFR 1500.19.

= Does this cover other toy safety labels? =

This plugin covers the six choking hazard statements in 16 CFR 1500.19: small parts, balloons, small balls and marbles. It does not cover other toy safety labels.

= Where are the settings? =

WooCommerce > Settings > Products > Choking hazard.

= Where does the warning appear for shoppers? =

On the single product page, below the price or below the add to cart button, depending on the Product page setting.

= Which option do I pick for a small ball or a marble? =

Choose "The product is one" when the product itself is a small ball or a marble meant for children 3 and up. Choose "A toy or game for ages 3 to under 8 that contains one" when the product contains a small ball or a marble.

= Can I change the wording? =

The statements follow the wording in the regulation, so the plugin does not offer a text field for them. Developers can change the output with the `sim0chw_warning` filter.

= Can I set a different warning for each variation? =

Not in this plugin. The warning set on a variable product covers all of its variations.

= Does the plugin send any data anywhere? =

No. It makes no external requests and does not track anything. All data stays in your WordPress database.

= Is data removed when I delete the plugin? =

Only if you tick "Remove data on uninstall" in the settings before deleting the plugin. This keeps your warnings safe if you delete and reinstall.

= Which WooCommerce products need a choking hazard warning? =

That depends on the product and the ages it is meant for, so the plugin does not decide it for you. The rules are in 15 U.S.C. 1278 and 16 CFR 1500.19 and 1500.20. Ask a qualified advisor or your testing lab. When a warning applies, tick it in the Choking hazard tab and the plugin shows the statement from 16 CFR 1500.19.

= Is this choking hazard warning plugin free? =

Yes. It is free and GPL licensed, with no ads, no tracking and no external requests.

= How can I see which products already show a choking hazard warning? =

Open Products > All Products. The color-coded Choking hazard column says Shown in green for products that show a choking hazard warning and Not set for the rest. Hover over Shown to see which warning types are active on that product. Use the Filter by choking hazard dropdown above the table to list products with a warning shown, without one, or with a specific warning type (small parts, latex balloon, small ball, or marble), then use Bulk actions > Edit to update them together. You can hide the column under Screen Options.

== Screenshots ==

1. A choking hazard warning for a toy with small parts and a small ball, below the add to cart button (Storefront theme).
2. The Choking hazard tab in the product editor: small parts, latex balloon, small ball and marble options, with the saved warning preview.
3. Store settings for the signal word and position under WooCommerce > Settings > Products > Choking hazard.
4. The Choking hazard column in Products > All Products shows which products have a warning.
5. Choking hazard fields in Products > Bulk actions > Edit set the same warning on many products at once.
6. New in 1.0.6: Filter Products > All Products by choking hazard status or warning type before bulk editing.

== Changelog ==

= 1.0.6 =
* New: Filter by choking hazard dropdown in Products > All Products, so you can filter by warning shown, not set, or warning type (small parts, latex balloon, small ball, or marble) before bulk editing.
* Clearer Choking hazard column: Shown is now color-coded in green, and hovering over Shown lists the active warning types for that product.

= 1.0.5 =
* New: bulk edit. In Products > All Products, choose Bulk actions > Edit to set the small parts, latex balloon, small ball and marble warnings on many products at once. Fields left on No change keep each product's own value.

= 1.0.4 =
* New Choking hazard column in Products > All Products: it says Shown or Not set for each product, so you can spot toys that still need a warning. Hide it under Screen Options if you do not need it.
* Clearer plugin name, short description, FAQ and new screenshots.
* Tested with WordPress 7.2.

= 1.0.3 =
* Settings and Plugins screen: a Get Pro link to the paid Toy Safety Warnings plugin on Gumroad.
* Readme: launch offer of 25% off the first year with code LAUNCH25, through December 31, 2026.

= 1.0.2 =
* The setup notice now shows only on the Plugins screen and can be dismissed for good.

= 1.0.1 =
* New setup notice after activation: it links to your newest product and goes away once a product has a warning, or when you dismiss it.
* The settings page now says whether a warning is showing yet and links to a product page.
* Removes the per-user dismissal setting on uninstall when "Remove data on uninstall" is ticked.
* Clearer short description, tags, first paragraph and FAQ, including small parts warning and toy safety wording.
* Tested with WooCommerce 11.3.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.6 =
Adds a Filter by choking hazard dropdown to Products > All Products and a color-coded Choking hazard column with active warning tooltips.

= 1.0.5 =
Adds choking hazard fields to Products > Bulk actions > Edit, so you can set one warning on many products at once.

= 1.0.4 =
Adds a Choking hazard column to the Products list. Tested with WordPress 7.2.

= 1.0.3 =
Adds a Get Pro link on the Plugins screen and on the Choking hazard settings page.

= 1.0.2 =
The setup notice shows only on the Plugins screen.

= 1.0.1 =
Adds a setup notice and a status line on the settings page so it is clear what to do first. No changes to your saved data.

= 1.0.0 =
Initial release.
