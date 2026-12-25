<?php
/**
 * Title: Full landing page: Electronics and devices
 * Slug: talab-mubasher/page-landing-electronics
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A landing page for an electronics product with a technical specifications table, comparison, customer reviews and a cash on delivery box.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( '12-month replacement warranty · Fast shipping', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'Wireless headphones with active noise cancellation and a 40-hour battery', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Clear sound for calls and daily work, fast USB-C charging, and comfortable ear cushions for long use.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 1,450', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( 'EGP 1,850', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'Save EGP 400', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Order yours now, pay on delivery', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
			<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-electronics.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Black wireless noise-cancelling headphones', 'talab-mubasher' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"talab-mubasher/trust-badges-bar"} /-->

<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Full technical specifications', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:table {"hasFixedLayout":true} -->
	<figure class="wp-block-table"><table class="has-fixed-layout"><tbody><tr><td><strong><?php echo esc_html__( 'Connectivity', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'Bluetooth 5.3 + wired AUX port', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'Battery life', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'Up to 40 hours of continuous playback', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'Fast charging', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( '10 minutes of charging gives 4 hours of use (USB-C)', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'In the box', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'Headphones + charging cable + audio cable + protective case', 'talab-mubasher' ); ?></td></tr></tbody></table></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"talab-mubasher/before-after-comparison"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/whatsapp-reviews"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/faq-cod"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/cod-order-box"} /-->
