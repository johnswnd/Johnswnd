<?php
/**
 * Plugin uninstall script.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'cyberbix_shipping_settings' );
delete_transient( 'cyberbix_shipping_rules_cache' );
