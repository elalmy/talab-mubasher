<?php
/**
 * Title: هيدر صفحة إتمام الطلب
 * Slug: talab-mubasher/hidden-header-checkout
 * Inserter: no
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1080px"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:1rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:1rem;padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":36} /-->
			<!-- wp:site-title {"level":0} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
		<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'إتمام الطلب المباشر · الدفع عند الاستلام', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
