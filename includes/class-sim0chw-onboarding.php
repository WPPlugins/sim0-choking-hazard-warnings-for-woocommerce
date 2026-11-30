<?php
/**
 * First-run setup notice.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tells a new store owner what to do next, until a first label is set up. The notice shows only on the Plugins
 * screen, only to users who can manage WooCommerce, and can be dismissed for good per user.
 */
final class Sim0CHW_Onboarding {

	/**
	 * User meta key that stores a dismissal.
	 */
	const DISMISS_META = 'sim0chw_dismissed_setup';

	/**
	 * Admin-post action for the dismiss link.
	 */
	const DISMISS_ACTION = 'sim0chw_dismiss_setup';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_notices', array( __CLASS__, 'render_notice' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_post_' . self::DISMISS_ACTION, array( __CLASS__, 'handle_dismiss' ) );
		add_action( 'wp_ajax_' . self::DISMISS_ACTION, array( __CLASS__, 'ajax_dismiss' ) );
	}

	/**
	 * Meta query that matches a product with the plugin's data saved.
	 *
	 * @return array<int|string, mixed>
	 */
	private static function meta_query() {
		return array(
			'relation' => 'OR',
			array(
				'key'     => '_sim0chw_small_parts',
				'value'   => '',
				'compare' => '!=',
			),
			array(
				'key'     => '_sim0chw_balloon',
				'value'   => '',
				'compare' => '!=',
			),
			array(
				'key'     => '_sim0chw_ball',
				'value'   => '',
				'compare' => '!=',
			),
			array(
				'key'     => '_sim0chw_marble',
				'value'   => '',
				'compare' => '!=',
			),
		);
	}

	/**
	 * ID of a product that has the plugin's data saved, or 0. Cheap: one indexed meta key lookup, one row.
	 *
	 * @param string|string[] $status Post status or statuses to look in.
	 * @return int
	 */
	private static function first_product_id( $status = 'any' ) {
		$ids = get_posts(
			array(
				'post_type'              => 'product',
				'post_status'            => $status,
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
				'meta_query'             => self::meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One row, indexed meta key, admin screens only.
			)
		);
		return $ids ? absint( $ids[0] ) : 0;
	}

	/**
	 * Whether a first label has been set up.
	 *
	 * @return bool
	 */
	public static function is_configured() {
		return 0 !== self::first_product_id();
	}

	/**
	 * Whether the current screen is one where the notice belongs: the Plugins screen only.
	 *
	 * @return bool
	 */
	private static function is_notice_screen() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && 'plugins' === $screen->id;
	}

	/**
	 * Whether the notice should be printed for the current user on the current screen.
	 *
	 * @return bool
	 */
	private static function should_show() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return false;
		}
		if ( get_user_meta( get_current_user_id(), self::DISMISS_META, true ) ) {
			return false;
		}
		return self::is_notice_screen() && ! self::is_configured();
	}

	/**
	 * Link to edit the newest product the label can be set on, or to add one.
	 *
	 * @return array{0: string, 1: string} URL and link text.
	 */
	public static function product_link() {
		$ids = wc_get_products(
			array(
				'limit'   => 1,
				'type'    => array( 'simple', 'variable' ),
				'status'  => array( 'publish', 'draft', 'private' ),
				'orderby' => 'date',
				'order'   => 'DESC',
				'return'  => 'ids',
			)
		);
		if ( $ids ) {
			return array(
				admin_url( 'post.php?post=' . absint( $ids[0] ) . '&action=edit' ),
				__( 'Edit your newest product', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			);
		}
		return array(
			admin_url( 'post-new.php?post_type=product' ),
			__( 'Add a product', 'sim0-choking-hazard-warnings-for-woocommerce' ),
		);
	}

	/**
	 * Short status line for the top of the settings page, with a link to see the result.
	 *
	 * @return string Escaped HTML.
	 */
	public static function status_html() {
		if ( ! self::is_configured() ) {
			list( $product_url, $product_text ) = self::product_link();
			return '<strong>' . esc_html__( 'Not showing yet.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</strong> '
				. esc_html__( 'Open a product, choose the Choking hazard tab in the Product data box, tick the hazards that apply and update the product.', 'sim0-choking-hazard-warnings-for-woocommerce' )
				. ' <a href="' . esc_url( $product_url ) . '">' . esc_html( $product_text ) . '</a>';
		}

		$html = '<strong>' . esc_html__( 'Showing on your product pages.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</strong> ';
		$id   = self::first_product_id( 'publish' );
		if ( $id ) {
			$html .= '<a href="' . esc_url( get_permalink( $id ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'View a product with a warning', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a>';
		}
		return $html;
	}

	/**
	 * Print the notice.
	 *
	 * @return void
	 */
	public static function render_notice() {
		if ( ! self::should_show() ) {
			return;
		}

		list( $product_url, $product_text ) = self::product_link();

		$dismiss_url = wp_nonce_url(
			admin_url( 'admin-post.php?action=' . self::DISMISS_ACTION ),
			self::DISMISS_ACTION
		);

		echo '<div class="notice notice-info is-dismissible sim0chw-setup-notice" data-nonce="' . esc_attr( wp_create_nonce( self::DISMISS_ACTION ) ) . '"><p><strong>' . esc_html__( 'Sim0 Choking Hazard Warnings is active, but your shoppers do not see a warning yet.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</strong></p>';
		echo '<p>' . esc_html__( 'Warnings are chosen one product at a time. Open a product, choose the Choking hazard tab in the Product data box, tick the hazards that apply and update the product.', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</p>';
		echo '<p><a class="button button-primary" href="' . esc_url( $product_url ) . '">' . esc_html( $product_text ) . '</a> ';
		echo '<a class="button" href="' . esc_url( Sim0CHW_Settings::url() ) . '">' . esc_html__( 'Choking hazard settings', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a> ';
		echo '<a href="' . esc_url( $dismiss_url ) . '">' . esc_html__( 'Dismiss this notice', 'sim0-choking-hazard-warnings-for-woocommerce' ) . '</a></p></div>';
	}

	/**
	 * Small script that saves the dismissal when the notice's close button is used. Loaded only with the notice.
	 *
	 * @return void
	 */
	public static function enqueue() {
		if ( ! self::should_show() ) {
			return;
		}
		$js = '(function(){document.addEventListener("click",function(e){var b=e.target.closest(".sim0chw-setup-notice .notice-dismiss");if(!b){return;}var n=b.closest(".sim0chw-setup-notice");var d=new FormData();d.append("action",' . wp_json_encode( self::DISMISS_ACTION ) . ');d.append("_ajax_nonce",n.getAttribute("data-nonce"));fetch(' . wp_json_encode( admin_url( 'admin-ajax.php' ) ) . ',{method:"POST",credentials:"same-origin",body:d});});})();';
		wp_register_script( 'sim0chw-dismiss', false, array(), SIM0CHW_VERSION, true );
		wp_enqueue_script( 'sim0chw-dismiss' );
		wp_add_inline_script( 'sim0chw-dismiss', $js );
	}

	/**
	 * Remember that the current user dismissed the notice.
	 *
	 * @return void
	 */
	private static function save_dismissal() {
		update_user_meta( get_current_user_id(), self::DISMISS_META, 1 );
	}

	/**
	 * Dismiss from the notice's close button (admin-ajax).
	 *
	 * @return void
	 */
	public static function ajax_dismiss() {
		check_ajax_referer( self::DISMISS_ACTION );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( null, 403 );
		}
		self::save_dismissal();
		wp_send_json_success();
	}

	/**
	 * Dismiss from the "Dismiss this notice" link (works without JavaScript), then go back.
	 *
	 * @return void
	 */
	public static function handle_dismiss() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'sim0-choking-hazard-warnings-for-woocommerce' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::DISMISS_ACTION );

		self::save_dismissal();

		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'plugins.php' ) );
		exit;
	}
}
