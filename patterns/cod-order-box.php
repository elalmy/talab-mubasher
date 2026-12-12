<?php
/**
 * Title: صندوق الطلب المباشر (الدفع عند الاستلام)
 * Slug: talab-mubasher/cod-order-box
 * Categories: talab-mubasher-conversion
 * Description: قسم منسّق لإتمام الطلب؛ يربط تلقائيًا بصفحة الدفع في WooCommerce ويمكن وضع بلوك Checkout أو نموذج الدفع عند الاستلام بداخله.
 *
 * @package Talab_Mubasher
 */

$talab_mubasher_checkout_url = home_url( '/checkout/' );
$talab_mubasher_shop_url     = '';

if ( function_exists( 'wc_get_checkout_url' ) ) {
	$talab_mubasher_wc_checkout = wc_get_checkout_url();
	if ( is_string( $talab_mubasher_wc_checkout ) && '' !== $talab_mubasher_wc_checkout ) {
		$talab_mubasher_checkout_url = $talab_mubasher_wc_checkout;
	}
}

if ( function_exists( 'wc_get_page_permalink' ) ) {
	$talab_mubasher_wc_shop = wc_get_page_permalink( 'shop' );
	if ( is_string( $talab_mubasher_wc_shop ) && '' !== $talab_mubasher_wc_shop ) {
		$talab_mubasher_shop_url = $talab_mubasher_wc_shop;
	}
}
?>
<!-- wp:group {"align":"full","anchor":"order-now","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="order-now" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"is-style-bundle-featured tm-cod-form-container","backgroundColor":"base","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group is-style-bundle-featured tm-cod-form-container has-base-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
		<p class="has-text-align-center is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'الخطوة الأخيرة · الدفع عند الاستلام', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'أكمل بياناتك الآن لتأكيد الطلب', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'انتقل مباشرة إلى صفحة إتمام الطلب، أو أدرج نموذج الدفع عند الاستلام المفضّل لديك داخل هذا القسم من محرر الموقع.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:separator -->
		<hr class="wp-block-separator has-alpha-channel-opacity"/>
		<!-- /wp:separator -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-cta-pulse"} -->
			<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_checkout_url ); ?>"><?php echo esc_html__( 'الانتقال لإتمام الطلب الآن', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
			<?php if ( '' !== $talab_mubasher_shop_url ) : ?>
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_shop_url ); ?>"><?php echo esc_html__( 'تصفّح جميع المنتجات', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
			<?php endif; ?>
		</div>
		<!-- /wp:buttons -->
		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'تُستخدم بياناتك فقط لتأكيد الشحنة والتوصيل، ولا توجد أي رسوم إضافية مخفية.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
