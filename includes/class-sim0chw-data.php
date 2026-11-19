<?php
/**
 * Product data and store settings.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads, cleans and saves the choking hazard fields.
 */
final class Sim0CHW_Data {

	/**
	 * Meta key prefix.
	 */
	const META_PREFIX = '_sim0chw_';

	/**
	 * Field keys with their allowed values.
	 *
	 * @return array<string, array<int, string>>
	 */
	public static function fields() {
		return array(
			'small_parts' => array( '', 'yes' ),
			'balloon'     => array( '', 'yes' ),
			'ball'        => array( '', 'is', 'contains' ),
			'marble'      => array( '', 'is', 'contains' ),
		);
	}

	/**
	 * Clean raw values. Unknown keys are dropped and values outside the allowed list become empty.
	 *
	 * @param array<string, mixed> $raw Raw values.
	 * @return array<string, string>
	 */
	public static function sanitize( $raw ) {
		$clean = array();
		foreach ( self::fields() as $key => $allowed ) {
			$value         = isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ? sanitize_key( (string) $raw[ $key ] ) : '';
			$clean[ $key ] = in_array( $value, $allowed, true ) ? $value : '';
		}
		return $clean;
	}

	/**
	 * A product's saved values.
	 *
	 * @param WC_Product $product Product.
	 * @return array<string, string>
	 */
	public static function get_own( $product ) {
		$raw = array();
		foreach ( array_keys( self::fields() ) as $key ) {
			$raw[ $key ] = $product->get_meta( self::META_PREFIX . $key, true );
		}
		return self::sanitize( $raw );
	}

	/**
	 * Store values on a product object (call save() afterwards). Only the keys given are changed; empty values
	 * delete the meta.
	 *
	 * @param WC_Product           $product Product.
	 * @param array<string, mixed> $raw     Raw values.
	 * @return void
	 */
	public static function set( $product, $raw ) {
		foreach ( array_intersect_key( self::sanitize( $raw ), $raw ) as $key => $value ) {
			if ( '' === $value ) {
				$product->delete_meta_data( self::META_PREFIX . $key );
			} else {
				$product->update_meta_data( self::META_PREFIX . $key, $value );
			}
		}
	}

	/**
	 * The built warning for a product. A variation uses the warning set on its parent product.
	 *
	 * @param WC_Product $product Product.
	 * @return array{signal: string, hazard: string, lines: array<int, string>}|null
	 */
	public static function get_warning( $product ) {
		if ( $product->is_type( 'variation' ) ) {
			$parent = wc_get_product( $product->get_parent_id() );
			if ( ! $parent instanceof WC_Product ) {
				return null;
			}
			$product = $parent;
		}
		return Sim0CHW_Warning::build( self::get_own( $product ), self::option( 'signal' ) );
	}

	/**
	 * Store setting with its default.
	 *
	 * @param string $key Setting key without the sim0chw_ prefix.
	 * @return string
	 */
	public static function option( $key ) {
		$defaults = array(
			'signal'      => 'WARNING:',
			'location'    => 'after_cart',
			'remove_data' => 'no',
		);
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
		return (string) get_option( 'sim0chw_' . $key, $default );
	}
}
