<?php
/**
 * Title: Order confirmation page (fewer returns)
 * Slug: talab-mubasher/thank-you-cod
 * Categories: talab-mubasher-store
 * Description: An order confirmation pattern that explains the three delivery steps to reduce returns in cash on delivery stores.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"backgroundColor":"surface","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
	<p class="has-text-align-center is-style-badge-soft has-small-font-size"><?php echo esc_html__( '✓ Your order has been placed', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","level":1} -->
	<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Thank you, your order is now being reviewed', 'talab-mubasher' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Please keep your phone available over the next few hours. Our confirmation team will contact you to arrange a suitable delivery time.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:14px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '1. Confirmation call', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'We call you to review the address and quantity and to avoid any delivery delay.', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:14px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '2. Packing and shipping', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'We prepare the shipment and hand it to the delivery company, and you receive a message with the arrival time.', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:14px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size"><strong><?php echo esc_html__( '3. Delivery and payment', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'You check the order in front of the courier and pay in cash on delivery.', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
