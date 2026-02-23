(function ($) {
	'use strict';

	function getWeightRow(index, optionKey) {
		return '<tr>' +
			'<td><input type="number" step="0.01" min="0" name="' + optionKey + '[weight_rules][' + index + '][min]" value="0" /></td>' +
			'<td><input type="number" step="0.01" min="0" name="' + optionKey + '[weight_rules][' + index + '][max]" value="0" /></td>' +
			'<td><input type="number" step="0.01" min="0" name="' + optionKey + '[weight_rules][' + index + '][cost]" value="0" /></td>' +
			'<td><button type="button" class="button cyberbix-remove-row">Remove</button></td>' +
		'</tr>';
	}

	function getLocationRow(index, optionKey) {
		return '<tr>' +
			'<td><input type="text" name="' + optionKey + '[location_rules][' + index + '][city]" value="" /></td>' +
			'<td><input type="number" step="0.01" min="0" name="' + optionKey + '[location_rules][' + index + '][cost]" value="0" /></td>' +
			'<td><button type="button" class="button cyberbix-remove-row">Remove</button></td>' +
		'</tr>';
	}

	$(document).on('click', '.cyberbix-add-row', function () {
		var tableId = $(this).data('table');
		var $tableBody = $('#' + tableId + ' tbody');
		var index = $tableBody.find('tr').length;
		var optionKey = 'cyberbix_shipping_settings';

		if ('cyberbix-weight-rules' === tableId) {
			$tableBody.append(getWeightRow(index, optionKey));
		} else if ('cyberbix-location-rules' === tableId) {
			$tableBody.append(getLocationRow(index, optionKey));
		}
	});

	$(document).on('click', '.cyberbix-remove-row', function () {
		$(this).closest('tr').remove();
	});
}(jQuery));
