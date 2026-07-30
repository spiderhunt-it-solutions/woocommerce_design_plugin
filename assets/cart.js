(function ($) {
	'use strict';

	function enhanceQuantities(context) {
		$(context).find('.jabiru-quantity .quantity').each(function () {
			var $quantity = $(this);
			if ($quantity.children('.jabiru-qty-button').length) return;
			$quantity.prepend('<button type="button" class="jabiru-qty-button jabiru-qty-minus" aria-label="Decrease quantity">−</button>');
			$quantity.append('<button type="button" class="jabiru-qty-button jabiru-qty-plus" aria-label="Increase quantity">+</button>');
		});
	}

	function dismissCartUpdatedNotice(context) {
		$(context).find('.woocommerce-message').each(function () {
			var $notice = $(this);
			if ($notice.data('jabiru-dismiss-timer')) return;
			var timer = window.setTimeout(function () {
				$notice.stop(true, true).fadeOut(350, function () { $(this).remove(); });
			}, 3500);
			$notice.data('jabiru-dismiss-timer', timer);
		});
	}

	$(document).on('click', '.jabiru-qty-button', function () {
		var $input = $(this).siblings('input.qty');
		var value = parseFloat($input.val()) || 0;
		var step = parseFloat($input.attr('step')) || 1;
		var min = parseFloat($input.attr('min'));
		var max = parseFloat($input.attr('max'));
		value += $(this).hasClass('jabiru-qty-plus') ? step : -step;
		if (!isNaN(min)) value = Math.max(min, value);
		if (!isNaN(max) && max > 0) value = Math.min(max, value);
		$input.val(value).trigger('change');
	});

	$(document).on('change', '.jabiru-quantity input.qty', function () {
		$('.jabiru-update-cart').prop('disabled', false);
	});

	$(document).on('click', '.jabiru-clear-cart', function () {
		if (!window.confirm(jabiruCart.clearConfirm)) return;
		var $button = $(this).prop('disabled', true).addClass('is-loading');
		$.post(jabiruCart.ajaxUrl, { action: 'jabiru_clear_cart', nonce: jabiruCart.nonce })
			.done(function (response) { window.location.href = response.success ? response.data.redirect : window.location.href; })
			.fail(function () { $button.prop('disabled', false).removeClass('is-loading'); });
	});

	$(document).on('click', '.jabiru-calculate-shipping', function () {
		var $calculator = $('.woocommerce-shipping-calculator');
		if ($calculator.length) $calculator.find('.shipping-calculator-button').first().trigger('click');
		else window.location.href = $('.checkout-button').attr('href');
	});

	$(function () {
		enhanceQuantities(document);
		dismissCartUpdatedNotice(document);
	});
	$(document.body).on('updated_wc_div', function () {
		enhanceQuantities(document);
		dismissCartUpdatedNotice(document);
	});
})(jQuery);
