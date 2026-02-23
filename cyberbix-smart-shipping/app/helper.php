<?php
/**
 * Shared helper functions for Cyberbix Smart Shipping.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns plugin settings merged with defaults.
 *
 * @return array<string,mixed>
 */
function cyberbix_shipping_get_settings() {
	$defaults = array(
		'enabled'          => 'yes',
		'weight_rules'     => array(
			array(
				'min'  => 0,
				'max'  => 1,
				'cost' => 100,
			),
			array(
				'min'  => 1,
				'max'  => 5,
				'cost' => 300,
			),
		),
		'location_rules'   => array(),
		'free_shipping'    => 500,
		'handling_fee'     => 10,
		'cod_fee'          => 15,
		'cache_expiration' => 10 * MINUTE_IN_SECONDS,
	);

	$settings = get_option( CYBERBIX_SHIPPING_OPTION_KEY, array() );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	return wp_parse_args( $settings, $defaults );
}

/**
 * Clears plugin transients.
 *
 * @return void
 */
function cyberbix_shipping_clear_cache() {
	delete_transient( 'cyberbix_shipping_rules_cache' );
}
