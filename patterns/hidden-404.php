<?php
/**
 * Title: 404 page not found
 * Slug: talab-mubasher/hidden-404
 * Inserter: no
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","textColor":"primary","fontSize":"x-large"} -->
	<p class="has-text-align-center has-primary-color has-text-color has-x-large-font-size"><strong>404</strong></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","level":1} -->
	<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Page not found', 'talab-mubasher' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'The product or page link may have changed. Search for what you need below or go back to the home page.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:search {"label":"<?php echo esc_attr__( 'Search the store', 'talab-mubasher' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Type a product or article name...', 'talab-mubasher' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'talab-mubasher' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false} /-->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to the home page', 'talab-mubasher' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
