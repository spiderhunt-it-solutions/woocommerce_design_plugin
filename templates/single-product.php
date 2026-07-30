<?php
/**
 * Jabiru single product layout.
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/*
 * This plugin replaces the theme's normal single-product template, so
 * Elementor does not get its usual opportunity to render the Theme Builder
 * "Single Product" location. Invoke that location here so Elementor display
 * conditions (for example: Include > Products) are respected.
 *
 * The matched Elementor template should contain the hero/content intended to
 * appear above the custom Jabiru product layout rendered below.
 */
if ( function_exists( 'elementor_theme_do_location' ) ) {
	elementor_theme_do_location( 'single' );

	/*
	 * Elementor may advance the main query while rendering the matched
	 * Single Product template. Restore and rewind it so the custom Jabiru
	 * product layout below can render the same product afterwards.
	 */
	wp_reset_postdata();
	rewind_posts();
}

while ( have_posts() ) :
	the_post();
	global $product;

	if ( ! $product instanceof WC_Product ) {
		continue;
	}

	$product_id = $product->get_id();

	/*
	 * Disabled: this custom single-product template previously loaded the most
	 * recently modified Elementor Product Archive template and rendered it as
	 * the hero on every individual product page. That linked the Shop/Product
	 * Category hero to single products and bypassed Elementor conditions.
	 *
	 * Use an Elementor Theme Builder Single Product template and its display
	 * conditions when an independent single-product hero is required.
	 */

	$gallery_ids = array_values( array_unique( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) ) );
	$main_id     = ! empty( $gallery_ids ) ? $gallery_ids[0] : 0;
	$categories  = get_the_terms( $product_id, 'product_cat' );
	$category    = is_array( $categories ) && ! empty( $categories ) ? reset( $categories ) : false;
	$related_ids = wc_get_related_products( $product_id, 4 );
	if ( count( $related_ids ) < 4 ) {
		$fallback_ids = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 8,
				'return'  => 'ids',
				'exclude' => array_merge( array( $product_id ), $related_ids ),
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);
		$related_ids = array_slice( array_values( array_unique( array_merge( $related_ids, $fallback_ids ) ) ), 0, 4 );
	}
	$stock_html  = wc_get_stock_html( $product );
	$has_visible_attributes = false;
	foreach ( $product->get_attributes() as $product_attribute ) {
		if ( is_a( $product_attribute, 'WC_Product_Attribute' ) && $product_attribute->get_visible() ) {
			$has_visible_attributes = true;
			break;
		}
	}
	$has_product_dimensions = (bool) apply_filters(
		'wc_product_enable_dimensions_display',
		$product->has_weight() || $product->has_dimensions()
	);
	$has_additional_info = $has_visible_attributes || $has_product_dimensions;
	$is_wishlisted = function_exists( 'YITH_WCWL' )
		&& is_callable( array( YITH_WCWL(), 'is_product_in_wishlist' ) )
		&& YITH_WCWL()->is_product_in_wishlist( $product_id );
	?>
	<main class="jabiru-pdp">
		<nav class="jabiru-pdp-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'woocommerce' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'woocommerce' ); ?></a><i>›</i>
			<?php if ( $category ) : ?>
				<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a><i>›</i>
			<?php endif; ?>
			<strong><?php echo esc_html( $product->get_name() ); ?></strong>
		</nav>

		<section class="jabiru-pdp-main">
			<div class="jabiru-pdp-gallery">
				<div class="jabiru-pdp-thumbs">
					<?php foreach ( $gallery_ids as $index => $image_id ) : ?>
						<button type="button" class="<?php echo 0 === $index ? 'is-active' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>">
							<?php echo wp_get_attachment_image( $image_id, 'woocommerce_gallery_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="jabiru-pdp-main-image">
					<?php if ( $main_id ) : ?>
						<img src="<?php echo esc_url( wp_get_attachment_image_url( $main_id, 'full' ) ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
					<?php else : ?>
						<?php echo wc_placeholder_img( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<button type="button" class="jabiru-pdp-zoom" aria-label="<?php esc_attr_e( 'Zoom product image', 'woocommerce' ); ?>">⌕</button>
				</div>
			</div>

			<div class="jabiru-pdp-summary">
				<button class="jabiru-pdp-floating-wishlist jabiru-wishlist-toggle<?php echo $is_wishlisted ? ' is-active' : ''; ?>" type="button" data-product="<?php echo esc_attr( $product_id ); ?>" aria-label="<?php esc_attr_e( 'Toggle wishlist', 'jabiru-cart' ); ?>">♡</button>
				<?php if ( $category ) : ?><a class="jabiru-pdp-badge" href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a><?php endif; ?>
				<h1><?php echo esc_html( $product->get_name() ); ?></h1>
				<?php if ( $category ) : ?><p class="jabiru-pdp-brand"><?php esc_html_e( 'Brand:', 'woocommerce' ); ?> <strong><?php echo esc_html( $category->name ); ?></strong></p><?php endif; ?>
				<div class="jabiru-pdp-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<div class="jabiru-pdp-stock"><?php echo wp_kses_post( $stock_html ); ?><small><?php esc_html_e( 'Ships within 1–2 business days', 'jabiru-cart' ); ?></small></div>

				<div class="jabiru-pdp-cart"><?php woocommerce_template_single_add_to_cart(); ?></div>

				<div class="jabiru-pdp-benefits">
					<span><b aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 4.5 2.8 8.6 7 10 4.2-1.4 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-5"/></svg></b><?php esc_html_e( '100% Secure Checkout', 'jabiru-cart' ); ?></span>
					<span><b aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/><path d="M5 9h6M5 12h4"/></svg></b><?php esc_html_e( 'Fast & Reliable Delivery', 'jabiru-cart' ); ?></span>
					<span><b aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 12h3v6H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 1-2ZM20 12h-3v6h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-1-2ZM17 18c0 2-2 3-5 3"/></svg></b><?php esc_html_e( 'Dedicated Support', 'jabiru-cart' ); ?></span>
				</div>
				<div class="jabiru-pdp-share">
					<strong><?php esc_html_e( 'Share this product', 'jabiru-cart' ); ?></strong>
					<div>
						<a class="is-whatsapp" href="https://wa.me/?text=<?php echo rawurlencode( $product->get_name() . ' ' . get_permalink() ); ?>" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
						<a class="is-facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
						<a class="is-x" href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" aria-label="X"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.451-6.231Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/></svg></a>
						<a class="is-pinterest" href="https://pinterest.com/pin/create/button/?url=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" aria-label="Pinterest"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a>
						<a class="is-email" href="mailto:?subject=<?php echo rawurlencode( $product->get_name() ); ?>&body=<?php echo rawurlencode( get_permalink() ); ?>" aria-label="Email"><i class="fas fa-envelope" aria-hidden="true"></i></a>
					</div>
				</div>
			</div>
		</section>

		<section class="jabiru-pdp-tabs">
			<div class="jabiru-pdp-tab-buttons" role="tablist">
				<button class="is-active" type="button" data-tab="description"><?php esc_html_e( 'Description', 'woocommerce' ); ?></button>
				<?php if ( $has_additional_info ) : ?>
					<button type="button" data-tab="additional"><?php esc_html_e( 'Additional information', 'woocommerce' ); ?></button>
				<?php endif; ?>
				<button type="button" data-tab="reviews"><?php printf( esc_html__( 'Reviews (%d)', 'woocommerce' ), (int) $product->get_review_count() ); ?></button>
			</div>
			<div class="jabiru-pdp-panel is-active" data-panel="description"><?php the_content(); ?></div>
			<?php if ( $has_additional_info ) : ?>
				<div class="jabiru-pdp-panel" data-panel="additional"><?php wc_display_product_attributes( $product ); ?></div>
			<?php endif; ?>
			<div class="jabiru-pdp-panel" data-panel="reviews"><?php comments_template(); ?></div>
		</section>

		<?php if ( ! empty( $related_ids ) ) : ?>
			<section class="jabiru-pdp-related">
				<h2><?php esc_html_e( 'Related products', 'woocommerce' ); ?></h2>
				<div class="jabiru-pdp-related-grid">
					<?php foreach ( $related_ids as $related_id ) : $related = wc_get_product( $related_id ); ?>
						<?php if ( ! $related || ! $related->is_visible() ) continue; ?>
						<?php
						$related_wishlisted = function_exists( 'YITH_WCWL' )
							&& is_callable( array( YITH_WCWL(), 'is_product_in_wishlist' ) )
							&& YITH_WCWL()->is_product_in_wishlist( $related_id );
						?>
						<article>
							<a class="jabiru-related-image" href="<?php echo esc_url( $related->get_permalink() ); ?>"><?php echo $related->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<a class="jabiru-related-title" href="<?php echo esc_url( $related->get_permalink() ); ?>"><?php echo esc_html( $related->get_name() ); ?></a>
							<div class="jabiru-related-price"><?php echo wp_kses_post( $related->get_price_html() ); ?></div>
							<div class="jabiru-related-actions">
								<a class="button jabiru-related-add-cart" href="<?php echo esc_url( $related->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $related_id ); ?>" data-product-type="<?php echo esc_attr( $related->get_type() ); ?>"><?php esc_html_e( 'Add to cart', 'woocommerce' ); ?></a>
								<button class="jabiru-related-wishlist jabiru-wishlist-toggle<?php echo $related_wishlisted ? ' is-active' : ''; ?>" type="button" data-product="<?php echo esc_attr( $related_id ); ?>" aria-label="<?php esc_attr_e( 'Toggle wishlist', 'jabiru-cart' ); ?>">♡</button>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer( 'shop' );
