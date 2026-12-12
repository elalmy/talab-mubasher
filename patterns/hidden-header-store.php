<?php
/**
 * Title: هيدر المتجر الكامل
 * Slug: talab-mubasher/hidden-header-store
 * Inserter: no
 *
 * @package Talab_Mubasher
 */

$talab_mubasher_cta_url = home_url( '/#order-bundles' );
if ( function_exists( 'wc_get_page_permalink' ) ) {
	$talab_mubasher_shop_url = wc_get_page_permalink( 'shop' );
	if ( is_string( $talab_mubasher_shop_url ) && '' !== $talab_mubasher_shop_url ) {
		$talab_mubasher_cta_url = $talab_mubasher_shop_url;
	}
}
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:group {"backgroundColor":"primary","textColor":"base","className":"is-style-marquee","style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1rem","right":"1rem"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-marquee has-base-color has-primary-background-color has-text-color has-background" style="padding-top:0.55rem;padding-right:1rem;padding-bottom:0.55rem;padding-left:1rem">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'الدفع عند الاستلام في جميع المحافظات', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'شحن مجاني عند طلب قطعتين أو أكثر', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'استبدال واسترجاع خلال 14 يومًا', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'الدفع عند الاستلام في جميع المحافظات', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'شحن مجاني عند طلب قطعتين أو أكثر', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'استبدال واسترجاع خلال 14 يومًا', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tm-header-sticky","backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"0.9rem","bottom":"0.9rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
	<div class="wp-block-group tm-header-sticky has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:0.9rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:0.9rem;padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:site-logo {"width":40,"shouldSyncIcon":true} /-->
				<!-- wp:site-title {"level":0} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:navigation {"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} /-->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1.25rem","right":"1.25rem"}}},"fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_cta_url ); ?>" style="padding-top:0.55rem;padding-right:1.25rem;padding-bottom:0.55rem;padding-left:1.25rem"><?php echo esc_html__( 'تصفّح العروض', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
