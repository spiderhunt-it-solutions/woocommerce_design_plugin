<?php
/**
 * Jabiru checkout form.
 *
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;

// The coupon is presented in the order summary by this plugin.
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>
<div class="jabiru-checkout-page">
	<div class="jabiru-checkout-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'woocommerce' ); ?>">
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.5L21 7H7M10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg></i><?php esc_html_e( 'Cart', 'woocommerce' ); ?></a>
		<b aria-hidden="true">&longrightarrow;</b>
		<span class="is-active"><i aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></i><?php esc_html_e( 'Checkout', 'woocommerce' ); ?></span>
		<b aria-hidden="true">&longrightarrow;</b>
		<span><i aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg></i><?php esc_html_e( 'Payment', 'woocommerce' ); ?></span>
	</div>

	<form name="checkout" method="post" class="checkout woocommerce-checkout jabiru-checkout-form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">
		<div class="jabiru-checkout-layout">
			<section class="jabiru-checkout-details">
				<?php if ( $checkout->get_checkout_fields() ) : ?>
					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
					<div class="col2-set" id="customer_details">
						<div class="col-1"><?php do_action( 'woocommerce_checkout_billing' ); ?></div>
						<div class="col-2"><?php do_action( 'woocommerce_checkout_shipping' ); ?></div>
					</div>
					<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
				<?php endif; ?>
			</section>

			<aside class="jabiru-checkout-summary">
				<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
				<div class="jabiru-checkout-summary-title">
					<h2 id="order_review_heading"><?php esc_html_e( 'Order summary', 'woocommerce' ); ?></h2>
					<svg class="jabiru-summary-plane" viewBox="0 0 90 48" aria-hidden="true"><path d="m8 30 28 1 28-18c4-3 12-4 15-1 2 2 0 5-4 8L58 32l17 7-4 4-25-5-12 8-6-1 7-9-20-2-7-4Z"/><path d="m41 27-13-15 7-1 18 10Z"/></svg>
				</div>
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
				<div id="order_review" class="woocommerce-checkout-review-order"><?php do_action( 'woocommerce_checkout_order_review' ); ?></div>
				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</aside>
		</div>
	</form>
</div>
<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
