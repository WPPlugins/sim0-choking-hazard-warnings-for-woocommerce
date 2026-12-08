<?php
/**
 * Product editor fields.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds a Choking hazard tab to the product data box.
 */
final class Sim0CHW_Admin {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'add_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'render_panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save_product' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'manage_edit-product_columns', array( __CLASS__, 'add_list_column' ), 20 );
		add_action( 'manage_product_posts_custom_column', array( __CLASS__, 'render_list_column' ), 10, 2 );
	}

	/**
	 * Add a Choking hazard column to the Products list, so it is easy to see which products still need one.
	 *
	 * @param array<string, string> $columns Columns.
	 * @return array<string, string>
	 */
	public static function add_list_column( $columns ) {
		$out = array();
		foreach ( $columns as $key => $label ) {
			if ( 'date' === $key ) {
				$out['sim0chw'] = __( 'Choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' );
			}
			$out[ $key ] = $label;
		}
		if ( ! isset( $out['sim0chw'] ) ) {
			$out['sim0chw'] = __( 'Choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' );
		}
		return $out;
	}

	/**
	 * Render the Choking hazard column: Shown when the product page shows one, Not set otherwise.
	 *
	 * @param string $column  Column id.
	 * @param int    $post_id Product id.
	 * @return void
	 */
	public static function render_list_column( $column, $post_id ) {
		if ( 'sim0chw' !== $column ) {
			return;
		}
		$product = wc_get_product( $post_id );
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		if ( null !== Sim0CHW_Data::get_warning( $product ) ) {
			echo '<span class="sim0chw-col-shown">' . esc_html__( 'Shown', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span>';
		} else {
			echo '<span class="sim0chw-col-unset">' . esc_html__( 'Not set', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span>';
		}
	}

	/**
	 * Add the product data tab.
	 *
	 * @param array<int|string, mixed> $tabs Tabs.
	 * @return array<int|string, mixed>
	 */
	public static function add_tab( $tabs ) {
		$tabs['sim0chw'] = array(
			'label'    => __( 'Choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'target'   => 'sim0chw_product_data',
			'class'    => array(),
			'priority' => 77,
		);
		return $tabs;
	}

	/**
	 * Warning styles on the product edit screen, for the preview.
	 *
	 * @param string $hook Current admin page.
	 * @return void
	 */
	public static function enqueue( $hook ) {
		$list_screen = get_current_screen();
		if ( 'edit.php' === $hook && $list_screen && 'edit-product' === $list_screen->id ) {
			wp_register_style( 'sim0chw-list', false, array(), SIM0CHW_VERSION );
			wp_enqueue_style( 'sim0chw-list' );
			wp_add_inline_style( 'sim0chw-list', '.wp-list-table .column-sim0chw{width:8em;}.sim0chw-col-unset{color:#646970;}' );
			return;
		}
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'product' !== get_post_type() ) {
			return;
		}
		wp_enqueue_style( 'sim0chw-frontend', SIM0CHW_URL . 'assets/css/frontend.css', array(), SIM0CHW_VERSION );
	}

	/**
	 * Render the product data panel.
	 *
	 * @return void
	 */
	public static function render_panel() {
		global $product_object;

		if ( ! $product_object instanceof WC_Product ) {
			return;
		}

		$data = Sim0CHW_Data::get_own( $product_object );

		echo '<div id="sim0chw_product_data" class="panel woocommerce_options_panel hidden">';
		echo '<input type="hidden" name="sim0chw_panel" value="1" />';

		echo '<div class="options_group">';
		echo '<p class="form-field"><strong>' . esc_html__( 'US choking hazard warnings (16 CFR 1500.19 and 1500.20)', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</strong></p>';
		woocommerce_wp_checkbox(
			array(
				'id'          => 'sim0chw_small_parts',
				'label'       => __( 'Small parts', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'description' => __( 'A toy or game for children 3 to under 6 that includes a small part.', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'value'       => $data['small_parts'],
				'cbvalue'     => 'yes',
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'          => 'sim0chw_balloon',
				'label'       => __( 'Latex balloon', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'description' => __( 'A latex balloon, or a toy or game that contains one.', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'value'       => $data['balloon'],
				'cbvalue'     => 'yes',
			)
		);
		woocommerce_wp_select(
			array(
				'id'          => 'sim0chw_ball',
				'label'       => __( 'Small ball', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'options'     => Sim0CHW_Warning::item_choices(),
				'value'       => $data['ball'],
				'description' => __( 'A small ball passes through a 1.75 inch (44.4 mm) hole.', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'desc_tip'    => true,
			)
		);
		woocommerce_wp_select(
			array(
				'id'      => 'sim0chw_marble',
				'label'   => __( 'Marble', 'sim0-choking-hazard-warnings-for-woocommerce' ),
				'options' => Sim0CHW_Warning::item_choices(),
				'value'   => $data['marble'],
			)
		);
		echo '</div>';

		$warning = Sim0CHW_Data::get_warning( $product_object );
		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Saved warning preview', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</strong></p>';
		if ( null === $warning ) {
			echo '<p class="form-field">' . esc_html__( 'No warning is shown. Choose what applies, then update the product.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p>';
		} else {
			echo '<div class="form-field">';
			Sim0CHW_Frontend::render_warning( $warning );
			echo '</div>';
		}
		if ( $product_object->is_type( 'variable' ) ) {
			echo '<p class="form-field">' . esc_html__( 'This warning covers all variations of this product.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p>';
		}
		echo '<p class="form-field">' . esc_html__( 'This plugin displays the warnings you choose. Whether a product needs them depends on the product, its intended ages and its test results.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p>';
		echo '</div>';

		echo '</div>';
	}

	/**
	 * Save product fields. WooCommerce verifies the product edit nonce and the edit_post capability before
	 * this hook runs; the capability is checked again here.
	 *
	 * @param WC_Product $product Product being saved.
	 * @return void
	 */
	public static function save_product( $product ) {
		if ( ! current_user_can( 'edit_post', $product->get_id() ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified by WC_Admin_Meta_Boxes::save_meta_boxes().
		if ( empty( $_POST['sim0chw_panel'] ) ) {
			return;
		}
		$data = array();
		foreach ( array_keys( Sim0CHW_Data::fields() ) as $key ) {
			$name         = 'sim0chw_' . $key;
			$data[ $key ] = isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ? sanitize_key( wp_unslash( $_POST[ $name ] ) ) : '';
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		Sim0CHW_Data::set( $product, $data );
	}
}
