<?php
/**
 * Title: Landing page header (distraction-free)
 * Slug: talab-mubasher/hidden-header-landing
 * Inserter: no
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:group {"backgroundColor":"primary","textColor":"base","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1rem","right":"1rem"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-base-color has-primary-background-color has-text-color has-background" style="padding-top:0.5rem;padding-right:1rem;padding-bottom:0.5rem;padding-left:1rem">
		<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
		<p class="has-text-align-center has-small-font-size"><?php echo esc_html__( 'Limited-time offer with cash on delivery and fast shipping', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tm-header-sticky","backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"0.85rem","bottom":"0.85rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
	<div class="wp-block-group tm-header-sticky has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;padding-top:0.85rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:0.85rem;padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:site-logo {"width":38} /-->
				<!-- wp:site-title {"level":0} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1.25rem","right":"1.25rem"}}},"fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#order-now" style="padding-top:0.55rem;padding-right:1.25rem;padding-bottom:0.55rem;padding-left:1.25rem"><?php echo esc_html__( 'Order now', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
