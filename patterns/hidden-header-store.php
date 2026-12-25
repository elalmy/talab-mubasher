<?php
/**
 * Title: Full store header
 * Slug: talab-mubasher/hidden-header-store
 * Inserter: no
 *
 * @package Talab_Mubasher
 */

// The button links to the WooCommerce shop page, so it is only shown when that page exists.
$talab_mubasher_cta_url = '';
if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
	$talab_mubasher_shop_url = get_permalink( wc_get_page_id( 'shop' ) );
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
				<p class="has-small-font-size"><?php echo esc_html__( 'Cash on delivery nationwide', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'Free shipping when you order two pieces or more', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'Exchanges and returns within 14 days', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'Cash on delivery nationwide', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'Free shipping when you order two pieces or more', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">•</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( 'Exchanges and returns within 14 days', 'talab-mubasher' ); ?></p>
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

	<!-- wp:group {"className":"tm-header-sticky","backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"0.9rem","bottom":"0.9rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
	<div class="wp-block-group tm-header-sticky has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;padding-top:0.9rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:0.9rem;padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:site-logo {"width":40,"shouldSyncIcon":true} /-->
				<!-- wp:site-title {"level":0} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:navigation {"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} /-->

			<?php if ( '' !== $talab_mubasher_cta_url ) : ?>
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1.25rem","right":"1.25rem"}}},"fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_mubasher_cta_url ); ?>" style="padding-top:0.55rem;padding-right:1.25rem;padding-bottom:0.55rem;padding-left:1.25rem"><?php echo esc_html__( 'Browse offers', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
