<?php
/**
 * Plugin Name:          Sim0 Choking Hazard and Small Parts Warnings for WooCommerce
 * Description:          Add US choking hazard warnings (16 CFR 1500.19 and 1500.20) to WooCommerce products and show them on the product page.
 * Version:              1.0.4
 * Author:               Joe Simo
 * Text Domain:          sim0-choking-hazard-warnings-for-woocommerce
 * Domain Path:          /languages
 * Requires at least:    6.5
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * WC requires at least: 8.5
 * WC tested up to:      11.3
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

define( 'SIM0CHW_VERSION', '1.0.4' );
define( 'SIM0CHW_FILE', __FILE__ );
define( 'SIM0CHW_PATH', plugin_dir_path( __FILE__ ) );
define( 'SIM0CHW_URL', plugin_dir_url( __FILE__ ) );

require_once SIM0CHW_PATH . 'includes/class-sim0chw-warning.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-data.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-admin.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-settings.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-onboarding.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-frontend.php';
require_once SIM0CHW_PATH . 'includes/class-sim0chw-plugin.php';

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

// Start on init, not plugins_loaded, so translated labels are not loaded too early (WordPress 6.7+).
add_action( 'init', array( 'Sim0CHW_Plugin', 'init' ), 5 );
