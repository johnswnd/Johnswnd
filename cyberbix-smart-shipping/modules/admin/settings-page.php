<?php
/**
 * Admin settings page registration.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page handler class.
 */
class Cyberbix_Shipping_Settings_Page {
	/**
	 * Registers submenu in WooCommerce section.
	 *
	 * @return void
	 */
	public static function register_menu() {
		add_submenu_page(
			'woocommerce',
			esc_html__( 'Cyberbix Shipping', 'cyberbix-smart-shipping' ),
			esc_html__( 'Cyberbix Shipping', 'cyberbix-smart-shipping' ),
			'manage_woocommerce',
			'cyberbix-smart-shipping',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Registers setting and settings fields.
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			'cyberbix_shipping_group',
			CYBERBIX_SHIPPING_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
			)
		);

		add_settings_section(
			'cyberbix_shipping_main_section',
			esc_html__( 'Cyberbix Smart Shipping Settings', 'cyberbix-smart-shipping' ),
			'__return_false',
			'cyberbix-smart-shipping'
		);

		$fields = array(
			'enabled'      => esc_html__( 'Enable Plugin', 'cyberbix-smart-shipping' ),
			'free_shipping' => esc_html__( 'Free Shipping Amount', 'cyberbix-smart-shipping' ),
			'handling_fee' => esc_html__( 'Handling Fee', 'cyberbix-smart-shipping' ),
			'cod_fee'      => esc_html__( 'COD Extra Fee', 'cyberbix-smart-shipping' ),
		);

		foreach ( $fields as $id => $label ) {
			add_settings_field(
				$id,
				$label,
				array( __CLASS__, 'render_field' ),
				'cyberbix-smart-shipping',
				'cyberbix_shipping_main_section',
				array( 'id' => $id )
			);
		}
	}

	/**
	 * Sanitizes settings before persistence.
	 *
	 * @param array<string,mixed> $input Raw posted settings.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return cyberbix_shipping_get_settings();
		}

		$clean = cyberbix_shipping_get_settings();
		$clean['enabled']       = isset( $input['enabled'] ) && 'yes' === $input['enabled'] ? 'yes' : 'no';
		$clean['free_shipping'] = isset( $input['free_shipping'] ) ? floatval( $input['free_shipping'] ) : 0;
		$clean['handling_fee']  = isset( $input['handling_fee'] ) ? floatval( $input['handling_fee'] ) : 0;
		$clean['cod_fee']       = isset( $input['cod_fee'] ) ? floatval( $input['cod_fee'] ) : 0;

		$clean['weight_rules'] = Cyberbix_Shipping_Rules_UI::sanitize_weight_rules( $input['weight_rules'] ?? array() );
		$clean['location_rules'] = Cyberbix_Shipping_Rules_UI::sanitize_location_rules( $input['location_rules'] ?? array() );

		cyberbix_shipping_clear_cache();

		return $clean;
	}

	/**
	 * Renders simple settings fields.
	 *
	 * @param array<string,string> $args Field arguments.
	 * @return void
	 */
	public static function render_field( $args ) {
		$settings = cyberbix_shipping_get_settings();
		$field_id = $args['id'];

		if ( 'enabled' === $field_id ) {
			?>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[enabled]" value="yes" <?php checked( $settings['enabled'], 'yes' ); ?> />
				<?php esc_html_e( 'Enable Cyberbix Smart Shipping', 'cyberbix-smart-shipping' ); ?>
			</label>
			<?php
			return;
		}
		?>
		<input
			type="number"
			step="0.01"
			min="0"
			name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[<?php echo esc_attr( $field_id ); ?>]"
			value="<?php echo esc_attr( $settings[ $field_id ] ); ?>"
		/>
		<?php
	}

	/**
	 * Renders settings page markup.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		?>
		<div class="wrap cyberbix-shipping-wrap">
			<h1><?php esc_html_e( 'Cyberbix Smart Shipping', 'cyberbix-smart-shipping' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'cyberbix_shipping_group' );
				do_settings_sections( 'cyberbix-smart-shipping' );
				Cyberbix_Shipping_Rules_UI::render_weight_rules_table();
				Cyberbix_Shipping_Rules_UI::render_location_rules_table();
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
