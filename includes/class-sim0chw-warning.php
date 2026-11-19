<?php
/**
 * Warning text.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the choking hazard cautionary statements for a product.
 *
 * Wording: 15 U.S.C. 1278(a) and (b) and 16 CFR 1500.19(b). Internet advertising that offers a direct means of
 * purchase must carry them under 15 U.S.C. 1278(c) and 16 CFR 1500.20. The statements are shown on separate lines
 * under one signal word and hazard statement, which 16 CFR 1500.19(d)(1) and (e) allow.
 */
final class Sim0CHW_Warning {

	/**
	 * Allowed signal words (16 CFR 1500.19(d)(2)).
	 *
	 * @return array<string, string>
	 */
	public static function signal_words() {
		return array(
			'WARNING:'        => 'WARNING:',
			'SAFETY WARNING:' => 'SAFETY WARNING:',
		);
	}

	/**
	 * Choices for the small ball and marble fields.
	 *
	 * @return array<string, string>
	 */
	public static function item_choices() {
		return array(
			''         => __( 'No', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'is'       => __( 'The product is one (intended for ages 3 and up)', 'sim0-choking-hazard-warnings-for-woocommerce' ),
			'contains' => __( 'A toy or game for ages 3 to under 8 that contains one', 'sim0-choking-hazard-warnings-for-woocommerce' ),
		);
	}

	/**
	 * The six cautionary statements, numbered as in 16 CFR 1500.20(e)(3), without the signal word and hazard.
	 *
	 * Kept in English, as written in the regulation, so the text is not changed by a translation.
	 *
	 * @return array<int, string>
	 */
	public static function statements() {
		return array(
			1 => 'Small parts. Not for children under 3 yrs.',
			2 => 'Children under 8 yrs. can choke or suffocate on uninflated or broken balloons. Adult supervision required. Keep uninflated balloons from children. Discard broken balloons at once.',
			3 => 'This toy is a small ball. Not for children under 3 yrs.',
			4 => 'Toy contains a small ball. Not for children under 3 yrs.',
			5 => 'This toy is a marble. Not for children under 3 yrs.',
			6 => 'Toy contains a marble. Not for children under 3 yrs.',
		);
	}

	/**
	 * Statement numbers that apply to product data, in regulation order.
	 *
	 * @param array<string, string> $data Product data from Sim0CHW_Data.
	 * @return array<int, int>
	 */
	public static function numbers( $data ) {
		$numbers = array();
		if ( 'yes' === ( $data['small_parts'] ?? '' ) ) {
			$numbers[] = 1;
		}
		if ( 'yes' === ( $data['balloon'] ?? '' ) ) {
			$numbers[] = 2;
		}
		$ball = $data['ball'] ?? '';
		if ( 'is' === $ball ) {
			$numbers[] = 3;
		} elseif ( 'contains' === $ball ) {
			$numbers[] = 4;
		}
		$marble = $data['marble'] ?? '';
		if ( 'is' === $marble ) {
			$numbers[] = 5;
		} elseif ( 'contains' === $marble ) {
			$numbers[] = 6;
		}
		return $numbers;
	}

	/**
	 * Build the warning, or null when no statement applies.
	 *
	 * @param array<string, string> $data   Product data from Sim0CHW_Data.
	 * @param string                $signal Signal word.
	 * @return array{signal: string, hazard: string, lines: array<int, string>}|null
	 */
	public static function build( $data, $signal = 'WARNING:' ) {
		$all   = self::statements();
		$lines = array();
		foreach ( self::numbers( $data ) as $number ) {
			$lines[ $number ] = $all[ $number ];
		}
		if ( ! $lines ) {
			return null;
		}
		if ( ! isset( self::signal_words()[ $signal ] ) ) {
			$signal = 'WARNING:';
		}
		$warning = array(
			'signal' => $signal,
			'hazard' => 'CHOKING HAZARD',
			'lines'  => $lines,
		);

		/**
		 * Filter the built warning before display.
		 *
		 * @since 1.0.0
		 *
		 * @param array<string, mixed>  $warning Warning parts: signal, hazard and lines.
		 * @param array<string, string> $data    Product data.
		 */
		$filtered = apply_filters( 'sim0chw_warning', $warning, $data );
		if ( ! is_array( $filtered ) || ! isset( $filtered['signal'], $filtered['hazard'], $filtered['lines'] ) || ! is_array( $filtered['lines'] ) ) {
			return $warning;
		}
		return array(
			'signal' => (string) $filtered['signal'],
			'hazard' => (string) $filtered['hazard'],
			'lines'  => array_map( 'strval', $filtered['lines'] ),
		);
	}
}
