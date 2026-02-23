<?php
/**
 * UI renderer for repeater rules tables.
 *
 * @package CyberbixSmartShipping
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rules UI helper class.
 */
class Cyberbix_Shipping_Rules_UI {
	/**
	 * Renders weight rules table.
	 *
	 * @return void
	 */
	public static function render_weight_rules_table() {
		$settings = cyberbix_shipping_get_settings();
		$rules    = isset( $settings['weight_rules'] ) && is_array( $settings['weight_rules'] ) ? $settings['weight_rules'] : array();
		?>
		<h2><?php esc_html_e( 'Weight Rules', 'cyberbix-smart-shipping' ); ?></h2>
		<table class="widefat cyberbix-rules-table" id="cyberbix-weight-rules">
			<thead>
			<tr>
				<th><?php esc_html_e( 'Min Weight', 'cyberbix-smart-shipping' ); ?></th>
				<th><?php esc_html_e( 'Max Weight', 'cyberbix-smart-shipping' ); ?></th>
				<th><?php esc_html_e( 'Cost', 'cyberbix-smart-shipping' ); ?></th>
				<th><?php esc_html_e( 'Action', 'cyberbix-smart-shipping' ); ?></th>
			</tr>
			</thead>
			<tbody>
			<?php foreach ( $rules as $index => $rule ) : ?>
				<tr>
					<td><input type="number" step="0.01" min="0" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[weight_rules][<?php echo esc_attr( $index ); ?>][min]" value="<?php echo esc_attr( $rule['min'] ); ?>" /></td>
					<td><input type="number" step="0.01" min="0" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[weight_rules][<?php echo esc_attr( $index ); ?>][max]" value="<?php echo esc_attr( $rule['max'] ); ?>" /></td>
					<td><input type="number" step="0.01" min="0" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[weight_rules][<?php echo esc_attr( $index ); ?>][cost]" value="<?php echo esc_attr( $rule['cost'] ); ?>" /></td>
					<td><button type="button" class="button cyberbix-remove-row"><?php esc_html_e( 'Remove', 'cyberbix-smart-shipping' ); ?></button></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p><button type="button" class="button button-secondary cyberbix-add-row" data-table="cyberbix-weight-rules"><?php esc_html_e( 'Add Weight Rule', 'cyberbix-smart-shipping' ); ?></button></p>
		<?php
	}

	/**
	 * Renders location rules table.
	 *
	 * @return void
	 */
	public static function render_location_rules_table() {
		$settings = cyberbix_shipping_get_settings();
		$rules    = isset( $settings['location_rules'] ) && is_array( $settings['location_rules'] ) ? $settings['location_rules'] : array();
		?>
		<h2><?php esc_html_e( 'Location Rules', 'cyberbix-smart-shipping' ); ?></h2>
		<table class="widefat cyberbix-rules-table" id="cyberbix-location-rules">
			<thead>
			<tr>
				<th><?php esc_html_e( 'City', 'cyberbix-smart-shipping' ); ?></th>
				<th><?php esc_html_e( 'Cost Override', 'cyberbix-smart-shipping' ); ?></th>
				<th><?php esc_html_e( 'Action', 'cyberbix-smart-shipping' ); ?></th>
			</tr>
			</thead>
			<tbody>
			<?php foreach ( $rules as $index => $rule ) : ?>
				<tr>
					<td><input type="text" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[location_rules][<?php echo esc_attr( $index ); ?>][city]" value="<?php echo esc_attr( $rule['city'] ); ?>" /></td>
					<td><input type="number" step="0.01" min="0" name="<?php echo esc_attr( CYBERBIX_SHIPPING_OPTION_KEY ); ?>[location_rules][<?php echo esc_attr( $index ); ?>][cost]" value="<?php echo esc_attr( $rule['cost'] ); ?>" /></td>
					<td><button type="button" class="button cyberbix-remove-row"><?php esc_html_e( 'Remove', 'cyberbix-smart-shipping' ); ?></button></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p><button type="button" class="button button-secondary cyberbix-add-row" data-table="cyberbix-location-rules"><?php esc_html_e( 'Add Location Rule', 'cyberbix-smart-shipping' ); ?></button></p>
		<?php
	}

	/**
	 * Sanitizes weight rules input.
	 *
	 * @param mixed $rules Input rules.
	 * @return array<int,array<string,float>>
	 */
	public static function sanitize_weight_rules( $rules ) {
		if ( ! is_array( $rules ) ) {
			return array();
		}

		$clean = array();
		foreach ( $rules as $rule ) {
			$min  = floatval( $rule['min'] ?? 0 );
			$max  = floatval( $rule['max'] ?? 0 );
			$cost = floatval( $rule['cost'] ?? 0 );
			if ( $max <= $min ) {
				continue;
			}

			$clean[] = array(
				'min'  => $min,
				'max'  => $max,
				'cost' => $cost,
			);
		}

		return $clean;
	}

	/**
	 * Sanitizes location rules input.
	 *
	 * @param mixed $rules Input rules.
	 * @return array<int,array<string,mixed>>
	 */
	public static function sanitize_location_rules( $rules ) {
		if ( ! is_array( $rules ) ) {
			return array();
		}

		$clean = array();
		foreach ( $rules as $rule ) {
			$city = sanitize_text_field( $rule['city'] ?? '' );
			$cost = floatval( $rule['cost'] ?? 0 );
			if ( '' === $city ) {
				continue;
			}

			$clean[] = array(
				'city' => $city,
				'cost' => $cost,
			);
		}

		return $clean;
	}
}
