<?php
/**
 * Jabiru My Account navigation.
 *
 * @version 9.3.0
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_navigation' );

$icons = array(
	'dashboard'       => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 5V3m8 2V3M4 10h16"/>',
	'orders'          => '<path d="M6 7h12l1 14H5L6 7Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
	'downloads'       => '<path d="M12 3v12m0 0 5-5m-5 5-5-5M5 20h14"/>',
	'edit-address'    => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
	'edit-account'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
	'customer-logout' => '<path d="M14 8V5H4v14h10v-3m-3-4h10m-3-3 3 3-3 3"/>',
);
?>
<div class="jabiru-account-sidebar">
	<nav class="woocommerce-MyAccount-navigation" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
		<ul>
			<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
				<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
					<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>>
						<svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icons[ $endpoint ] ?? $icons['dashboard']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
						<span><?php echo esc_html( $label ); ?></span>
						<i aria-hidden="true">›</i>
						<svg class="jabiru-nav-plane" viewBox="0 0 90 48" aria-hidden="true"><path d="m8 30 28 1 28-18c4-3 12-4 15-1 2 2 0 5-4 8L58 32l17 7-4 4-25-5-12 8-6-1 7-9-20-2-7-4Z"/><path d="m41 27-13-15 7-1 18 10Z"/></svg>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<aside class="jabiru-account-help">
		<div>
			<strong><?php esc_html_e( 'Need help?', 'jabiru-cart' ); ?></strong>
			<p><?php esc_html_e( 'Our team is here to help with any questions.', 'jabiru-cart' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>"><?php esc_html_e( 'Contact Support', 'jabiru-cart' ); ?> <span aria-hidden="true">›</span></a>
		</div>
		<span class="jabiru-help-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14H2v5h4v-7H4m16 2h2v5h-4v-7h2m-2 8c-1 1-2 1-4 1"/></svg></span>
	</aside>
</div>
<?php do_action( 'woocommerce_after_account_navigation' ); ?>
