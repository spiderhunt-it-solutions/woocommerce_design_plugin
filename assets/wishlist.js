(function () {
	'use strict';

	function dismissRemovedNotices(root) {
		(root || document).querySelectorAll('.woocommerce-message, .woocommerce-info, .yith-wcwl-message').forEach(function (notice) {
			if (notice.dataset.jabiruDismissReady || notice.textContent.toLowerCase().indexOf('successfully removed') === -1) {
				return;
			}

			notice.dataset.jabiruDismissReady = '1';
			window.setTimeout(function () {
				notice.style.maxHeight = notice.offsetHeight + 'px';
				window.requestAnimationFrame(function () {
					notice.classList.add('jabiru-wishlist-dismiss');
					notice.style.maxHeight = '0';
					notice.style.marginTop = '0';
					notice.style.marginBottom = '0';
					notice.style.paddingTop = '0';
					notice.style.paddingBottom = '0';
				});
				window.setTimeout(function () { notice.remove(); }, 380);
			}, 3000);
		});
	}

	function cleanThumbnailMarkup(root) {
		(root || document).querySelectorAll('td.product-thumbnail').forEach(function (cell) {
			var link = cell.querySelector('a');
			var image = link ? link.querySelector('img') : null;

			if (!link || !image) {
				return;
			}

			/* YITH sometimes leaves BR/paragraph/text nodes around the thumbnail. */
			Array.prototype.slice.call(cell.childNodes).forEach(function (node) {
				if (node !== link) {
					node.remove();
				}
			});

			Array.prototype.slice.call(link.childNodes).forEach(function (node) {
				if (node !== image) {
					node.remove();
				}
			});

			cell.classList.add('jabiru-thumbnail-clean');
			link.classList.add('jabiru-thumbnail-link');
			image.classList.add('jabiru-thumbnail-image');
			image.removeAttribute('width');
			image.removeAttribute('height');
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		dismissRemovedNotices(document);
		cleanThumbnailMarkup(document);

		new MutationObserver(function (mutations) {
			var wishlistChanged = false;

			mutations.forEach(function (mutation) {
				mutation.addedNodes.forEach(function (node) {
					if (node.nodeType === 1) {
						wishlistChanged = true;
						dismissRemovedNotices(node.matches('.woocommerce-message, .woocommerce-info, .yith-wcwl-message') ? node.parentNode : node);
					}
				});
			});

			if (wishlistChanged) {
				cleanThumbnailMarkup(document);
			}
		}).observe(document.body, { childList: true, subtree: true });
	});
}());
