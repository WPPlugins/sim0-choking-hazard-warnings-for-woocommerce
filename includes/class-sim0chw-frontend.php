<?php
/**
 * Product page display.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shows the warning on single product pages in classic and block themes.
 */
final class Sim0CHW_Frontend {

	/**
	 * Product ids already shown on this request, so a warning is not printed twice.
	 *
	 * @var array<int, bool>
	 */
	private static $shown = array();

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		if ( 'after_price' === Sim0CHW_Data::option( 'location' ) ) {
			add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_summary' ), 15 );
			add_filter( 'render_block_woocommerce/product-price', array( __CLASS__, 'render_block' ), 10, 3 );
		} else {
			add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_summary' ), 35 );
			add_filter( 'render_block_woocommerce/add-to-cart-form', array( __CLASS__, 'render_block' ), 10, 3 );
		}
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	/**
	 * Register the stylesheet; it is enqueued only when a warning is printed.
	 *
	 * @return void
	 */
	public static function register_assets() {
		wp_register_style( 'sim0chw-frontend', SIM0CHW_URL . 'assets/css/frontend.css', array(), SIM0CHW_VERSION );
	}

	/**
	 * Classic single product summary.
	 *
	 * @return void
	 */
	public static function render_summary() {
		global $product;
		// In block templates WooCommerce runs these hooks while rendering another block, which would put the
		// warning in the wrong place. The price or add to cart block filter places it there instead.
		if ( doing_filter( 'render_block' ) && wp_is_block_theme() ) {
			return;
		}
		if ( $product instanceof WC_Product ) {
			self::render_product( $product );
		}
	}

	/**
	 * Append the warning to the price or add to cart block of the product being viewed.
	 *
	 * @param string               $content  Block HTML.
	 * @param array<string, mixed> $block    Parsed block.
	 * @param WP_Block|null        $instance Block instance.
	 * @return string
	 */
	public static function render_block( $content, $block, $instance = null ) {
		if ( ! is_product() ) {
			return $content;
		}
		$queried    = absint( get_queried_object_id() );
		$product_id = $queried;
		if ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) {
			$product_id = absint( $instance->context['postId'] );
		}
		if ( $queried !== $product_id ) {
			return $content;
		}
		$product = wc_get_product( $product_id );
		if ( ! $product instanceof WC_Product ) {
			return $content;
		}
		ob_start();
		self::render_product( $product );
		return $content . (string) ob_get_clean();
	}

	/**
	 * Print a product's warning once per request.
	 *
	 * @param WC_Product $product Product.
	 * @return void
	 */
	private static function render_product( $product ) {
		$id = $product->get_id();
		if ( isset( self::$shown[ $id ] ) ) {
			return;
		}
		$warning = Sim0CHW_Data::get_warning( $product );
		if ( null === $warning ) {
			return;
		}
		self::$shown[ $id ] = true;
		self::render_warning( $warning );
	}

	/**
	 * Print a warning: the statements blocked together under one signal word and hazard statement, as
	 * 16 CFR 1500.19(d)(1) and (e) allow.
	 *
	 * @param array{signal: string, hazard: string, lines: array<int, string>} $warning Built warning.
	 * @return void
	 */
	public static function render_warning( $warning ) {
		wp_enqueue_style( 'sim0chw-frontend' );
		echo '<div class="sim0chw-warning" role="note" lang="en">';
		echo '<p class="sim0chw-head">' . wp_kses( self::symbol(), self::svg_tags() ) . '<strong class="sim0chw-signal">' . esc_html( $warning['signal'] ) . '</strong> <strong class="sim0chw-hazard">' . esc_html( $warning['hazard'] ) . '</strong></p>';
		foreach ( $warning['lines'] as $number => $line ) {
			echo '<p class="sim0chw-line" data-statement="' . esc_attr( (string) $number ) . '">' . esc_html( $line ) . '</p>';
		}
		echo '</div>';
	}

	/**
	 * Safety alert symbol: an equilateral triangle with an exclamation point at least half its height
	 * (16 CFR 1500.19(d)(11)).
	 *
	 * @return string
	 */
	public static function symbol() {
		return '<svg class="sim0chw-symbol" viewBox="0 0 24 21" width="1.15em" height="1em" aria-hidden="true" focusable="false">'
			. '<path d="M12 1 23.2 20.4H.8z" fill="#ffffff" stroke="#000000" stroke-width="1.6" stroke-linejoin="round"></path>'
			. '<rect x="10.9" y="7" width="2.2" height="7.6" fill="#000000"></rect>'
			. '<rect x="10.9" y="16" width="2.2" height="2.2" fill="#000000"></rect>'
			. '</svg>';
	}

	/**
	 * Allowed SVG markup for wp_kses.
	 *
	 * @return array<string, array<string, bool>>
	 */
	private static function svg_tags() {
		return array(
			'svg'  => array(
				'class'       => true,
				'viewbox'     => true,
				'width'       => true,
				'height'      => true,
				'aria-hidden' => true,
				'focusable'   => true,
			),
			'path' => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linejoin' => true,
			),
			'rect' => array(
				'x'      => true,
				'y'      => true,
				'width'  => true,
				'height' => true,
				'fill'   => true,
			),
		);
	}
}
