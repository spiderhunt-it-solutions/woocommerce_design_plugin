<?php
/**
 * Jabiru catalog product card.
 *
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'jabiru-product-card', $product ); ?>>
	<a class="jabiru-card-image" href="<?php echo esc_url( $product->get_permalink() ); ?>">
		<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $product->is_on_sale() ) : ?><span class="jabiru-sale"><?php esc_html_e( 'Sale', 'woocommerce' ); ?></span><?php endif; ?>
	</a>
	<div class="jabiru-card-copy">
		<a class="jabiru-card-title" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		<div class="jabiru-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
	</div>
	<div class="jabiru-card-actions">
		<?php woocommerce_template_loop_add_to_cart(); ?>
		<?php if ( shortcode_exists( 'yith_wcwl_add_to_wishlist' ) ) : ?>
			<?php
			$jabiru_is_wishlisted = function_exists( 'YITH_WCWL' )
				&& is_callable( array( YITH_WCWL(), 'is_product_in_wishlist' ) )
				&& YITH_WCWL()->is_product_in_wishlist( $product->get_id() );
			?>
			<div class="jabiru-yith-wishlist<?php echo $jabiru_is_wishlisted ? ' is-wishlisted' : ''; ?>" data-product="<?php echo esc_attr( $product->get_id() ); ?>">
				<?php echo do_shortcode( '[yith_wcwl_add_to_wishlist product_id="' . (int) $product->get_id() . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php else : ?>
			<button class="jabiru-wishlist" type="button" data-product="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to wishlist', 'woocommerce' ), $product->get_name() ) ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 5.8a5.5 5.5 0 0 0-7.8 0L12 6.9l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.4a5.5 5.5 0 0 0 0-7.8Z"/></svg></button>
		<?php endif; ?>
	</div>
</li>
