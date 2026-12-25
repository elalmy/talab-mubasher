<?php
/**
 * Title: High-converting single product hero
 * Slug: talab-mubasher/hero-single-product
 * Categories: talab-mubasher-conversion, featured
 * Description: The opening section of a single-product landing page, with the product image, before and after prices, a savings badge and a direct order button.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Most ordered this month · Cash on delivery', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'Daily hydration serum with a light plant-based formula', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Absorbs within seconds with no greasy residue. Gives steady hydration all day and suits normal, combination and sensitive skin.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 490', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( 'EGP 690', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'Save EGP 200 (29%)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
			<ul class="wp-block-list is-style-check-list has-small-font-size">
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Free of fragrance and parabens and tested on sensitive skin.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php echo esc_html__( '50 ml glass bottle that lasts 6 to 8 weeks of daily use.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Available in value bundles with free shipping on two pieces or more.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Order now, pay on delivery', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-bundles"><?php echo esc_html__( 'View value bundles', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-skincare.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Daily hydration serum bottle with a gold cap next to its box', 'talab-mubasher' ); ?>" style="border-radius:20px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
