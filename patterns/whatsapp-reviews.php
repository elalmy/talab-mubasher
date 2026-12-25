<?php
/**
 * Title: Customer reviews and WhatsApp messages
 * Slug: talab-mubasher/whatsapp-reviews
 * Categories: talab-mubasher-conversion, featured
 * Description: A customer reviews section styled like WhatsApp messages and confirmed purchases (replace with real reviews from your store).
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","anchor":"customer-reviews","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="customer-reviews" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
		<p class="has-text-align-center is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Customer experiences after delivery', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'What customers say after receiving their order', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Sample customer reviews. Replace them with real reviews and messages from your customers before publishing.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-wa-review","backgroundColor":"surface","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-wa-review has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><span aria-hidden="true"><strong>★★★★★</strong></span><span class="screen-reader-text"><?php echo esc_html__( 'Rated 5 out of 5 stars', 'talab-mubasher' ); ?></span></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( '“The order arrived within two days and was packed very well. The texture is light and leaves no shine, so I ordered the two-bottle bundle.”', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '[Customer name · City]', 'talab-mubasher' ); ?></strong> · <?php echo esc_html__( 'Sample customer review', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-wa-review","backgroundColor":"surface","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-wa-review has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><span aria-hidden="true"><strong>★★★★★</strong></span><span class="screen-reader-text"><?php echo esc_html__( 'Rated 5 out of 5 stars', 'talab-mubasher' ); ?></span></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( '“The best part was that they kept to the call and delivery times, and the shipment matched the specifications on the page.”', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '[Customer name · Town]', 'talab-mubasher' ); ?></strong> · <?php echo esc_html__( 'Sample customer review', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-wa-review","backgroundColor":"surface","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-wa-review has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><span aria-hidden="true"><strong>★★★★★</strong></span><span class="screen-reader-text"><?php echo esc_html__( 'Rated 5 out of 5 stars', 'talab-mubasher' ); ?></span></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html__( '“I started with one bottle to try it, and two weeks later I ordered the three-bottle bundle for the family. The follow-up is clear and the product quality is consistent.”', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '[Customer name · City]', 'talab-mubasher' ); ?></strong> · <?php echo esc_html__( 'Sample customer review', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
