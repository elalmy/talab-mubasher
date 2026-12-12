/**
 * Talab Mubasher — Lightweight Sticky Mobile Buy Bar
 * Pure progressive enhancement for WooCommerce single product pages.
 * Zero dependencies, uses IntersectionObserver and toggles inert/tabindex for WCAG keyboard safety.
 */
(function () {
	'use strict';

	function setBarVisibility(bar, ctaBtn, visible) {
		bar.classList.toggle('is-visible', visible);
		bar.setAttribute('aria-hidden', visible ? 'false' : 'true');

		if (visible) {
			bar.removeAttribute('inert');
		} else {
			bar.setAttribute('inert', '');
		}

		if (ctaBtn) {
			ctaBtn.setAttribute('tabindex', visible ? '0' : '-1');
		}
	}

	function initStickyBuyBar() {
		var bar = document.getElementById('tm-sticky-buy-bar');
		if (!bar) {
			return;
		}

		var target =
			document.querySelector('.single_add_to_cart_button') ||
			document.querySelector('.wp-block-add-to-cart-form button[type="submit"]') ||
			document.querySelector('form.cart');

		if (!target) {
			bar.remove();
			return;
		}

		var ctaBtn = bar.querySelector('[data-tm-scroll-buy]');
		setBarVisibility(bar, ctaBtn, false);

		if (ctaBtn) {
			ctaBtn.addEventListener('click', function () {
				var form =
					document.querySelector('form.cart') ||
					document.querySelector('.wp-block-add-to-cart-form') ||
					target;

				if (form) {
					var prefersReduced =
						window.matchMedia &&
						window.matchMedia('(prefers-reduced-motion: reduce)').matches;
					form.scrollIntoView({
						behavior: prefersReduced ? 'auto' : 'smooth',
						block: 'center',
					});

					var firstField = form.querySelector('input:not([type="hidden"]), select, button[type="submit"]');
					if (firstField && typeof firstField.focus === 'function') {
						window.setTimeout(function () {
							firstField.focus({ preventScroll: true });
						}, prefersReduced ? 0 : 450);
					}
				}
			});
		}

		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						var passed = !entry.isIntersecting && entry.boundingClientRect.top < 0;
						setBarVisibility(bar, ctaBtn, passed);
					});
				},
				{ threshold: 0 }
			);
			observer.observe(target);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initStickyBuyBar);
	} else {
		initStickyBuyBar();
	}
})();
