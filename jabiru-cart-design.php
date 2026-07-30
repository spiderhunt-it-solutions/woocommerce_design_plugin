<?php
/**
 * Plugin Name: Jabiru WooCommerce Design
 * Description: Responsive, update-safe designs for the Jabiru shop, cart, checkout, and My Account pages.
 * Version: 1.5.0
 * Author: Jabiru
 */

defined( 'ABSPATH' ) || exit;

define( 'JABIRU_CART_PATH', plugin_dir_path( __FILE__ ) );
define( 'JABIRU_CART_URL', plugin_dir_url( __FILE__ ) );

/**
 * Force Kustom Checkout (KCO) to use the redirect flow.
 *
 * The embedded flow replaces checkout/form-checkout.php with its own
 * template, but the Jabiru plugin also overrides that same template at
 * PHP_INT_MAX priority — so the Klarna iframe never loads, causing the
 * "Kustom order id could not be retrieved from the session" error.
 *
 * The redirect flow does not override any template: customers fill in
 * billing and shipping on the Jabiru checkout page, click "Place order",
 * and are briefly redirected to Klarna's hosted payment page. The Jabiru
 * design stays 100 % intact.
 */
add_filter( 'kco_enable_redirected_flow', '__return_true' );
add_filter( 'option_woocommerce_kco_settings', function ( $settings ) {
	if ( is_array( $settings ) ) {
		$settings['checkout_flow'] = 'redirect';
	}
	return $settings;
} );

/** Detect both the assigned Cart page and an Elementor shortcode page. */
function jabiru_cart_assets_needed() {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return true;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$post_content  = (string) get_post_field( 'post_content', $post_id );
	$elementor_data = (string) get_post_meta( $post_id, '_elementor_data', true );

	return has_shortcode( $post_content, 'woocommerce_cart' ) || false !== strpos( $elementor_data, 'woocommerce_cart' );
}

/** Detect both the assigned Checkout page and an Elementor shortcode page. */
function jabiru_checkout_assets_needed() {
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() && isset( $_REQUEST['wc-ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$endpoint = sanitize_key( wp_unslash( $_REQUEST['wc-ajax'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $endpoint, array( 'update_order_review', 'apply_coupon', 'remove_coupon' ), true ) ) {
			return true;
		}
	}

	if ( function_exists( 'is_checkout' ) && is_checkout() && ( ! function_exists( 'is_wc_endpoint_url' ) || ! is_wc_endpoint_url( 'order-received' ) ) ) {
		return true;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$post_content   = (string) get_post_field( 'post_content', $post_id );
	$elementor_data = (string) get_post_meta( $post_id, '_elementor_data', true );

	return has_shortcode( $post_content, 'woocommerce_checkout' ) || false !== strpos( $elementor_data, 'woocommerce_checkout' );
}

/** Detect WooCommerce's successful order-received endpoint. */
function jabiru_thankyou_assets_needed() {
	return function_exists( 'is_checkout' )
		&& is_checkout()
		&& function_exists( 'is_wc_endpoint_url' )
		&& is_wc_endpoint_url( 'order-received' );
}

/** Detect the assigned My Account page and Elementor shortcode pages. */
function jabiru_account_assets_needed() {
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return true;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$post_content   = (string) get_post_field( 'post_content', $post_id );
	$elementor_data = (string) get_post_meta( $post_id, '_elementor_data', true );

	return has_shortcode( $post_content, 'woocommerce_my_account' ) || false !== strpos( $elementor_data, 'woocommerce_my_account' );
}

/** Detect the YITH Wishlist page without coupling the design to one page ID. */
function jabiru_wishlist_assets_needed() {
	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$post_content   = (string) get_post_field( 'post_content', $post_id );
	$elementor_data = (string) get_post_meta( $post_id, '_elementor_data', true );

	return has_shortcode( $post_content, 'yith_wcwl_wishlist' )
		|| false !== strpos( $elementor_data, 'yith_wcwl_wishlist' )
		|| is_page( 'wishlist' );
}

/** Product archive pages styled by the Jabiru catalog. */
function jabiru_shop_assets_needed() {
	return function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() );
}

/** Single-product Elementor widgets styled by the Jabiru product layout. */
function jabiru_single_product_assets_needed() {
	return function_exists( 'is_product' ) && is_product();
}

/**
 * WooCommerce resolves its top-level archive through WordPress'
 * template_include flow, not through woocommerce_locate_template.
 */
