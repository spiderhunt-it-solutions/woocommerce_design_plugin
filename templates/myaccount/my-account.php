<?php
/**
 * Jabiru My Account shell.
 *
 * @version 3.5.0
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="jabiru-account-shell">
	<?php do_action( 'woocommerce_account_navigation' ); ?>
	<div class="woocommerce-MyAccount-content">
		<?php if ( ! wc_is_current_account_menu_item( 'dashboard' ) ) : ?>
			<?php
			$account_items = wc_get_account_menu_items();
			$active_title  = __( 'My Account', 'woocommerce' );
			foreach ( $account_items as $endpoint => $label ) {
				if ( wc_is_current_account_menu_item( $endpoint ) ) {
					$active_title = $label;
					break;
				}
			}
			?>
			<header class="jabiru-endpoint-heading">
				<span><?php esc_html_e( 'My Account', 'woocommerce' ); ?></span>
				<h2><?php echo esc_html( $active_title ); ?></h2>
				<p><?php esc_html_e( 'View and manage your account information securely.', 'jabiru-cart' ); ?></p>
			</header>
		<?php endif; ?>
		<?php do_action( 'woocommerce_account_content' ); ?>
	</div>
</div>
