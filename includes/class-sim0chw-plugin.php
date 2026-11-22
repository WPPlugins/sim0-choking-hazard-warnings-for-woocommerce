<?php
/**
 * Bootstrap.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin bootstrap.
 */
final class Sim0CHW_Plugin {

	/**
	 * Start the plugin once WooCommerce is available.
	 *
	 * @return void
	 */
	public static function init() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( __CLASS__, 'missing_wc_notice' ) );
			return;
		}

		Sim0CHW_Frontend::init();

		if ( is_admin() ) {
			Sim0CHW_Admin::init();
			Sim0CHW_Settings::init();
			Sim0CHW_Onboarding::init();
		}
	}

	/**
	 * Notice when WooCommerce is not active.
	 *
	 * @return void
	 */
	public static function missing_wc_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Sim0 Choking Hazard Warnings for WooCommerce needs WooCommerce to be installed and active.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p></div>';
	}
}
