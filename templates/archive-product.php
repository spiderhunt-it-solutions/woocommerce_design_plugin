<?php
/**
 * Jabiru product archive.
 *
 * @version 8.6.0
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/*
 * Let Elementor Theme Builder choose the Product Archive template through
 * its display conditions. The previous implementation forced the first
 * container of the assigned Shop page onto every product archive.
 *
 * Keep the matched Elementor archive template limited to the hero/content
 * that should appear above the custom Jabiru catalogue rendered below.
 */
if ( function_exists( 'elementor_theme_do_location' ) ) {
	elementor_theme_do_location( 'archive' );
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
do_action( 'woocommerce_before_main_content' );

$title = woocommerce_page_title( false );
?>
<main class="jabiru-shop-page">


	<header class="jabiru-shop-heading">
		<div>
			<h1><?php echo is_shop() && ! is_search() ? 'Everything Aircraft Needs.' : esc_html( $title ); ?></h1>
			<?php woocommerce_result_count(); ?>
		</div>
		<?php woocommerce_catalog_ordering(); ?>
	</header>

	<?php if ( woocommerce_product_loop() ) : ?>
		<?php jabiru_remove_duplicate_wishlist_notices(); ?>
		<?php woocommerce_output_all_notices(); ?>
		<div class="jabiru-shop-layout">
			<section class="jabiru-products" aria-label="<?php esc_attr_e( 'Products', 'woocommerce' ); ?>">
				<?php woocommerce_product_loop_start(); ?>
				<?php
				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						wc_get_template( 'content-product.php' );
					}
				}
				?>
				<?php woocommerce_product_loop_end(); ?>
				<?php woocommerce_pagination(); ?>
			</section>
		</div>
	<?php else : ?>
		<?php do_action( 'woocommerce_no_products_found' ); ?>
	<?php endif; ?>
</main>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
