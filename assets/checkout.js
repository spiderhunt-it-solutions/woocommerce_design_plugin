(function ($) {
	'use strict';

	$(document).on('click', '.jabiru-coupon-toggle', function () {
		var $button = $(this);
		var $fields = $button.closest('.jabiru-checkout-coupon').find('.jabiru-coupon-fields');
		var willOpen = $fields.prop('hidden');
		$fields.prop('hidden', !willOpen);
		$button.attr('aria-expanded', willOpen ? 'true' : 'false');
		if (willOpen) $fields.find('input').trigger('focus');
	});

	$(document).on('click', '.jabiru-apply-coupon', function () {
		var $button = $(this);
		var $coupon = $button.closest('.jabiru-checkout-coupon');
		var $input = $coupon.find('#jabiru_coupon_code');
		var code = $.trim($input.val());

		if (!code || typeof wc_checkout_params === 'undefined') {
			$input.trigger('focus');
			return;
		}

		$button.prop('disabled', true);
		$coupon.addClass('is-processing');

		$.ajax({
			type: 'POST',
			url: wc_checkout_params.wc_ajax_url.toString().replace('%%endpoint%%', 'apply_coupon'),
			dataType: 'html',
			data: {
				security: wc_checkout_params.apply_coupon_nonce,
				coupon_code: code,
				billing_email: $('form.checkout input[name="billing_email"]').val()
			}
		}).done(function (response) {
			if (response.indexOf('woocommerce-error') !== -1 || response.indexOf('is-error') !== -1) {
				$coupon.find('.jabiru-coupon-feedback').html(response);
				return;
			}
			$input.val('');
			$(document.body).trigger('applied_coupon_in_checkout', [code]);
			$(document.body).trigger('update_checkout', { update_shipping_method: false });
		}).always(function () {
			$button.prop('disabled', false);
			$coupon.removeClass('is-processing');
		});
	});
})(jQuery);
