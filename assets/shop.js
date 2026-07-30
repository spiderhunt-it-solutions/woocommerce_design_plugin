(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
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

		document.querySelectorAll('.jabiru-price-filter').forEach(function (filter) {
			var min = filter.querySelector('[data-range="min"]');
			var max = filter.querySelector('[data-range="max"]');
			var minField = filter.querySelector('[name="min_price"]');
			var maxField = filter.querySelector('[name="max_price"]');
			var values = filter.querySelectorAll('.jabiru-range-values span');
			if (!min || !max) return;

			function update(changed) {
				if (Number(min.value) > Number(max.value)) {
					if (changed === min) max.value = min.value;
					else min.value = max.value;
				}
				minField.value = min.value;
				maxField.value = max.value;
				values[0].textContent = 'kr ' + Number(min.value).toLocaleString();
				values[1].textContent = 'kr ' + Number(max.value).toLocaleString() + '+';
			}
			min.addEventListener('input', function () { update(min); });
			max.addEventListener('input', function () { update(max); });
		});

		var saved = [];
		try { saved = JSON.parse(localStorage.getItem('jabiruWishlist') || '[]'); } catch (e) {}
		document.querySelectorAll('.jabiru-wishlist').forEach(function (button) {
			var id = button.getAttribute('data-product');
			if (saved.indexOf(id) !== -1) button.classList.add('is-active');
			button.addEventListener('click', function () {
				var index = saved.indexOf(id);
				if (index === -1) saved.push(id);
				else saved.splice(index, 1);
				button.classList.toggle('is-active', index === -1);
				localStorage.setItem('jabiruWishlist', JSON.stringify(saved));
			});
		});

		document.querySelectorAll('.jabiru-shop-heading select.orderby').forEach(function (select) {
			var form = select.closest('form');
			var custom = document.createElement('div');
			var trigger = document.createElement('button');
			var menu = document.createElement('ul');
			custom.className = 'jabiru-sort';
			trigger.className = 'jabiru-sort-button';
			trigger.type = 'button';
			trigger.setAttribute('aria-haspopup', 'listbox');
			trigger.setAttribute('aria-expanded', 'false');
			trigger.innerHTML = '<span></span><i aria-hidden="true"></i>';
			menu.className = 'jabiru-sort-menu';
			menu.setAttribute('role', 'listbox');

			Array.prototype.forEach.call(select.options, function (option) {
				var item = document.createElement('li');
				var button = document.createElement('button');
				button.type = 'button';
				button.textContent = option.text;
				button.setAttribute('role', 'option');
				button.setAttribute('data-value', option.value);
				if (option.selected) {
					button.classList.add('is-selected');
					button.setAttribute('aria-selected', 'true');
					trigger.querySelector('span').textContent = option.text;
				}
				button.addEventListener('click', function () {
					select.value = option.value;
					trigger.querySelector('span').textContent = option.text;
					custom.classList.remove('is-open');
					trigger.setAttribute('aria-expanded', 'false');
					if (form) form.submit();
				});
				item.appendChild(button);
				menu.appendChild(item);
			});

			trigger.addEventListener('click', function () {
				var open = custom.classList.toggle('is-open');
				trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			select.classList.add('jabiru-sort-native');
			select.parentNode.insertBefore(custom, select);
			custom.appendChild(select);
			custom.appendChild(trigger);
			custom.appendChild(menu);
			document.addEventListener('click', function (event) {
				if (!custom.contains(event.target)) {
					custom.classList.remove('is-open');
					trigger.setAttribute('aria-expanded', 'false');
				}
			});
		});

		var toast = document.createElement('div');
		toast.className = 'jabiru-cart-toast';
		toast.setAttribute('role', 'status');
		toast.setAttribute('aria-live', 'polite');
		toast.innerHTML = '<i aria-hidden="true">✓</i><strong>' +
			(window.jabiruShop ? jabiruShop.addedText : 'Product added to your cart') +
			'</strong><a href="' + (window.jabiruShop ? jabiruShop.cartUrl : '/cart/') + '">' +
			(window.jabiruShop ? jabiruShop.viewCart : 'View cart') + '</a>';
		document.body.appendChild(toast);
		var toastTimer;
		if (window.jQuery) {
			var wishlistToast = document.createElement('div');
			var wishlistToastText;
			wishlistToast.className = 'jabiru-cart-toast jabiru-wishlist-toast';
			wishlistToast.setAttribute('role', 'status');
			wishlistToast.setAttribute('aria-live', 'polite');
			wishlistToast.innerHTML = '<i aria-hidden="true">&#10003;</i><strong>' +
				(window.jabiruShop ? jabiruShop.wishlistText : 'Product added to your wishlist') +
				'</strong><a href="' + (window.jabiruShop ? jabiruShop.wishlistUrl : '/wishlist/') + '">' +
				(window.jabiruShop ? jabiruShop.viewWishlist : 'View wishlist') + '</a>';
			document.body.appendChild(wishlistToast);
			wishlistToastText = wishlistToast.querySelector('strong');

			function showWishlistToast(removed) {
				wishlistToastText.textContent = removed
					? (window.jabiruShop ? jabiruShop.wishlistRemovedText : 'Product removed from your wishlist')
					: (window.jabiruShop ? jabiruShop.wishlistText : 'Product added to your wishlist');
				clearTimeout(toastTimer);
				toast.classList.remove('is-visible');
				wishlistToast.classList.add('is-visible');
				toastTimer = setTimeout(function () {
					wishlistToast.classList.remove('is-visible');
				}, 2200);
			}

			/*
			 * YITH changes an existing heart into a "Browse wishlist" link.
			 * Capture that link before its own click handler and turn both
			 * states into a real add/remove AJAX toggle.
			 */
			document.addEventListener('click', function (event) {
				var wishlistLink = event.target.closest('.jabiru-yith-wishlist a');
				var wrapper;
				var productId;
				var removing;
				var request;
				if (!wishlistLink || !window.jabiruShop) return;

				wrapper = wishlistLink.closest('.jabiru-yith-wishlist');
				productId = wrapper ? wrapper.getAttribute('data-product') : '';
				if (!wrapper || !productId || wrapper.classList.contains('is-loading')) return;

				event.preventDefault();
				event.stopPropagation();
				event.stopImmediatePropagation();
				removing = wrapper.classList.contains('is-wishlisted');
				wrapper.classList.add('is-loading');
				wrapper.setAttribute('aria-busy', 'true');

				request = new URLSearchParams();
				request.set('action', removing ? 'remove_from_wishlist' : 'add_to_wishlist');
				request.set('nonce', removing ? jabiruShop.wishlistRemoveNonce : jabiruShop.wishlistAddNonce);
				request.set(removing ? 'remove_from_wishlist' : 'add_to_wishlist', productId);
				request.set('product_id', productId);
				request.set('product_type', 'simple');

				fetch(jabiruShop.wishlistAjaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
					body: request.toString()
				}).then(function (response) {
					if (!response.ok) throw new Error('Wishlist request failed');
					return response.json();
				}).then(function (response) {
					if (!removing && (!response || response.result === false || response.result === 'error')) {
						throw new Error('Wishlist add failed');
					}
					wrapper.classList.toggle('is-wishlisted', !removing);
					showWishlistToast(removing);
				}).catch(function () {
					/* Never redirect; leave the previous visual state intact. */
				}).then(function () {
					wrapper.classList.remove('is-loading');
					wrapper.removeAttribute('aria-busy');
				});
			}, true);

			jQuery(document.body).on('added_to_cart', function (event, fragments, cartHash, $button) {
				if ($button && $button.length) {
					$button.find('.jabiru-live-spinner').remove();
					$button.removeClass('jabiru-is-spinning');
					$button.removeClass('loading added');
					$button.removeAttr('aria-busy');
				}
				document.querySelectorAll('.jabiru-product-card a.added_to_cart').forEach(function (link) {
					link.style.display = 'none';
				});
				clearTimeout(toastTimer);
				toast.classList.add('is-visible');
				toastTimer = setTimeout(function () {
					toast.classList.remove('is-visible');
				}, 2200);
			});

			jQuery(document.body).on('mouseenter', '.elementor-widget-ucaddon_woocommerce_category_carousel', function() {
				var $owl = jQuery(this).find('.owl-carousel');
				if ($owl.length) {
					$owl.trigger('stop.owl.autoplay');
				}
			}).on('mouseleave', '.elementor-widget-ucaddon_woocommerce_category_carousel', function() {
				var $owl = jQuery(this).find('.owl-carousel');
				if ($owl.length) {
					$owl.trigger('play.owl.autoplay');
				}
			});

		}

		/*
		 * WooCommerce normally clears this state itself. Keep a short
		 * failsafe so a delayed fragment/plugin response can never leave a
		 * product button looking permanently busy after the request ends.
		 */
		document.addEventListener('click', function (event) {
			var button = event.target.closest('.jabiru-product-card .add_to_cart_button');
			if (!button) return;
			window.setTimeout(function () {
				var spinner = button.querySelector('.jabiru-live-spinner');
				if (spinner) spinner.remove();
				button.classList.remove('jabiru-is-spinning');
				button.classList.remove('loading');
				button.removeAttribute('aria-busy');
			}, 8000);
		});
	});
}());
