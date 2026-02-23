<?php
/**
 * Bootstraps Cyberbix Smart Shipping modules.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once CYBERBIX_SHIPPING_PATH . 'modules/shipping/rules-engine.php';
require_once CYBERBIX_SHIPPING_PATH . 'modules/shipping/shipping-calculator.php';
require_once CYBERBIX_SHIPPING_PATH . 'modules/shipping/shipping-method.php';
require_once CYBERBIX_SHIPPING_PATH . 'modules/admin/settings-page.php';
require_once CYBERBIX_SHIPPING_PATH . 'modules/admin/rules-ui.php';

/**
 * Main bootstrap class.
 */
class Cyberbix_Shipping_Bootstrap {
	/**
	 * Initializes all plugin integrations.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'woocommerce_shipping_init', array( __CLASS__, 'load_shipping_method' ) );
		add_filter( 'woocommerce_shipping_methods', array( __CLASS__, 'register_shipping_method' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_menu' ) );
		add_action( 'admin_init', array( 'Cyberbix_Shipping_Settings_Page', 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_action( 'woocommerce_cart_calculate_fees', array( __CLASS__, 'maybe_add_cod_fee' ) );
	}

	/**
	 * Shipping class is loaded via require.
	 *
	 * @return void
	 */
	public static function load_shipping_method() {
		// Already loaded through bootstrap for modular clarity.
	}

	/**
	 * Registers the custom WooCommerce shipping method.
	 *
	 * @param array<string,string> $methods Existing methods.
	 * @return array<string,string>
	 */
	public static function register_shipping_method( $methods ) {
		$methods['cyberbix_smart_shipping'] = 'Cyberbix_Smart_Shipping_Method';
		return $methods;
	}

	/**
	 * Registers plugin settings page under WooCommerce menu.
	 *
	 * @return void
	 */
	public static function register_admin_menu() {
		Cyberbix_Shipping_Settings_Page::register_menu();
	}

	/**
	 * Enqueues admin CSS and JS on plugin settings page.
	 *
	 * @param string $hook Page hook suffix.
	 * @return void
	 */
	public static function enqueue_admin_assets( $hook ) {
		if ( 'woocommerce_page_cyberbix-smart-shipping' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'cyberbix-shipping-admin',
			CYBERBIX_SHIPPING_URL . 'assets/admin.css',
			array(),
			CYBERBIX_SHIPPING_VERSION
		);

		wp_enqueue_script(
			'cyberbix-shipping-admin',
			CYBERBIX_SHIPPING_URL . 'assets/admin.js',
			array( 'jquery' ),
			CYBERBIX_SHIPPING_VERSION,
			true
		);
	}

	/**
	 * Adds COD fee at cart totals if COD is selected.
	 *
	 * @param WC_Cart $cart WooCommerce cart object.
	 * @return void
	 */
	public static function maybe_add_cod_fee( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}

		if ( ! $cart instanceof WC_Cart ) {
			return;
		}

		$settings = cyberbix_shipping_get_settings();
		if ( 'yes' !== $settings['enabled'] ) {
			return;
		}

		$chosen_payment_method = WC()->session ? WC()->session->get( 'chosen_payment_method' ) : '';
		if ( 'cod' !== $chosen_payment_method ) {
			return;
		}

		$cod_fee = isset( $settings['cod_fee'] ) ? floatval( $settings['cod_fee'] ) : 0;
		if ( $cod_fee <= 0 ) {
			return;
		}

		$cart->add_fee( esc_html__( 'Cash on Delivery Fee', 'cyberbix-smart-shipping' ), $cod_fee );
	}
}
