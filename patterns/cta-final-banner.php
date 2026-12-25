<?php
/**
 * Title: Final call to action banner
 * Slug: talab-mubasher/cta-final-banner
 * Categories: talab-mubasher-conversion
 * Description: A dark, high-contrast closing section that reminds visitors of the offer before the footer.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1140px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"backgroundColor":"contrast","textColor":"base","style":{"border":{"radius":"22px"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
	<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:22px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"textAlign":"center","level":2,"textColor":"base"} -->
		<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color"><?php echo esc_html__( 'Reserve your bundle today and pay on delivery', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"base","fontSize":"small"} -->
		<p class="has-text-align-center has-base-color has-text-color has-small-font-size"><?php echo esc_html__( 'Fast nationwide delivery · Free shipping on the two-bottle bundle · Exchange within 14 days.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-cta-pulse"} -->
			<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Complete your order now', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
