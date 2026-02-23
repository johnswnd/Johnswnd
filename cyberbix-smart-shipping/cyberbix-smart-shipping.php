<?php
/**
 * Plugin Name: Cyberbix Smart Shipping
 * Plugin URI: https://cyberbix.com
 * Description: Enterprise WooCommerce shipping plugin with modular weight/location rules, handling fees, and COD fees.
 * Version: 1.0.0
 * Author: Cyberbix
 * Author URI: https://cyberbix.com
 * Text Domain: cyberbix-smart-shipping
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * WC requires at least: 7.0
 * WC tested up to: 8.9
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CYBERBIX_SHIPPING_VERSION', '1.0.0' );
define( 'CYBERBIX_SHIPPING_FILE', __FILE__ );
define( 'CYBERBIX_SHIPPING_PATH', plugin_dir_path( __FILE__ ) );
define( 'CYBERBIX_SHIPPING_URL', plugin_dir_url( __FILE__ ) );
define( 'CYBERBIX_SHIPPING_OPTION_KEY', 'cyberbix_shipping_settings' );

require_once CYBERBIX_SHIPPING_PATH . 'app/helper.php';

/**
 * Initializes the plugin if WooCommerce is active.
 *
 * @return void
 */
function cyberbix_shipping_init_plugin() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'cyberbix_shipping_woocommerce_notice' );
		return;
	}

	require_once CYBERBIX_SHIPPING_PATH . 'app/bootstrap.php';
	Cyberbix_Shipping_Bootstrap::init();
}
add_action( 'plugins_loaded', 'cyberbix_shipping_init_plugin' );

/**
 * Displays admin notice when WooCommerce is not active.
 *
 * @return void
 */
function cyberbix_shipping_woocommerce_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Cyberbix Smart Shipping requires WooCommerce to be installed and active.', 'cyberbix-smart-shipping' );
	echo '</p></div>';
}
