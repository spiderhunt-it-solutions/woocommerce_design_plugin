(function ($) {
	'use strict';

	$(function () {
		var toast;
		var timer;

		if (!window.jabiruGlobalCart) return;

		/*
		 * Elementor renders the page inside a live preview iframe. Publishing a
		 * template can dispatch WooCommerce-style DOM events while Elementor
		 * refreshes that preview; those are not customer add-to-cart actions.
		 */
		if (
			document.body.classList.contains('elementor-editor-active') ||
			document.body.classList.contains('elementor-editor-preview') ||
			/[?&]elementor-preview=/.test(window.location.search) ||
			(window.elementorFrontend &&
				typeof window.elementorFrontend.isEditMode === 'function' &&
				window.elementorFrontend.isEditMode())
		) {
			return;
		}

		function stopButtonSpinner(button) {
			var spinner;
			if (!button) return;
			spinner = button.querySelector('.jabiru-live-spinner');
			if (spinner) {
				if (spinner.jabiruAnimation) spinner.jabiruAnimation.cancel();
				spinner.remove();
			}
			button.classList.remove('jabiru-is-spinning');
		}

		function startButtonSpinner(button) {
			var spinner;
			if (!button || button.querySelector('.jabiru-live-spinner')) return;
			spinner = document.createElement('span');
			spinner.className = 'jabiru-live-spinner';
			spinner.setAttribute('aria-hidden', 'true');
			button.appendChild(spinner);
			button.classList.add('jabiru-is-spinning');

			/* Web Animations API avoids theme/optimizer keyframe conflicts. */
			if (spinner.animate) {
				spinner.jabiruAnimation = spinner.animate(
					[
						{ transform: 'translate(-50%, -50%) rotate(0deg)' },
						{ transform: 'translate(-50%, -50%) rotate(360deg)' }
					],
					{ duration: 680, iterations: Infinity, easing: 'linear' }
				);
			}
		}

		toast = document.createElement('div');
		toast.className = 'jabiru-global-cart-toast';
		toast.setAttribute('role', 'status');
		toast.setAttribute('aria-live', 'polite');
		toast.innerHTML =
			'<i aria-hidden="true">&#10003;</i>' +
			'<strong>' + jabiruGlobalCart.addedText + '</strong>' +
			'<a href="' + jabiruGlobalCart.cartUrl + '">' + jabiruGlobalCart.viewCart + '</a>';
		document.body.appendChild(toast);

		$(document.body).on('added_to_cart.jabiruGlobal', function (event, fragments, cartHash, $button) {
			var button = $button && $button.length ? $button[0] : null;

			/* A real WooCommerce add-to-cart event always supplies its button. */
			if (!button || !button.matches('.add_to_cart_button, .single_add_to_cart_button')) {
				return;
			}

			if ($button.length) {
				stopButtonSpinner(button);
				$button.removeClass('loading added');
				$button.removeAttr('aria-busy');
			}

			/* Shop and single-product layouts already own their toast UI. */
			if (button && (button.closest('.jabiru-product-card') || button.closest('.jabiru-single-product'))) {
				return;
			}
			if (document.body.classList.contains('post-type-archive-product') ||
				document.body.classList.contains('tax-product_cat') ||
				document.body.classList.contains('tax-product_tag') ||
				document.body.classList.contains('single-product')) {
				return;
			}

			document.querySelectorAll('a.added_to_cart').forEach(function (link) {
				link.style.display = 'none';
			});

			clearTimeout(timer);
			toast.classList.add('is-visible');
			timer = setTimeout(function () {
				toast.classList.remove('is-visible');
			}, 2400);
		});

		document.addEventListener('click', function (event) {
			var button = event.target.closest('.add_to_cart_button');
			if (!button) return;
			startButtonSpinner(button);
			window.setTimeout(function () {
				stopButtonSpinner(button);
				button.classList.remove('loading');
				button.removeAttribute('aria-busy');
			}, 8000);
		}, true);
	});
}(jQuery));
