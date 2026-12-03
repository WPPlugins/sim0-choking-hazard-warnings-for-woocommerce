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
	 * Paid plugin on Gumroad (verified live before this commit).
	 */
	const PRO_URL = 'https://joesimo.gumroad.com/l/toy-safety-warnings';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'woocommerce_get_sections_products', array( __CLASS__, 'add_section' ) );
		add_filter( 'woocommerce_get_settings_products', array( __CLASS__, 'get_settings' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( SIM0CHW_FILE ), array( __CLASS__, 'action_links' ) );
		add_action( 'woocommerce_admin_field_sim0chw_pro_card', array( __CLASS__, 'render_pro_card' ) );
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
			array(
				'type' => 'sim0chw_pro_card',
			),
		);
	}

	/**
	 * Settings and Get Pro links on the Plugins screen.
	 *
	 * @param array<int|string, string> $links Links.
	 * @return array<int|string, string>
	 */
	public static function action_links( $links ) {
		$settings = '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a>';
		$pro      = '<a href="' . esc_url( self::PRO_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Get Pro', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a>';
		array_unshift( $links, $settings, $pro );
		return $links;
	}

	/**
	 * Static Get Pro card at the bottom of this plugin's settings section only.
	 *
	 * @return void
	 */
	public static function render_pro_card() {
		echo '<div class="sim0chw-pro-card" style="margin:16px 0 0;max-width:800px;padding:12px 16px;border:1px solid #c3c4c7;border-radius:4px;background:#fff;">';
		echo '<p style="margin:0 0 8px;">' . esc_html__( 'A separate paid plugin, Toy Safety Warnings for WooCommerce, is $49 a year and adds an EU age warning, "Not suitable for children under 36 months," plus other EU toy warnings you enter, warnings on shop and category pages, category rules, a warning for each variation, a store default warning, a cart and checkout notice, warnings in customer order emails, a Toys missing a warning report, CSV import and export, and the [toy_safety_warning] shortcode.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p>';
		echo '<p style="margin:0;"><a class="button button-secondary" href="' . esc_url( self::PRO_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Get Pro', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a></p>';
		echo '</div>';
	}
}
