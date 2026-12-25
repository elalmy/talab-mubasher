<?php
/**
 * Title: Comparison: ordering from our store vs. alternatives
 * Slug: talab-mubasher/before-after-comparison
 * Categories: talab-mubasher-conversion
 * Description: Two clear columns comparing the benefits of buying from your store with less reliable alternatives.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1040px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Why do customers choose to order from our store?', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-bundle-featured","backgroundColor":"base","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-bundle-featured has-base-background-color has-background" style="border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
				<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'A clear shopping experience', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'When you order directly from our store', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Clear and complete details and specifications printed on the package.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Inspect the order and its packaging before paying the courier.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'A clear written exchange and returns policy with your order invoice.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Shipment follow-up and customer service after delivery.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'Random shopping', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Ordering without a guarantee or inspection', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:list {"textColor":"muted","fontSize":"small"} -->
				<ul class="wp-block-list has-muted-color has-text-color has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Incomplete specifications or quality that does not match the photos.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Sealed shipments that cannot be checked before delivery.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'No clear contact address or written exchange policy.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Hard to reach or follow up after the shipment is received.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
