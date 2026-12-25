<?php
/**
 * Title: Direct order box (cash on delivery)
 * Slug: talab-mubasher/cod-order-box
 * Categories: talab-mubasher-conversion
 * Description: A styled section for completing the order. It links to the WooCommerce checkout page automatically and can hold a Checkout block or a cash on delivery form.
 *
 * @package Talab_Mubasher
 */

// Buttons are only printed for WooCommerce pages that exist.
$talab_mubasher_checkout_url = '';
$talab_mubasher_shop_url     = '';

if ( function_exists( 'wc_get_page_id' ) ) {
	if ( wc_get_page_id( 'checkout' ) > 0 ) {
		$talab_mubasher_checkout_url = (string) get_permalink( wc_get_page_id( 'checkout' ) );
	}
	if ( wc_get_page_id( 'shop' ) > 0 ) {
		$talab_mubasher_shop_url = (string) get_permalink( wc_get_page_id( 'shop' ) );
	}
}
?>
<!-- wp:group {"align":"full","anchor":"order-now","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="order-now" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"is-style-bundle-featured tm-cod-form-container","backgroundColor":"base","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group is-style-bundle-featured tm-cod-form-container has-base-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
		<p class="has-text-align-center is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Last step · Cash on delivery', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Complete your details now to confirm the order', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Go straight to the checkout page, or add your preferred cash on delivery form to this section in the Site Editor.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:separator -->
		<hr class="wp-block-separator has-alpha-channel-opacity"/>
		<!-- /wp:separator -->
		<?php if ( '' !== $talab_mubasher_checkout_url || '' !== $talab_mubasher_shop_url ) : ?>
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<?php if ( '' !== $talab_mubasher_checkout_url ) : ?>
			<!-- wp:button {"className":"is-style-cta-pulse"} -->
			<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_checkout_url ); ?>"><?php echo esc_html__( 'Continue to checkout now', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
			<?php endif; ?>
			<?php if ( '' !== $talab_mubasher_shop_url ) : ?>
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_shop_url ); ?>"><?php echo esc_html__( 'Browse all products', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
			<?php endif; ?>
		</div>
		<!-- /wp:buttons -->
		<?php endif; ?>
		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Your details are only used to confirm the shipment and delivery, and there are no hidden fees.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
