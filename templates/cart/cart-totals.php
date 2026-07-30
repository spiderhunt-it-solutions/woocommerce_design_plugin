<?php
/** Custom Jabiru order summary. */
defined( 'ABSPATH' ) || exit;
?>
<div class="cart_totals <?php echo WC()->customer->has_calculated_shipping() ? 'calculated_shipping' : ''; ?>">
	<?php do_action( 'woocommerce_before_cart_totals' ); ?>
	<div class="jabiru-summary-heading">
		<h2><?php esc_html_e( 'Order Summary', 'woocommerce' ); ?></h2>
		<svg class="jabiru-summary-plane" viewBox="0 0 90 48" aria-hidden="true" focusable="false">
			<path d="m8 30 28 1 28-18c4-3 12-4 15-1 2 2 0 5-4 8L58 32l17 7-4 4-25-5-12 8-6-1 7-9-20-2-7-4Z"/>
			<path d="m41 27-13-15 7-1 18 10Z"/>
		</svg>
	</div>
	<table cellspacing="0" class="shop_table shop_table_responsive">
		<tr class="cart-subtotal"><th><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></th><td><?php wc_cart_totals_subtotal_html(); ?></td></tr>
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?><tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>"><th><?php wc_cart_totals_coupon_label( $coupon ); ?></th><td><?php wc_cart_totals_coupon_html( $coupon ); ?></td></tr><?php endforeach; ?>
		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : do_action( 'woocommerce_cart_totals_before_shipping' ); wc_cart_totals_shipping_html(); do_action( 'woocommerce_cart_totals_after_shipping' ); elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>
			<tr class="shipping jabiru-shipping-row"><th><?php esc_html_e( 'Shipping', 'woocommerce' ); ?> <span class="jabiru-info" title="<?php esc_attr_e( 'Shipping is calculated using your delivery address.', 'woocommerce' ); ?>">i</span></th><td><?php esc_html_e( 'Calculate at checkout', 'woocommerce' ); ?></td></tr>
		<?php endif; ?>
		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?><tr class="fee"><th><?php echo esc_html( $fee->name ); ?></th><td><?php wc_cart_totals_fee_html( $fee ); ?></td></tr><?php endforeach; ?>
		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>
		<tr class="order-total"><th><?php esc_html_e( 'Total', 'woocommerce' ); ?></th><td><?php wc_cart_totals_order_total_html(); ?><small><?php esc_html_e( 'incl. VAT', 'woocommerce' ); ?></small></td></tr>
		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
	</table>
	<div class="wc-proceed-to-checkout"><?php do_action( 'woocommerce_proceed_to_checkout' ); ?></div>
	<div class="jabiru-payment-methods">
		<div class="jabiru-accept"><span><?php esc_html_e( 'We Accept', 'jabiru-cart' ); ?></span></div>
		<div class="jabiru-payment-logos" aria-label="Accepted payment methods"><span class="visa">VISA</span><span class="mastercard"><i></i><i></i></span><span class="paypal">PayPal</span><span class="applepay">&#63743; Pay</span></div>
	</div>
	<?php do_action( 'woocommerce_after_cart_totals' ); ?>
</div>
