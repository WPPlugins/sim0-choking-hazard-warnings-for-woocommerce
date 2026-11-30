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
			return;
		}

		Sim0CHW_Frontend::init();

		if ( is_admin() ) {
			Sim0CHW_Admin::init();
			Sim0CHW_Settings::init();
			Sim0CHW_Onboarding::init();
		}
	}
}