function jabiru_shop_archive_template( $template ) {
	if ( jabiru_single_product_assets_needed() ) {
		$single_template = JABIRU_CART_PATH . 'templates/single-product.php';
		return file_exists( $single_template ) ? $single_template : $template;
	}

	if ( ! jabiru_shop_assets_needed() ) {
		return $template;
	}

	$custom_template = JABIRU_CART_PATH . 'templates/archive-product.php';
	return file_exists( $custom_template ) ? $custom_template : $template;
}
add_filter( 'template_include', 'jabiru_shop_archive_template', PHP_INT_MAX );

/**
 * The Shop archive renders the assigned page's first Elementor container.
 * Remove its generated CSS cache whenever that page is published so new hero
 * backgrounds are reflected immediately on the archive.
 */
function jabiru_refresh_shop_elementor_css( $post_id ) {
	if ( ! function_exists( 'wc_get_page_id' ) || (int) wc_get_page_id( 'shop' ) !== (int) $post_id ) {
		return;
	}

	if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
		$elementor_css = new \Elementor\Core\Files\CSS\Post( $post_id );
		$elementor_css->delete();
	}
}
add_action( 'elementor/editor/after_save', 'jabiru_refresh_shop_elementor_css', 20, 1 );

add_action( 'wp_enqueue_scripts', function () {
	$global_css = JABIRU_CART_PATH . 'assets/global.css';
	$global_js  = JABIRU_CART_PATH . 'assets/global.js';
	wp_enqueue_style( 'jabiru-global-woocommerce', JABIRU_CART_URL . 'assets/global.css', array(), file_exists( $global_css ) ? filemtime( $global_css ) : '1.0.0' );
	wp_enqueue_script( 'jabiru-global-woocommerce', JABIRU_CART_URL . 'assets/global.js', array( 'jquery', 'wc-add-to-cart' ), file_exists( $global_js ) ? filemtime( $global_js ) : '1.0.0', true );
	wp_localize_script( 'jabiru-global-woocommerce', 'jabiruGlobalCart', array(
		'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
		'addedText' => __( 'Product added to your cart', 'jabiru-cart' ),
		'viewCart'  => __( 'View cart', 'woocommerce' ),
	) );

	if ( jabiru_single_product_assets_needed() ) {
		$single_css = JABIRU_CART_PATH . 'assets/single-product.css';
		$single_js  = JABIRU_CART_PATH . 'assets/single-product.js';
		$fa_css     = WP_PLUGIN_DIR . '/elementor/assets/lib/font-awesome/css/all.min.css';
		$single_deps = array();
		if ( file_exists( $fa_css ) ) {
			wp_enqueue_style( 'jabiru-elementor-font-awesome', plugins_url( 'elementor/assets/lib/font-awesome/css/all.min.css' ), array(), filemtime( $fa_css ) );
			$single_deps[] = 'jabiru-elementor-font-awesome';
		}
		wp_enqueue_style( 'jabiru-single-product', JABIRU_CART_URL . 'assets/single-product.css', $single_deps, file_exists( $single_css ) ? filemtime( $single_css ) : '1.0.0' );
		wp_enqueue_script( 'jabiru-single-product', JABIRU_CART_URL . 'assets/single-product.js', array( 'jquery' ), file_exists( $single_js ) ? filemtime( $single_js ) : '1.0.0', true );
		wp_localize_script( 'jabiru-single-product', 'jabiruSingle', array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'addNonce'    => wp_create_nonce( 'add_to_wishlist' ),
			'removeNonce' => wp_create_nonce( 'remove_from_wishlist' ),
			'wishlistUrl' => function_exists( 'YITH_WCWL' ) && method_exists( YITH_WCWL(), 'get_wishlist_url' ) ? YITH_WCWL()->get_wishlist_url() : home_url( '/wishlist/' ),
			'addedText'   => __( 'Product added to your wishlist', 'jabiru-cart' ),
			'removedText' => __( 'Product removed from your wishlist', 'jabiru-cart' ),
			'viewText'    => __( 'View wishlist', 'jabiru-cart' ),
			'cartAjaxUrl' => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : home_url( '/?wc-ajax=add_to_cart' ),
			'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
			'cartAddedText' => __( 'Product added to your cart', 'jabiru-cart' ),
			'viewCartText'  => __( 'View cart', 'woocommerce' ),
		) );
	}

	if ( jabiru_shop_assets_needed() ) {
		$shop_css = JABIRU_CART_PATH . 'assets/shop.css';
		$shop_js  = JABIRU_CART_PATH . 'assets/shop.js';
		wp_enqueue_style( 'jabiru-shop', JABIRU_CART_URL . 'assets/shop.css', array(), file_exists( $shop_css ) ? filemtime( $shop_css ) : '1.5.0' );
		wp_enqueue_script( 'jabiru-shop', JABIRU_CART_URL . 'assets/shop.js', array(), file_exists( $shop_js ) ? filemtime( $shop_js ) : '1.5.0', true );
		wp_localize_script( 'jabiru-shop', 'jabiruShop', array(
			'cartUrl'       => wc_get_cart_url(),
			'addedText'     => __( 'Product added to your cart', 'jabiru-cart' ),
			'viewCart'      => __( 'View cart', 'woocommerce' ),
			'wishlistUrl'   => function_exists( 'YITH_WCWL' ) && method_exists( YITH_WCWL(), 'get_wishlist_url' ) ? YITH_WCWL()->get_wishlist_url() : home_url( '/wishlist/' ),
			'wishlistText'  => __( 'Product added to your wishlist', 'jabiru-cart' ),
			'wishlistRemovedText' => __( 'Product removed from your wishlist', 'jabiru-cart' ),
			'viewWishlist'  => __( 'View wishlist', 'jabiru-cart' ),
			'wishlistAjaxUrl' => admin_url( 'admin-ajax.php' ),
			'wishlistAddNonce' => wp_create_nonce( 'add_to_wishlist' ),
			'wishlistRemoveNonce' => wp_create_nonce( 'remove_from_wishlist' ),
		) );
	}

	if ( jabiru_account_assets_needed() ) {
		$account_css = JABIRU_CART_PATH . 'assets/account.css';
		wp_enqueue_style( 'jabiru-account', JABIRU_CART_URL . 'assets/account.css', array(), file_exists( $account_css ) ? filemtime( $account_css ) : '1.4.0' );
	}

	if ( jabiru_wishlist_assets_needed() ) {
		$wishlist_css = JABIRU_CART_PATH . 'assets/wishlist.css';
		$wishlist_js  = JABIRU_CART_PATH . 'assets/wishlist.js';
		wp_enqueue_style( 'jabiru-wishlist', JABIRU_CART_URL . 'assets/wishlist.css', array(), file_exists( $wishlist_css ) ? filemtime( $wishlist_css ) : '1.0.0' );
		wp_enqueue_script( 'jabiru-wishlist', JABIRU_CART_URL . 'assets/wishlist.js', array(), file_exists( $wishlist_js ) ? filemtime( $wishlist_js ) : '1.0.0', true );
	}

	if ( jabiru_thankyou_assets_needed() ) {
		$thankyou_css = JABIRU_CART_PATH . 'assets/thankyou.css';
		wp_enqueue_style( 'jabiru-thankyou', JABIRU_CART_URL . 'assets/thankyou.css', array(), file_exists( $thankyou_css ) ? filemtime( $thankyou_css ) : '1.0.0' );
	}

	if ( ! jabiru_cart_assets_needed() ) {
		if ( jabiru_checkout_assets_needed() ) {
			$checkout_css = JABIRU_CART_PATH . 'assets/checkout.css';
			$checkout_js  = JABIRU_CART_PATH . 'assets/checkout.js';
			wp_enqueue_style( 'jabiru-checkout', JABIRU_CART_URL . 'assets/checkout.css', array(), file_exists( $checkout_css ) ? filemtime( $checkout_css ) : '1.3.0' );
			wp_enqueue_script( 'jabiru-checkout', JABIRU_CART_URL . 'assets/checkout.js', array( 'jquery', 'wc-checkout' ), file_exists( $checkout_js ) ? filemtime( $checkout_js ) : '1.3.0', true );
		}
		return;
	}

	$css_version = file_exists( JABIRU_CART_PATH . 'assets/cart.css' ) ? filemtime( JABIRU_CART_PATH . 'assets/cart.css' ) : '1.1.0';
	$js_version  = file_exists( JABIRU_CART_PATH . 'assets/cart.js' ) ? filemtime( JABIRU_CART_PATH . 'assets/cart.js' ) : '1.1.0';
	wp_enqueue_style( 'jabiru-cart', JABIRU_CART_URL . 'assets/cart.css', array(), $css_version );
	wp_enqueue_script( 'jabiru-cart', JABIRU_CART_URL . 'assets/cart.js', array( 'jquery' ), $js_version, true );
} );

