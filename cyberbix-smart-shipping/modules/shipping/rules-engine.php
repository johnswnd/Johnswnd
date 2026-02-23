<?php
/**
 * Rules engine for shipping decisions.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shipping rules resolver.
 */
class Cyberbix_Shipping_Rules_Engine {
	/**
	 * Gets full settings with transient cache.
	 *
	 * @return array<string,mixed>
	 */
	private function get_cached_settings() {
		$settings = get_transient( 'cyberbix_shipping_rules_cache' );
		if ( false === $settings ) {
			$settings = cyberbix_shipping_get_settings();
			set_transient( 'cyberbix_shipping_rules_cache', $settings, absint( $settings['cache_expiration'] ) );
		}

		return is_array( $settings ) ? $settings : cyberbix_shipping_get_settings();
	}

	/**
	 * Returns weight-based shipping rules.
	 *
	 * @return array<int,array<string,float>>
	 */
	public function get_weight_rules() {
		$settings = $this->get_cached_settings();
		$rules    = isset( $settings['weight_rules'] ) && is_array( $settings['weight_rules'] ) ? $settings['weight_rules'] : array();

		return array_values( $rules );
	}

	/**
	 * Returns location based shipping rules.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public function get_location_rules() {
		$settings = $this->get_cached_settings();
		$rules    = isset( $settings['location_rules'] ) && is_array( $settings['location_rules'] ) ? $settings['location_rules'] : array();

		return array_values( $rules );
	}

	/**
	 * Gets free shipping threshold.
	 *
	 * @return float
	 */
	public function get_free_shipping() {
		$settings = $this->get_cached_settings();
		return floatval( $settings['free_shipping'] ?? 0 );
	}

	/**
	 * Gets handling fee.
	 *
	 * @return float
	 */
	public function get_handling_fee() {
		$settings = $this->get_cached_settings();
		return floatval( $settings['handling_fee'] ?? 0 );
	}

	/**
	 * Gets COD fee.
	 *
	 * @return float
	 */
	public function get_cod_fee() {
		$settings = $this->get_cached_settings();
		return floatval( $settings['cod_fee'] ?? 0 );
	}

	/**
	 * Matches shipping cost by weight rule.
	 *
	 * @param float $weight Total cart weight.
	 * @return float
	 */
	public function match_weight_rule( $weight ) {
		foreach ( $this->get_weight_rules() as $rule ) {
			$min  = isset( $rule['min'] ) ? floatval( $rule['min'] ) : 0;
			$max  = isset( $rule['max'] ) ? floatval( $rule['max'] ) : 0;
			$cost = isset( $rule['cost'] ) ? floatval( $rule['cost'] ) : 0;

			if ( $weight >= $min && $weight < $max ) {
				return $cost;
			}
		}

		return 0;
	}

	/**
	 * Determines free shipping eligibility.
	 *
	 * @param float $total Cart total.
	 * @return bool
	 */
	public function is_free_shipping( $total ) {
		$threshold = $this->get_free_shipping();
		return $threshold > 0 && $total >= $threshold;
	}

	/**
	 * Finds location override shipping cost for a city.
	 *
	 * @param string $city Destination city.
	 * @return float|null
	 */
	public function match_location_rule( $city ) {
		$city = strtolower( sanitize_text_field( $city ) );
		if ( '' === $city ) {
			return null;
		}

		foreach ( $this->get_location_rules() as $rule ) {
			$rule_city = isset( $rule['city'] ) ? strtolower( sanitize_text_field( $rule['city'] ) ) : '';
			$cost      = isset( $rule['cost'] ) ? floatval( $rule['cost'] ) : 0;

			if ( $rule_city && $rule_city === $city ) {
				return $cost;
			}
		}

		return null;
	}
}
