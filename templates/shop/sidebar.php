<?php
/** Jabiru catalog filters. */
defined( 'ABSPATH' ) || exit;

global $wpdb;
$categories = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0 ) );
$max_price  = (int) ceil( (float) $wpdb->get_var( "SELECT MAX(CAST(meta_value AS DECIMAL(10,2))) FROM {$wpdb->postmeta} WHERE meta_key = '_price'" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.PreparedSQL.NotPrepared
$max_price  = max( 100, $max_price );
$min_value  = isset( $_GET['min_price'] ) ? max( 0, (int) $_GET['min_price'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$max_value  = isset( $_GET['max_price'] ) ? min( $max_price, (int) $_GET['max_price'] ) : $max_price; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$stock_now  = isset( $_GET['stock_status'] ) ? sanitize_key( wp_unslash( $_GET['stock_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$brand_tax  = '';
foreach ( array( 'product_brand', 'pwb-brand', 'yith_product_brand' ) as $candidate ) {
	if ( taxonomy_exists( $candidate ) ) {
		$brand_tax = $candidate;
		break;
	}
}
$brand_terms = $brand_tax ? get_terms( array( 'taxonomy' => $brand_tax, 'hide_empty' => true ) ) : array();
$base_url = is_shop() ? wc_get_page_permalink( 'shop' ) : get_term_link( get_queried_object() );
?>
<aside class="jabiru-shop-sidebar">
	<section class="jabiru-filter">
		<h2><?php esc_html_e( 'Categories', 'woocommerce' ); ?><i></i></h2>
		<ul>
			<?php foreach ( $categories as $category ) : ?>
				<li><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><span>›</span><?php echo esc_html( $category->name ); ?><small>(<?php echo esc_html( $category->count ); ?>)</small></a></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="jabiru-filter jabiru-price-filter">
		<h2><?php esc_html_e( 'Price Range', 'woocommerce' ); ?><i></i></h2>
		<form method="get">
			<div class="jabiru-range">
				<input type="range" min="0" max="<?php echo esc_attr( $max_price ); ?>" value="<?php echo esc_attr( $min_value ); ?>" data-range="min">
				<input type="range" min="0" max="<?php echo esc_attr( $max_price ); ?>" value="<?php echo esc_attr( $max_value ); ?>" data-range="max">
			</div>
			<div class="jabiru-range-values"><span><?php echo wp_kses_post( wc_price( $min_value ) ); ?></span><span><?php echo wp_kses_post( wc_price( $max_value ) ); ?>+</span></div>
			<input type="hidden" name="min_price" value="<?php echo esc_attr( $min_value ); ?>">
			<input type="hidden" name="max_price" value="<?php echo esc_attr( $max_value ); ?>">
			<button type="submit"><?php esc_html_e( 'Apply', 'woocommerce' ); ?></button>
		</form>
	</section>

	<section class="jabiru-filter">
		<h2><?php esc_html_e( 'Availability', 'woocommerce' ); ?><i></i></h2>
		<?php foreach ( array( 'instock' => __( 'In Stock', 'woocommerce' ), 'outofstock' => __( 'Out of Stock', 'woocommerce' ), 'onbackorder' => __( 'On Backorder', 'woocommerce' ) ) as $status => $label ) : ?>
			<a class="jabiru-check-filter <?php echo $status === $stock_now ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'stock_status', $status, $base_url ) ); ?>"><b></b><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</section>

	<?php if ( ! empty( $brand_terms ) && ! is_wp_error( $brand_terms ) ) : ?>
		<section class="jabiru-filter">
			<h2><?php esc_html_e( 'Brand', 'woocommerce' ); ?><i></i></h2>
			<?php foreach ( $brand_terms as $brand ) : ?><a class="jabiru-check-filter" href="<?php echo esc_url( get_term_link( $brand ) ); ?>"><b></b><?php echo esc_html( $brand->name ); ?> <small>(<?php echo esc_html( $brand->count ); ?>)</small></a><?php endforeach; ?>
		</section>
	<?php endif; ?>

	<a class="jabiru-clear-filters" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Clear All Filters', 'jabiru-cart' ); ?><span>↻</span></a>
</aside>