/**
 * Resolve the Jabiru cart and checkout templates from this plugin. Elementor
 * Pro and some WooCommerce add-ons also filter locations, so this runs last.
 */
function jabiru_cart_locate_template( $template, $template_name ) {
	$jabiru_templates = array( 'cart/cart.php', 'cart/cart-totals.php' );
	if ( jabiru_shop_assets_needed() ) {
		$jabiru_templates[] = 'archive-product.php';
		$jabiru_templates[] = 'content-product.php';
		$jabiru_templates[] = 'shop/sidebar.php';
	}
	if ( jabiru_checkout_assets_needed() ) {
		$jabiru_templates[] = 'checkout/form-checkout.php';
		$jabiru_templates[] = 'checkout/review-order.php';
	}
	if ( jabiru_account_assets_needed() ) {
		$jabiru_templates[] = 'myaccount/my-account.php';
		$jabiru_templates[] = 'myaccount/navigation.php';
		$jabiru_templates[] = 'myaccount/dashboard.php';
		$jabiru_templates[] = 'myaccount/form-login.php';
	}

	if ( ! in_array( $template_name, $jabiru_templates, true ) ) {
		return $template;
	}

	$custom_template = JABIRU_CART_PATH . 'templates/' . $template_name;
	return file_exists( $custom_template ) ? $custom_template : $template;
}
add_filter( 'woocommerce_locate_template', 'jabiru_cart_locate_template', PHP_INT_MAX, 2 );

