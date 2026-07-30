<?php
/**
 * Jabiru My Account dashboard.
 *
 * @version 4.4.0
 */
defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();
$current_user = wp_get_current_user();
$customer_name = trim( (string) $current_user->first_name );
if ( '' === $customer_name ) {
	$customer_name = $current_user->display_name;
}
$orders      = wc_get_orders( array( 'customer_id' => $customer_id, 'limit' => 1, 'paginate' => true, 'return' => 'ids' ) );
$order_count = isset( $orders->total ) ? (int) $orders->total : 0;
$downloads   = function_exists( 'wc_get_customer_available_downloads' ) ? wc_get_customer_available_downloads( $customer_id ) : array();
$address_count = 0;
foreach ( array( 'billing', 'shipping' ) as $address_type ) {
	if ( get_user_meta( $customer_id, $address_type . '_address_1', true ) ) {
		$address_count++;
	}
}

$wishlist_count = 0;
if ( function_exists( 'YITH_WCWL' ) && is_object( YITH_WCWL() ) && method_exists( YITH_WCWL(), 'count_products' ) ) {
	$wishlist_count = (int) YITH_WCWL()->count_products();
} elseif ( function_exists( 'tinv_get_count_products' ) ) {
	$wishlist_count = (int) tinv_get_count_products();
}
$wishlist_page = get_page_by_path( 'wishlist' );
$wishlist_url  = $wishlist_page ? get_permalink( $wishlist_page ) : home_url( '/wishlist/' );
$shop_url      = wc_get_page_permalink( 'shop' );

$card_icon = static function ( $type ) {
	$paths = array(
		'orders'    => '<path d="M6 7h12l1 14H5L6 7Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'downloads' => '<path d="M12 3v12m0 0 5-5m-5 5-5-5M5 20h14"/>',
		'addresses' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
		'wishlist'  => '<path d="M20.8 5.8a5.5 5.5 0 0 0-7.8 0L12 6.9l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.4a5.5 5.5 0 0 0 0-7.8Z"/>',
		'account'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'plane'     => '<path d="m3 14 8 1 8-10c1-1 3-2 4-1 1 1 0 2-1 3l-7 8 6 2-2 2-7-2-4 4-2-1 2-4-5-1Z"/>',
		'support'   => '<path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14H2v5h4v-7H4m16 2h2v5h-4v-7h2m-2 8c-1 1-2 1-4 1"/>',
	);
	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ( $paths[ $type ] ?? $paths['account'] ) . '</svg>';
};
?>
<div class="jabiru-account-dashboard">
	<section class="jabiru-account-welcome">
		<span class="jabiru-account-avatar"><?php echo get_avatar( $customer_id, 72, '', '', array( 'class' => 'jabiru-avatar-image' ) ); ?></span>
		<div>
			<h2><?php echo esc_html( sprintf( __( 'Hello %s', 'woocommerce' ), $customer_name ) ); ?></h2>
			<p><?php printf( wp_kses( __( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a>, and edit your password and <a href="%3$s">account details</a>.', 'woocommerce' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( wc_get_endpoint_url( 'orders' ) ), esc_url( wc_get_endpoint_url( 'edit-address' ) ), esc_url( wc_get_endpoint_url( 'edit-account' ) ) ); ?></p>
		</div>
	</section>

	<div class="jabiru-account-stats">
		<a class="jabiru-stat orders" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><span class="jabiru-stat-top"><i><?php echo $card_icon( 'orders' ); // phpcs:ignore ?></i><b><?php echo esc_html( $order_count ); ?><small><?php esc_html_e( 'Orders', 'woocommerce' ); ?></small></b></span><span><?php esc_html_e( 'View all orders', 'jabiru-cart' ); ?> <em>›</em></span></a>
		<a class="jabiru-stat downloads" href="<?php echo esc_url( wc_get_endpoint_url( 'downloads' ) ); ?>"><span class="jabiru-stat-top"><i><?php echo $card_icon( 'downloads' ); // phpcs:ignore ?></i><b><?php echo esc_html( count( $downloads ) ); ?><small><?php esc_html_e( 'Downloads', 'woocommerce' ); ?></small></b></span><span><?php esc_html_e( 'View all downloads', 'jabiru-cart' ); ?> <em>›</em></span></a>
		<a class="jabiru-stat addresses" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>"><span class="jabiru-stat-top"><i><?php echo $card_icon( 'addresses' ); // phpcs:ignore ?></i><b><?php echo esc_html( $address_count ); ?><small><?php esc_html_e( 'Saved Addresses', 'jabiru-cart' ); ?></small></b></span><span><?php esc_html_e( 'Manage addresses', 'jabiru-cart' ); ?> <em>›</em></span></a>
		<a class="jabiru-stat wishlist" href="<?php echo esc_url( $wishlist_url ); ?>"><span class="jabiru-stat-top"><i><?php echo $card_icon( 'wishlist' ); // phpcs:ignore ?></i><b><?php echo esc_html( $wishlist_count ); ?><small><?php esc_html_e( 'Wishlist Items', 'jabiru-cart' ); ?></small></b></span><span><?php esc_html_e( 'View wishlist', 'jabiru-cart' ); ?> <em>›</em></span></a>
	</div>

	<section class="jabiru-quick-actions">
		<h2><?php esc_html_e( 'Quick Actions', 'jabiru-cart' ); ?></h2>
		<div>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php echo $card_icon( 'orders' ); // phpcs:ignore ?><strong><?php esc_html_e( 'View Orders', 'jabiru-cart' ); ?></strong></a>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>"><?php echo $card_icon( 'account' ); // phpcs:ignore ?><strong><?php esc_html_e( 'Edit Account', 'jabiru-cart' ); ?></strong></a>
			<a href="<?php echo esc_url( $shop_url ); ?>"><?php echo $card_icon( 'plane' ); // phpcs:ignore ?><strong><?php esc_html_e( 'Continue Shopping', 'jabiru-cart' ); ?></strong></a>
			<a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>"><?php echo $card_icon( 'support' ); // phpcs:ignore ?><strong><?php esc_html_e( 'Contact Support', 'jabiru-cart' ); ?></strong></a>
		</div>
	</section>
</div>
<?php
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
