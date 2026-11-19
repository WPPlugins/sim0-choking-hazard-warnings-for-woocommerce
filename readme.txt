=== Sim0 Choking Hazard Warnings for WooCommerce ===
Contributors: joesimo
Tags: choking hazard, toys, small parts, warning, woocommerce
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
WC requires at least: 8.5
WC tested up to: 11.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show US choking hazard warnings for toys, balloons, small balls and marbles on WooCommerce product pages.

== Description ==

US law asks sellers of certain toys and games for young children to show a choking hazard warning. Under 15 U.S.C. 1278(c) and 16 CFR 1500.20, this also applies to a website that offers a direct way to buy the product, so the warning belongs on the product page.

Sim0 Choking Hazard Warnings for WooCommerce adds a Choking hazard tab to the product editor. You tick what applies to the product, and the plugin shows the matching cautionary statement from 16 CFR 1500.19 on the product page, under the signal word, the safety alert triangle and the words CHOKING HAZARD.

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
* Declares compatibility with High-Performance Order Storage (HPOS) and the Cart and Checkout blocks
* No tracking, no ads, no external requests
* Translation ready. The warning statements stay in English, as written in the regulation
* Developer filter: `sim0chw_warning`

= Important =

This plugin helps you display choking hazard warnings. It is not legal advice and does not decide whether a product needs a warning. That depends on the product, the ages it is meant for and its test results. The plugin does not cover warnings that must be on the product, its packaging or in catalogs. Check your obligations with a qualified advisor.

== Installation ==

1. Install and activate WooCommerce.
2. In WordPress, go to Plugins > Add New, search for "Sim0 Choking Hazard Warnings for WooCommerce", then install and activate it.
3. Go to WooCommerce > Settings > Products > Choking hazard and check the store settings.
4. Edit a product, open the Choking hazard tab in the Product data box, choose what applies and update the product.

== Frequently Asked Questions ==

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

== Screenshots ==

1. A choking hazard warning below the add to cart button on a product page.
2. The Choking hazard tab in the product editor, with the saved warning preview.
3. Store settings under WooCommerce > Settings > Products > Choking hazard.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
