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

		document.querySelectorAll('.jabiru-pdp-thumbs button').forEach(function (button) {
			button.addEventListener('click', function () {
				var image = document.querySelector('.jabiru-pdp-main-image > img');
				if (image && button.dataset.full) image.src = button.dataset.full;
				document.querySelectorAll('.jabiru-pdp-thumbs button').forEach(function (item) {
					item.classList.toggle('is-active', item === button);
				});
			});
		});

		var zoomButton = document.querySelector('.jabiru-pdp-zoom');
		if (zoomButton) {
			var lightbox = document.createElement('div');
			var gallerySources = Array.prototype.map.call(
				document.querySelectorAll('.jabiru-pdp-thumbs button[data-full]'),
				function (item) { return item.dataset.full; }
			);
			var lightboxIndex = 0;
			lightbox.className = 'jabiru-pdp-lightbox';
			lightbox.setAttribute('aria-hidden', 'true');
			lightbox.innerHTML =
				'<button class="jabiru-lightbox-close" type="button" aria-label="Close image">×</button>' +
				'<button class="jabiru-lightbox-prev" type="button" aria-label="Previous image">‹</button>' +
				'<img alt="">' +
				'<button class="jabiru-lightbox-next" type="button" aria-label="Next image">›</button>';
			document.body.appendChild(lightbox);
			function showLightboxImage(index) {
				if (!gallerySources.length) return;
				lightboxIndex = (index + gallerySources.length) % gallerySources.length;
				lightbox.querySelector('img').src = gallerySources[lightboxIndex];
			}
			zoomButton.addEventListener('click', function () {
				var currentImage = document.querySelector('.jabiru-pdp-main-image > img');
				if (!currentImage) return;
				var currentSource = currentImage.currentSrc || currentImage.src;
				var sourceIndex = gallerySources.indexOf(currentSource);
				if (sourceIndex < 0) {
					gallerySources.unshift(currentSource);
					sourceIndex = 0;
				}
				showLightboxImage(sourceIndex);
				lightbox.querySelector('img').alt = currentImage.alt || '';
				lightbox.classList.add('is-open');
				lightbox.setAttribute('aria-hidden', 'false');
				document.documentElement.classList.add('jabiru-lightbox-open');
			});
			function closeLightbox() {
				lightbox.classList.remove('is-open');
				lightbox.setAttribute('aria-hidden', 'true');
				document.documentElement.classList.remove('jabiru-lightbox-open');
			}
			lightbox.addEventListener('click', function (event) {
				if (event.target === lightbox || event.target.closest('.jabiru-lightbox-close')) closeLightbox();
				if (event.target.closest('.jabiru-lightbox-prev')) showLightboxImage(lightboxIndex - 1);
				if (event.target.closest('.jabiru-lightbox-next')) showLightboxImage(lightboxIndex + 1);
			});
			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && lightbox.classList.contains('is-open')) closeLightbox();
				if (event.key === 'ArrowLeft' && lightbox.classList.contains('is-open')) showLightboxImage(lightboxIndex - 1);
				if (event.key === 'ArrowRight' && lightbox.classList.contains('is-open')) showLightboxImage(lightboxIndex + 1);
			});
		}

		document.querySelectorAll('.jabiru-pdp-tab-buttons button').forEach(function (button) {
			button.addEventListener('click', function () {
				document.querySelectorAll('.jabiru-pdp-tab-buttons button').forEach(function (item) {
					item.classList.toggle('is-active', item === button);
				});
				document.querySelectorAll('.jabiru-pdp-panel').forEach(function (panel) {
					panel.classList.toggle('is-active', panel.dataset.panel === button.dataset.tab);
				});
			});
		});

		document.querySelectorAll('.jabiru-pdp-cart .quantity').forEach(function (quantity) {
			var input = quantity.querySelector('.qty');
			if (!input || quantity.querySelector('.jabiru-qty-minus')) return;
			var minus = document.createElement('button');
			var plus = document.createElement('button');
			minus.type = plus.type = 'button';
			minus.className = 'jabiru-qty-minus';
			plus.className = 'jabiru-qty-plus';
			minus.textContent = '−';
			plus.textContent = '+';
			quantity.insertBefore(minus, input);
			quantity.appendChild(plus);
			minus.addEventListener('click', function () {
				input.stepDown();
				input.dispatchEvent(new Event('change', { bubbles: true }));
			});
			plus.addEventListener('click', function () {
				input.stepUp();
				input.dispatchEvent(new Event('change', { bubbles: true }));
			});
		});

		if (window.jabiruSingle) {
			var toast = document.createElement('div');
			var toastTimer;
			toast.className = 'jabiru-single-toast';
			toast.setAttribute('role', 'status');
			toast.setAttribute('aria-live', 'polite');
			toast.innerHTML = '<i>✓</i><strong></strong><a href="' + jabiruSingle.wishlistUrl + '">' + jabiruSingle.viewText + '</a>';
			document.body.appendChild(toast);

			var cartToast = document.createElement('div');
			var cartToastTimer;
			cartToast.className = 'jabiru-single-toast jabiru-single-cart-toast';
			cartToast.setAttribute('role', 'status');
			cartToast.setAttribute('aria-live', 'polite');
			cartToast.innerHTML = '<i aria-hidden="true">&#10003;</i><strong>' + jabiruSingle.cartAddedText +
				'</strong><a href="' + jabiruSingle.cartUrl + '">' + jabiruSingle.viewCartText + '</a>';
			document.body.appendChild(cartToast);

			function updateCartFragments(response, button) {
				if (response.fragments) {
					Object.keys(response.fragments).forEach(function (selector) {
						document.querySelectorAll(selector).forEach(function (element) {
							var wrapper = document.createElement('div');
							wrapper.innerHTML = response.fragments[selector];
							var replacement = wrapper.firstElementChild;
							if (replacement) element.replaceWith(replacement);
						});
					});
				}
				if (window.jQuery) {
					window.jQuery(document.body).trigger('added_to_cart', [
						response.fragments || {},
						response.cart_hash || '',
						window.jQuery(button)
					]);
				}
			}

			document.addEventListener('click', function (event) {
				var mainButton = event.target.closest('.jabiru-pdp-cart form.cart .single_add_to_cart_button');
				var relatedButton = event.target.closest('.jabiru-related-add-cart');
				var button = mainButton || relatedButton;
				if (!button || button.classList.contains('is-cart-loading')) return;
				if (relatedButton && relatedButton.dataset.productType !== 'simple') return;

				var formData;
				if (mainButton) {
					var cartForm = mainButton.closest('form.cart');
					if (!cartForm || mainButton.disabled || mainButton.classList.contains('disabled')) return;
					formData = new FormData(cartForm);
					if (!formData.get('product_id')) {
						formData.set('product_id', mainButton.value || mainButton.dataset.product_id || '');
					}
				} else {
					formData = new FormData();
					formData.set('product_id', relatedButton.dataset.product_id || '');
					formData.set('quantity', relatedButton.dataset.quantity || '1');
				}
				if (!formData.get('product_id')) return;

				event.preventDefault();
				button.classList.add('is-cart-loading');
				button.setAttribute('aria-busy', 'true');
				fetch(jabiruSingle.cartAjaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: formData
				}).then(function (response) {
					if (!response.ok) throw new Error('Cart request failed');
					return response.json();
				}).then(function (response) {
					if (!response || response.error) {
						if (response && response.product_url) window.location.href = response.product_url;
						throw new Error('Product could not be added');
					}
					updateCartFragments(response, button);
					clearTimeout(cartToastTimer);
					cartToast.classList.add('is-visible');
					cartToastTimer = setTimeout(function () {
						cartToast.classList.remove('is-visible');
					}, 2600);
				}).catch(function () {
					/* Keep the current page when WooCommerce rejects the AJAX request. */
				}).then(function () {
					button.classList.remove('is-cart-loading');
					button.removeAttribute('aria-busy');
				});
			});

			document.addEventListener('click', function (event) {
				var button = event.target.closest('.jabiru-wishlist-toggle');
				if (!button || button.classList.contains('is-loading')) return;
				var productId = button.dataset.product;
				var removing = button.classList.contains('is-active');
				var request = new URLSearchParams();
				button.classList.add('is-loading');
				request.set('action', removing ? 'remove_from_wishlist' : 'add_to_wishlist');
				request.set('nonce', removing ? jabiruSingle.removeNonce : jabiruSingle.addNonce);
				request.set(removing ? 'remove_from_wishlist' : 'add_to_wishlist', productId);
				request.set('product_id', productId);
				request.set('product_type', 'simple');
				fetch(jabiruSingle.ajaxUrl, {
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
					document.querySelectorAll('.jabiru-wishlist-toggle[data-product="' + productId + '"]').forEach(function (item) {
						item.classList.toggle('is-active', !removing);
					});
					toast.querySelector('strong').textContent = removing ? jabiruSingle.removedText : jabiruSingle.addedText;
					toast.classList.add('is-visible');
					clearTimeout(toastTimer);
					toastTimer = setTimeout(function () { toast.classList.remove('is-visible'); }, 2200);
				}).catch(function () {
					/* Keep the previous state when YITH rejects the request. */
				}).then(function () {
					button.classList.remove('is-loading');
				});
			});
		}

		var gallery = document.querySelector('.single-product .woocommerce-product-gallery');
		var title = document.querySelector('.single-product .product_title');
		var tabs = document.querySelector('.single-product .woocommerce-tabs');
		var related = document.querySelector('.single-product .related.products');

		function elementorHost(element) {
			return element ? element.closest('.e-con, .elementor-column') : null;
		}

		function commonAncestor(first, second) {
			var node = first;
			while (node && !node.contains(second)) node = node.parentElement;
			return node;
		}

		function childBelow(parent, element) {
			var node = element;
			while (node && node.parentElement !== parent) node = node.parentElement;
			return node;
		}

		if (gallery && title) {
			var galleryHost = elementorHost(gallery) || gallery.parentElement;
			var summaryHost = elementorHost(title) || title.parentElement;
			var main = commonAncestor(galleryHost, summaryHost);
			var galleryColumn = main && childBelow(main, gallery);
			var summaryColumn = main && childBelow(main, title);

			if (
				main &&
				galleryColumn &&
				summaryColumn &&
				galleryColumn !== summaryColumn &&
				main !== document.body &&
				main !== document.documentElement &&
				!(main.classList.contains('elementor') && !main.classList.contains('elementor-element'))
			) {
				main.classList.add('jabiru-single-main');
				galleryColumn.classList.add('jabiru-single-gallery-column');
				summaryColumn.classList.add('jabiru-single-summary-column');
			}
		}

		if (tabs) {
			var tabsHost = elementorHost(tabs) || tabs.parentElement;
			tabsHost.classList.add('jabiru-single-tabs-section');
		}

		if (related) {
			var relatedHost = elementorHost(related) || related.parentElement;
			relatedHost.classList.add('jabiru-single-related-section');
		}
	});
}());
