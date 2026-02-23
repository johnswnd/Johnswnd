<?php
/**
 * Shipping calculator orchestration.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Computes final shipping cost.
 */
class Cyberbix_Shipping_Calculator {
	/**
	 * Rules engine instance.
	 *
	 * @var Cyberbix_Shipping_Rules_Engine
	 */
	private $rules_engine;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->rules_engine = new Cyberbix_Shipping_Rules_Engine();
	}

	/**
	 * Calculates total cart weight from package.
	 *
	 * @param array<string,mixed> $package Package data.
	 * @return float
	 */
	public function get_cart_weight( $package ) {
		$total_weight = 0;
		$contents     = isset( $package['contents'] ) && is_array( $package['contents'] ) ? $package['contents'] : array();

		foreach ( $contents as $item ) {
			if ( empty( $item['data'] ) || ! is_object( $item['data'] ) ) {
				continue;
			}

			$qty           = isset( $item['quantity'] ) ? absint( $item['quantity'] ) : 0;
			$product_weight = floatval( $item['data']->get_weight() );
			$total_weight  += $product_weight * $qty;
		}

		return $total_weight;
	}

	/**
	 * Returns cart subtotal for free shipping checks.
	 *
	 * @return float
	 */
	public function get_cart_total() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return 0;
		}

		return floatval( WC()->cart->get_subtotal() );
	}

	/**
	 * Applies configured handling fee.
	 *
	 * @param float $cost Base shipping cost.
	 * @return float
	 */
	public function apply_handling_fee( $cost ) {
		return $cost + max( 0, $this->rules_engine->get_handling_fee() );
	}

	/**
	 * Applies COD fee to shipping only when selected.
	 *
	 * @param float $cost Current shipping cost.
	 * @return float
	 */
	public function apply_cod_fee( $cost ) {
		$chosen_payment_method = WC()->session ? WC()->session->get( 'chosen_payment_method' ) : '';
		if ( 'cod' !== $chosen_payment_method ) {
			return $cost;
		}

		return $cost + max( 0, $this->rules_engine->get_cod_fee() );
	}

	/**
	 * Calculates final shipping cost.
	 *
	 * @param array<string,mixed> $package Shipping package.
	 * @return float
	 */
	public function calculate_final_shipping( $package ) {
		$cart_total = $this->get_cart_total();
		if ( $this->rules_engine->is_free_shipping( $cart_total ) ) {
			return 0;
		}

		$weight = $this->get_cart_weight( $package );
		$cost   = $this->rules_engine->match_weight_rule( $weight );

		$city = '';
		if ( isset( $package['destination']['city'] ) ) {
			$city = sanitize_text_field( $package['destination']['city'] );
		} elseif ( function_exists( 'WC' ) && WC()->customer ) {
			$city = sanitize_text_field( WC()->customer->get_billing_city() );
		}

		$location_override = $this->rules_engine->match_location_rule( $city );
		if ( null !== $location_override ) {
			$cost = $location_override;
		}

		$cost = $this->apply_handling_fee( $cost );
		$cost = $this->apply_cod_fee( $cost );

		return max( 0, $cost );
	}
}