/**
 * WooCommerce applies wc_get_template after locating a file. Enforcing the
 * path here prevents a later Elementor/add-on override from restoring the
 * default table markup used by the shortcode.
 */
function jabiru_cart_force_template( $located, $template_name ) {
	return jabiru_cart_locate_template( $located, $template_name );
}
add_filter( 'wc_get_template', 'jabiru_cart_force_template', PHP_INT_MAX, 2 );

/**
 * Useful next actions on the order confirmation screen. The URLs remain
 * dynamic and respect WooCommerce's configured My Account endpoints.
 */
function jabiru_thankyou_actions( $order_id ) {
	if ( ! jabiru_thankyou_assets_needed() ) {
		return;
	}

	$order       = $order_id ? wc_get_order( $order_id ) : false;
	$account_url = wc_get_page_permalink( 'myaccount' );
	?>
	<nav class="jabiru-thankyou-actions" aria-label="<?php esc_attr_e( 'Order actions', 'jabiru-cart' ); ?>">
		<?php if ( $order && is_user_logged_in() && (int) $order->get_user_id() === get_current_user_id() ) : ?>
			<a class="jabiru-order-button jabiru-order-button--primary" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'View Order', 'jabiru-cart' ); ?></a>
		<?php endif; ?>
		<a class="jabiru-order-button jabiru-order-button--secondary" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'My Account', 'woocommerce' ); ?></a>
	</nav>
	<?php
}
add_action( 'woocommerce_thankyou', 'jabiru_thankyou_actions', 5 );

