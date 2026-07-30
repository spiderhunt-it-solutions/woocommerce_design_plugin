<?php
/** Custom Jabiru cart layout. @version 10.8.0 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
$shop_url = wc_get_page_permalink( 'shop' );
?>
<div class="jabiru-cart-page">
	<nav class="jabiru-cart-breadcrumb" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'woocommerce' ); ?></a>
		<span aria-hidden="true">›</span>
		<span><?php esc_html_e( 'Cart', 'woocommerce' ); ?></span>
	</nav>
	<div class="jabiru-checkout-steps" aria-label="Checkout progress">
		<span class="is-active"><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.5L21 7H7M10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg></i><?php esc_html_e( 'Cart', 'woocommerce' ); ?></span>
		<b aria-hidden="true">&longrightarrow;</b>
		<span><i aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></i><?php esc_html_e( 'Checkout', 'woocommerce' ); ?></span>
		<b aria-hidden="true">&longrightarrow;</b>
		<span><i aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg></i><?php esc_html_e( 'Payment', 'jabiru-cart' ); ?></span>
	</div>

	<div class="jabiru-cart-layout">
		<div class="jabiru-cart-main">
			<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
				<?php do_action( 'woocommerce_before_cart_table' ); ?>
				<div class="jabiru-cart-table">
					<div class="jabiru-cart-head" aria-hidden="true">
						<span><?php esc_html_e( 'Product', 'woocommerce' ); ?></span>
						<span><?php esc_html_e( 'Price', 'woocommerce' ); ?></span>
						<span><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></span>
						<span><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
						<span></span>
					</div>
					<?php do_action( 'woocommerce_before_cart_contents' ); ?>
					<?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
						$product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
						$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
						if ( ! $product instanceof WC_Product || ! $product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
							continue;
						}
						$name = apply_filters( 'woocommerce_cart_item_name', $product->get_name(), $cart_item, $cart_item_key );
						$url  = apply_filters( 'woocommerce_cart_item_permalink', $product->is_visible() ? $product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
						$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
					?>
					<div class="jabiru-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
						<div class="jabiru-product">
							<?php if ( $url ) : ?><a class="jabiru-product-image" href="<?php echo esc_url( $url ); ?>"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a><?php else : ?><span class="jabiru-product-image"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php endif; ?>
							<div class="jabiru-product-copy">
								<?php echo $url ? wp_kses_post( sprintf( '<a class="jabiru-product-name" href="%s">%s</a>', esc_url( $url ), $name ) ) : '<span class="jabiru-product-name">' . wp_kses_post( $name ) . '</span>'; ?>
								<?php if ( $product->get_sku() ) : ?><div class="jabiru-product-sku"><?php esc_html_e( 'Part No:', 'woocommerce' ); ?> <?php echo esc_html( $product->get_sku() ); ?></div><?php endif; ?>
								<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php if ( $product->is_in_stock() ) : ?><div class="jabiru-stock"><i></i><?php esc_html_e( 'In Stock', 'woocommerce' ); ?></div><?php endif; ?>
								<?php do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key ); ?>
							</div>
						</div>
						<div class="jabiru-price" data-title="<?php esc_attr_e( 'Price', 'woocommerce' ); ?>"><?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jabiru-quantity" data-title="<?php esc_attr_e( 'Quantity', 'woocommerce' ); ?>">
							<?php
							$max = $product->is_sold_individually() ? 1 : $product->get_max_purchase_quantity();
							echo woocommerce_quantity_input( array( 'input_name' => "cart[{$cart_item_key}][qty]", 'input_value' => $cart_item['quantity'], 'min_value' => $product->is_sold_individually() ? 1 : 0, 'max_value' => $max, 'product_name' => $name ), $product, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
						<div class="jabiru-subtotal" data-title="<?php esc_attr_e( 'Total', 'woocommerce' ); ?>"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jabiru-remove"><?php echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf( '<a role="button" href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/></svg></a>', esc_url( wc_get_cart_remove_url( $cart_item_key ) ), esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $name ) ) ), esc_attr( $product_id ), esc_attr( $product->get_sku() ) ), $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
					<?php do_action( 'woocommerce_after_cart_item', $cart_item, $cart_item_key ); ?>
					<?php endforeach; ?>
					<?php do_action( 'woocommerce_cart_contents' ); ?>
					<?php do_action( 'woocommerce_after_cart_contents' ); ?>
				</div>
				<div class="jabiru-cart-actions">
					<?php if ( wc_coupons_enabled() ) : ?><div class="coupon"><label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'Coupon:', 'woocommerce' ); ?></label><input type="text" name="coupon_code" id="coupon_code" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>"><button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'Apply coupon', 'woocommerce' ); ?></button></div><?php endif; ?>
					<a class="jabiru-continue" href="<?php echo esc_url( $shop_url ); ?>"><span aria-hidden="true">&larr;</span><?php esc_html_e( 'Continue Shopping', 'woocommerce' ); ?></a>
					<button type="submit" class="button jabiru-update-cart" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'woocommerce' ); ?><span class="jabiru-refresh" aria-hidden="true">&#8635;</span></button>
					<?php do_action( 'woocommerce_cart_actions' ); wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
				</div>
				<?php do_action( 'woocommerce_after_cart_table' ); ?>
			</form>
			<div class="jabiru-cart-footer">
				<button class="jabiru-clear-cart" type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/></svg><?php esc_html_e( 'Clear Cart', 'woocommerce' ); ?></button>
			</div>
		</div>
		<div class="cart-collaterals"><?php do_action( 'woocommerce_cart_collaterals' ); ?></div>
	</div>
</div>
<?php do_action( 'woocommerce_after_cart' ); ?>
