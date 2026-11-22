<?php
/**
 * Store-wide settings.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds WooCommerce > Settings > Products > Choking hazard.
 */
final class Sim0CHW_Settings {

	/**
	 * Section id.
	 */
	const SECTION = 'sim0chw';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'woocommerce_get_sections_products', array( __CLASS__, 'add_section' ) );
		add_filter( 'woocommerce_get_settings_products', array( __CLASS__, 'get_settings' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( SIM0CHW_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Settings page URL.
	 *
	 * @return string
	 */
	public static function url() {
		return admin_url( 'admin.php?page=wc-settings&tab=products&section=' . self::SECTION );
	}

	/**
	 * Add the section.
	 *
	 * @param array<int|string, mixed> $sections Sections.
	 * @return array<int|string, mixed>
	 */
	public static function add_section( $sections ) {
		$sections[ self::SECTION ] = __( 'Choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' );
		return $sections;
	}

	/**
	 * Settings for the section. WooCommerce checks the manage_woocommerce capability and the settings nonce on save,
	 * and select fields only accept listed options.
	 *
	 * @param array<int|string, mixed> $settings Settings.
	 * @param string                   $section  Current section.
	 * @return array<int|string, mixed>
	 */
	public static function get_settings( $settings, $section ) {
		if ( self::SECTION !== $section ) {
			return $settings;
		}

		return array(
			array(
				'title' => __( 'Choking hazard warnings', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'desc'  => Sim0CHW_Onboarding::status_html() . "\n\n" . __( 'Choose the warnings for each product in the product editor (Product data, Choking hazard tab). The text follows 15 U.S.C. 1278 and 16 CFR 1500.19. This plugin displays warnings and is not legal advice.', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'type'  => 'title',
				'id'    => 'sim0chw_text',
			),
			array(
				'title'   => __( 'Signal word', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'id'      => 'sim0chw_signal',
				'type'    => 'select',
				'default' => 'WARNING:',
				'options' => Sim0CHW_Warning::signal_words(),
			),
			array(
				'title'   => __( 'Product page', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'id'      => 'sim0chw_location',
				'type'    => 'select',
				'default' => 'after_cart',
				'options' => array(
					'after_price' => __( 'Below the price', 'sim0-choking-hazard-warnings-for-woocommerce' ),
					'after_cart'  => __( 'Below the add to cart button', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				),
			),
			array(
				'title'   => __( 'Remove data on uninstall', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'desc'    => __( 'Delete the choking hazard product data and settings of this plugin when it is deleted.', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'id'      => 'sim0chw_remove_data',
				'type'    => 'checkbox',
				'default' => 'no',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'sim0chw_text',
			),
		);
	}

	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param array<int|string, string> $links Links.
	 * @return array<int|string, string>
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a>' );
		return $links;
	}
}