/** Apply the availability filter used by the catalog sidebar. */
function jabiru_shop_stock_filter( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! jabiru_shop_assets_needed() || empty( $_GET['stock_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$status = sanitize_key( wp_unslash( $_GET['stock_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! in_array( $status, array( 'instock', 'outofstock', 'onbackorder' ), true ) ) {
		return;
	}

	$meta_query   = (array) $query->get( 'meta_query' );
	$meta_query[] = array( 'key' => '_stock_status', 'value' => $status );
	$query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'jabiru_shop_stock_filter', 20 );

/** Display two complete five-column rows on each catalog page. */
function jabiru_shop_products_per_page( $products_per_page ) {
	return jabiru_shop_assets_needed() ? 10 : $products_per_page;
}
add_filter( 'loop_shop_per_page', 'jabiru_shop_products_per_page', 99 );

/**
 * Wishlist changes already use the Jabiru toast. YITH also stores its remove
 * confirmation as a WooCommerce session notice, which otherwise appears on
 * the next archive request and can be repeated after filtering.
 */
function jabiru_remove_duplicate_wishlist_notices() {
	if ( ! jabiru_shop_assets_needed() || ! function_exists( 'wc_get_notices' ) || ! function_exists( 'wc_set_notices' ) ) {
		return;
	}

	$notices        = wc_get_notices();
	$removed_notice = wp_strip_all_tags( __( 'Product successfully removed.', 'yith-woocommerce-wishlist' ) );

	if ( empty( $notices['success'] ) ) {
		return;
	}

	$notices['success'] = array_values(
		array_filter(
			$notices['success'],
			static function ( $notice ) use ( $removed_notice ) {
				$message = is_array( $notice ) && isset( $notice['notice'] ) ? $notice['notice'] : $notice;
				return wp_strip_all_tags( (string) $message ) !== $removed_notice;
			}
		)
	);

	wc_set_notices( $notices );
}

/** Keep checkout fields in the same paired row order as the Jabiru design. */
function jabiru_checkout_field_order( $fields ) {
	if ( ! jabiru_checkout_assets_needed() ) {
		return $fields;
	}

	$billing_order = array(
		'billing_first_name' => 10,
		'billing_last_name'  => 20,
		'billing_company'    => 30,
		'billing_country'    => 40,
		'billing_address_1'  => 50,
		'billing_address_2'  => 60,
		'billing_postcode'   => 70,
		'billing_city'       => 80,
		'billing_phone'      => 90,
		'billing_email'      => 100,
	);

	foreach ( $billing_order as $key => $priority ) {
		if ( isset( $fields['billing'][ $key ] ) ) {
			$fields['billing'][ $key ]['priority'] = $priority;
		}
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'jabiru_checkout_field_order', 20 );

/** Coupon row placed between the order totals and payment methods. */
function jabiru_checkout_coupon_row() {
	if ( ! jabiru_checkout_assets_needed() || ! wc_coupons_enabled() ) {
		return;
	}
	?>
	<div class="jabiru-checkout-coupon">
		<div class="jabiru-coupon-prompt">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 13 12 21 3 12V4h8l9 9Z"/><circle cx="8" cy="9" r="1"/></svg>
			<span><?php esc_html_e( 'Have a coupon code?', 'woocommerce' ); ?></span>
			<button type="button" class="jabiru-coupon-toggle" aria-expanded="false"><?php esc_html_e( 'Click here to enter', 'woocommerce' ); ?></button>
		</div>
		<div class="jabiru-coupon-fields" hidden>
			<label class="screen-reader-text" for="jabiru_coupon_code"><?php esc_html_e( 'Coupon code', 'woocommerce' ); ?></label>
			<input id="jabiru_coupon_code" type="text" autocomplete="off" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>">
			<button type="button" class="jabiru-apply-coupon"><?php esc_html_e( 'Apply coupon', 'woocommerce' ); ?></button>
		</div>
		<div class="jabiru-coupon-feedback" aria-live="polite"></div>
	</div>
	<?php
}
add_action( 'woocommerce_checkout_order_review', 'jabiru_checkout_coupon_row', 15 );

/** Payment marks shown immediately before the Place order button. */
function jabiru_checkout_payment_marks() {
	if ( ! jabiru_checkout_assets_needed() ) {
		return;
	}
	?>
	<div class="jabiru-checkout-payment-marks">
		<span class="jabiru-we-accept"><?php esc_html_e( 'We Accept', 'jabiru-cart' ); ?></span>
		<div aria-label="<?php esc_attr_e( 'Accepted payment methods', 'jabiru-cart' ); ?>">
			<span class="visa">VISA</span>
			<span class="mastercard"><i></i><i></i></span>
			<span class="paypal">PayPal</span>
			<span class="apple-pay">&#63743; Pay</span>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_review_order_before_submit', 'jabiru_checkout_payment_marks', 20 );

/** Use the public privacy-policy permalink in the checkout notice. */
function jabiru_checkout_privacy_policy_link( $text, $type ) {
	if ( 'checkout' !== $type || false === strpos( $text, '[privacy_policy]' ) ) {
		return $text;
	}

	$link = sprintf(
		'<a href="%1$s" class="woocommerce-privacy-policy-link" target="_blank">%2$s</a>',
		esc_url( home_url( '/privacy-policy' ) ),
		esc_html__( 'privacy policy', 'woocommerce' )
	);

	return str_replace( '[privacy_policy]', $link, $text );
}
add_filter( 'woocommerce_get_privacy_policy_text', 'jabiru_checkout_privacy_policy_link', 20, 2 );

add_action( 'wp_ajax_jabiru_clear_cart', 'jabiru_clear_cart' );
add_action( 'wp_ajax_nopriv_jabiru_clear_cart', 'jabiru_clear_cart' );
function jabiru_clear_cart() {
	check_ajax_referer( 'jabiru-clear-cart', 'nonce' );
	if ( function_exists( 'WC' ) && WC()->cart ) {
		WC()->cart->empty_cart();
	}
	wp_send_json_success( array( 'redirect' => wc_get_cart_url() ) );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( jabiru_cart_assets_needed() ) {
		wp_localize_script( 'jabiru-cart', 'jabiruCart', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'jabiru-clear-cart' ),
			'clearConfirm' => __( 'Remove all items from your cart?', 'jabiru-cart' ),
		) );
	}
}, 20 );
