<?php
/**
 * Title: Advertorial page (pre-sell)
 * Slug: talab-mubasher/page-advertorial-presell
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page, post
 * Viewport width: 960
 * Description: A ready-made advertorial for social media campaigns that presents the problem and the solution and leads visitors to the order page.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"textColor":"primary-dark","fontSize":"small"} -->
	<p class="has-primary-dark-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'Report and hands-on review · 3 minute read', 'talab-mubasher' ); ?></strong></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php echo esc_html__( 'Why do some moisturizers fall short of expectations, and what is the practical alternative today?', 'talab-mubasher' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php echo esc_html__( 'A short look at why dryness keeps coming back despite using several products, and how a simpler daily routine helps you get better results at a lower cost.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"16px"}}} -->
	<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-skincare.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Plant-based daily hydration serum bottle', 'talab-mubasher' ); ?>" style="border-radius:16px"/></figure>
	<!-- /wp:image -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( '1. Where does the problem really start?', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Many people buy several products every month looking for a quick fix, but the cause is often heavy formulas or added fragrance that strain the skin with daily use.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:quote -->
	<blockquote class="wp-block-quote"><!-- wp:paragraph --><p><?php echo esc_html__( '“The real difference showed when I stopped switching between four products and kept to one clear step, morning and evening.”', 'talab-mubasher' ); ?></p><!-- /wp:paragraph --></blockquote>
	<!-- /wp:quote -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( '2. Three things that set the suggested alternative apart', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"is-style-check-list"} -->
	<ul class="wp-block-list is-style-check-list">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'A concentrated, fast-absorbing formula that takes no more than a minute a day.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Fully disclosed ingredients, free of fragrance and parabens.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Available with cash on delivery and the option to check the shipment before paying.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:group {"backgroundColor":"accent","style":{"border":{"color":"var:preset|color|primary","width":"1px","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-border-color has-accent-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php echo esc_html__( 'The current offer is available for a limited time', 'talab-mubasher' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color"><?php echo esc_html__( 'See the bundle details and the current discount, and order directly with cash on delivery.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-cta-pulse","width":100} -->
			<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Go to the offer and order page', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
