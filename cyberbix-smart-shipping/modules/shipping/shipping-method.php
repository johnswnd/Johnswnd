<?php
/**
 * WooCommerce shipping method implementation.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Smart Shipping method class.
 */
class Cyberbix_Smart_Shipping_Method extends WC_Shipping_Method {
	/**
	 * Calculator instance.
	 *
	 * @var Cyberbix_Shipping_Calculator
	 */
	private $calculator;

	/**
	 * Constructor.
	 *
	 * @param int $instance_id Shipping method instance ID.
	 */
	public function __construct( $instance_id = 0 ) {
		$this->id                 = 'cyberbix_smart_shipping';
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = esc_html__( 'Cyberbix Smart Shipping', 'cyberbix-smart-shipping' );
		$this->method_description = esc_html__( 'Reusable shipping rules by weight, location, and fees.', 'cyberbix-smart-shipping' );
		$this->enabled            = 'yes';
		$this->title              = esc_html__( 'Cyberbix Smart Shipping', 'cyberbix-smart-shipping' );
		$this->calculator         = new Cyberbix_Shipping_Calculator();

		$this->init();
	}

	/**
	 * Initializes settings.
	 *
	 * @return void
	 */
	public function init() {
		$this->init_form_fields();
		$this->init_settings();
	}

	/**
	 * Sets minimal instance settings fields.
	 *
	 * @return void
	 */
	public function init_form_fields() {
		$this->form_fields = array(
			'title' => array(
				'title'       => esc_html__( 'Method title', 'cyberbix-smart-shipping' ),
				'type'        => 'text',
				'description' => esc_html__( 'Shown to customers at checkout.', 'cyberbix-smart-shipping' ),
				'default'     => esc_html__( 'Cyberbix Smart Shipping', 'cyberbix-smart-shipping' ),
			),
		);
	}

	/**
	 * Calculates shipping costs.
	 *
	 * @param array<string,mixed> $package Shipping package.
	 * @return void
	 */
	public function calculate_shipping( $package = array() ) {
		$settings = cyberbix_shipping_get_settings();
		if ( 'yes' !== $settings['enabled'] ) {
			return;
		}

		$cost = $this->calculator->calculate_final_shipping( $package );
		if ( $cost < 0 ) {
			return;
		}

		$this->add_rate(
			array(
				'id'    => $this->id,
				'label' => $this->title,
				'cost'  => $cost,
			)
		);
	}
}
