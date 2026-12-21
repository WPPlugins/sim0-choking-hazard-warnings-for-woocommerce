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
		add_action( 'restrict_manage_posts', array( __CLASS__, 'render_list_filter' ), 20 );
		add_action( 'pre_get_posts', array( __CLASS__, 'apply_list_filter' ) );
		add_filter( 'posts_where', array( __CLASS__, 'filter_off_where' ), 10, 2 );
		add_action( 'woocommerce_product_bulk_edit_end', array( __CLASS__, 'render_bulk_edit' ) );
		add_action( 'woocommerce_product_bulk_edit_save', array( __CLASS__, 'save_bulk_edit' ) );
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
	 * Short human-readable labels for the active warnings on a product.
	 *
	 * @param WC_Product $product Product.
	 * @return array<int, string>
	 */
	private static function warning_labels( WC_Product $product ): array {
		$data   = Sim0CHW_Data::get_own( $product );
		$labels = array();
		if ( 'yes' === $data['small_parts'] ) {
			$labels[] = __( 'Small parts', 'sim0-choking-hazard-warnings-for-woocommerce' );
		}
		if ( 'yes' === $data['balloon'] ) {
			$labels[] = __( 'Latex balloon', 'sim0-choking-hazard-warnings-for-woocommerce' );
		}
		if ( 'is' === $data['ball'] ) {
			$labels[] = __( 'Small ball', 'sim0-choking-hazard-warnings-for-woocommerce' );
		} elseif ( 'contains' === $data['ball'] ) {
			$labels[] = __( 'Contains small ball', 'sim0-choking-hazard-warnings-for-woocommerce' );
		}
		if ( 'is' === $data['marble'] ) {
			$labels[] = __( 'Marble', 'sim0-choking-hazard-warnings-for-woocommerce' );
		} elseif ( 'contains' === $data['marble'] ) {
			$labels[] = __( 'Contains marble', 'sim0-choking-hazard-warnings-for-woocommerce' );
		}
		return $labels;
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
			$labels = self::warning_labels( $product );
			if ( ! empty( $labels ) ) {
				echo '<span class="sim0chw-col-shown" title="' . esc_attr( implode( ', ', $labels ) ) . '">' . esc_html__( 'Shown', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span>';
			} else {
				echo '<span class="sim0chw-col-shown">' . esc_html__( 'Shown', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span>';
			}
		} else {
			echo '<span class="sim0chw-col-unset">' . esc_html__( 'Not set', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span>';
		}
	}

	/**
	 * Read the validated choking hazard Products list filter value from the query string.
	 *
	 * @return string One of 'on', 'off', 'small_parts', 'balloon', 'ball', 'marble', or ''.
	 */
	public static function get_list_filter(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only Products list filter.
		if ( ! isset( $_GET['sim0chw_filter'] ) || ! is_scalar( $_GET['sim0chw_filter'] ) ) {
			return '';
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only Products list filter.
		$value   = sanitize_key( wp_unslash( (string) $_GET['sim0chw_filter'] ) );
		$allowed = array( 'on', 'off', 'small_parts', 'balloon', 'ball', 'marble' );
		return in_array( $value, $allowed, true ) ? $value : '';
	}

	/**
	 * Render the choking hazard filter dropdown in Products > All Products.
	 *
	 * @param string $post_type Current list table post type.
	 * @return void
	 */
	public static function render_list_filter( $post_type ): void {
		if ( 'product' !== $post_type || self::is_paused() ) {
			return;
		}
		$current = self::get_list_filter();
		$options = array(
			''            => __( 'Filter by choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'on'          => __( 'Choking hazard: Shown', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'off'         => __( 'Choking hazard: Not set', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'small_parts' => __( 'Choking hazard: Small parts', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'balloon'     => __( 'Choking hazard: Latex balloon', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'ball'        => __( 'Choking hazard: Small ball', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'marble'      => __( 'Choking hazard: Marble', 'sim0-choking-hazard-warnings-for-woocommerce' ),
		);
		echo '<select name="sim0chw_filter" id="sim0chw_filter" aria-label="' . esc_attr__( 'Filter by choking hazard', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '">';
		foreach ( $options as $value => $label ) {
			echo '<option value="' . esc_attr( $value ) . '"' . selected( $current, $value, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Apply the choking hazard filter to the Products list main query.
	 *
	 * @param mixed $query Main WP_Query instance.
	 * @return void
	 */
	public static function apply_list_filter( $query ): void {
		if ( ! $query instanceof WP_Query || ! is_admin() || ! $query->is_main_query() || self::is_paused() ) {
			return;
		}
		if ( 'product' !== $query->get( 'post_type' ) ) {
			return;
		}
		$filter = self::get_list_filter();
		if ( '' === $filter ) {
			return;
		}
		if ( 'off' === $filter ) {
			$query->set( 'sim0chw_filter_off', true );
			return;
		}
		$meta_query = $query->get( 'meta_query' );
		if ( ! is_array( $meta_query ) ) {
			$meta_query = array();
		} elseif ( ! empty( $meta_query ) && isset( $meta_query['relation'] ) && is_string( $meta_query['relation'] ) && 'OR' === strtoupper( $meta_query['relation'] ) ) {
			$meta_query = array(
				'relation' => 'AND',
				$meta_query,
			);
		}
		$prefix = Sim0CHW_Data::META_PREFIX;
		if ( 'on' === $filter ) {
			$meta_query[] = array(
				'relation' => 'OR',
				array(
					'key'     => $prefix . 'small_parts',
					'value'   => 'yes',
					'compare' => '=',
				),
				array(
					'key'     => $prefix . 'balloon',
					'value'   => 'yes',
					'compare' => '=',
				),
				array(
					'key'     => $prefix . 'ball',
					'value'   => array( 'is', 'contains' ),
					'compare' => 'IN',
				),
				array(
					'key'     => $prefix . 'marble',
					'value'   => array( 'is', 'contains' ),
					'compare' => 'IN',
				),
			);
		} elseif ( 'small_parts' === $filter || 'balloon' === $filter ) {
			$meta_query[] = array(
				'key'     => $prefix . $filter,
				'value'   => 'yes',
				'compare' => '=',
			);
		} elseif ( 'ball' === $filter || 'marble' === $filter ) {
			$meta_query[] = array(
				'key'     => $prefix . $filter,
				'value'   => array( 'is', 'contains' ),
				'compare' => 'IN',
			);
		}
		$query->set( 'meta_query', $meta_query );
	}

	/**
	 * Append a NOT EXISTS clause when filtering for products with no active choking hazard warning.
	 *
	 * @param string $where SQL WHERE clause.
	 * @param mixed  $query WP_Query instance.
	 * @return string
	 */
	public static function filter_off_where( $where, $query ): string {
		if ( ! $query instanceof WP_Query || self::is_paused() || true !== $query->get( 'sim0chw_filter_off' ) ) {
			return $where;
		}
		global $wpdb;
		$prefix = Sim0CHW_Data::META_PREFIX;
		$sql    = $wpdb->prepare(
			" AND NOT EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS sim0chw_pm WHERE sim0chw_pm.post_id = {$wpdb->posts}.ID AND ( ( sim0chw_pm.meta_key = %s AND sim0chw_pm.meta_value = %s ) OR ( sim0chw_pm.meta_key = %s AND sim0chw_pm.meta_value = %s ) OR ( sim0chw_pm.meta_key = %s AND sim0chw_pm.meta_value IN ( %s, %s ) ) OR ( sim0chw_pm.meta_key = %s AND sim0chw_pm.meta_value IN ( %s, %s ) ) ) )",
			$prefix . 'small_parts',
			'yes',
			$prefix . 'balloon',
			'yes',
			$prefix . 'ball',
			'is',
			'contains',
			$prefix . 'marble',
			'is',
			'contains'
		);
		if ( is_string( $sql ) ) {
			$where .= $sql;
		}
		return $where;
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
			wp_add_inline_style( 'sim0chw-list', '.wp-list-table .column-sim0chw{width:8.5em;}.sim0chw-col-shown{color:#007017;font-weight:600;}.sim0chw-col-unset{color:#646970;}.inline-edit-row .sim0chw-bulk{clear:both;}.inline-edit-row .sim0chw-bulk label{display:flow-root;clear:both;margin:.3em 0;}.inline-edit-row .sim0chw-bulk span.title{line-height:1.4;padding-top:.25em;}.inline-edit-row .sim0chw-bulk select{width:100%;max-width:22em;}' );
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

	/**
	 * Check whether the product editor integration is paused.
	 *
	 * @return bool
	 */
	public static function is_paused() {
		return false === has_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'add_tab' ) );
	}

	/**
	 * Render a select field for bulk editing.
	 *
	 * @param string                    $name    Field name.
	 * @param array<int|string, string> $options Option values and labels.
	 * @return void
	 */
	private static function bulk_select( $name, $options ) {
		echo '<select name="' . esc_attr( $name ) . '">';
		foreach ( $options as $value => $label ) {
			echo '<option value="' . esc_attr( (string) $value ) . '">' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Render the choking hazard bulk edit fields.
	 *
	 * @return void
	 */
	public static function render_bulk_edit() {
		if ( self::is_paused() ) {
			return;
		}

		$no_change = array(
			'' => __( 'No change', 'sim0-choking-hazard-warnings-for-woocommerce' ),
		);
		$yes_no    = $no_change + array(
			'yes' => __( 'Yes', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'off' => __( 'No', 'sim0-choking-hazard-warnings-for-woocommerce' ),
		);
		$choices   = Sim0CHW_Warning::item_choices();
		$items     = $no_change + array(
			'off'      => __( 'No', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'is'       => $choices['is'],
			'contains' => $choices['contains'],
		);

		echo '<div class="inline-edit-group sim0chw-bulk">';

		echo '<label><span class="title">' . esc_html__( 'Small parts', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span><span class="input-text-wrap">';
		self::bulk_select( 'sim0chw_bulk_small_parts', $yes_no );
		echo '</span></label>';

		echo '<label><span class="title">' . esc_html__( 'Latex balloon', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span><span class="input-text-wrap">';
		self::bulk_select( 'sim0chw_bulk_balloon', $yes_no );
		echo '</span></label>';

		echo '<label><span class="title">' . esc_html__( 'Small ball', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span><span class="input-text-wrap">';
		self::bulk_select( 'sim0chw_bulk_ball', $items );
		echo '</span></label>';

		echo '<label><span class="title">' . esc_html__( 'Marble', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</span><span class="input-text-wrap">';
		self::bulk_select( 'sim0chw_bulk_marble', $items );
		echo '</span></label>';

		echo '</div>';
	}

	/**
	 * Save the requested choking hazard bulk edit changes.
	 *
	 * @param mixed $product Product being saved.
	 * @return void
	 */
	public static function save_bulk_edit( $product ) {
		if ( self::is_paused() || ! $product instanceof WC_Product ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $product->get_id() ) ) {
			return;
		}

		if (
			! isset( $_REQUEST['woocommerce_quick_edit_nonce'] ) ||
			! is_scalar( $_REQUEST['woocommerce_quick_edit_nonce'] ) ||
			! wp_verify_nonce(
				sanitize_text_field( wp_unslash( (string) $_REQUEST['woocommerce_quick_edit_nonce'] ) ),
				'woocommerce_quick_edit_nonce'
			)
		) {
			return;
		}

		$data = array();
		foreach ( array( 'small_parts', 'balloon', 'ball', 'marble' ) as $key ) {
			$name = 'sim0chw_bulk_' . $key;
			if ( ! isset( $_REQUEST[ $name ] ) || ! is_scalar( $_REQUEST[ $name ] ) ) {
				continue;
			}

			$value = trim( wp_unslash( (string) $_REQUEST[ $name ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated against the allowed values below.
			if ( '' === $value ) {
				continue;
			}

			if ( 'off' === $value ) {
				$data[ $key ] = '';
			} elseif ( 'small_parts' === $key || 'balloon' === $key ) {
				if ( 'yes' === $value ) {
					$data[ $key ] = $value;
				}
			} elseif ( in_array( $value, array( 'is', 'contains' ), true ) ) {
				$data[ $key ] = $value;
			}
		}

		if ( empty( $data ) ) {
			return;
		}

		Sim0CHW_Data::set( $product, $data );
		$product->save();
	}
}
