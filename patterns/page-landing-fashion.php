<?php
/**
 * Title: Full landing page: Fashion and clothing
 * Slug: talab-mubasher/page-landing-fashion
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A landing page for clothing and accessories with a full size guide table, value bundles and customer reviews.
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
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( '100% natural cotton · Free size exchange', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'Heavyweight cotton hoodie with a relaxed fit, sizes M to 3XL', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Heavy fleece cotton that does not pill or fade with repeated washing, with strong stitching made for daily wear.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 650', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( 'EGP 850', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'Save EGP 200', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Choose your size and order now', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
			<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-fashion.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Heavyweight cotton hoodie and an elegant leather bag', 'talab-mubasher' ); ?>"/></figure>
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
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Size guide by weight', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:table {"hasFixedLayout":true} -->
	<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html__( 'Size', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'Suitable weight', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'Width (cm)', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'Length (cm)', 'talab-mubasher' ); ?></th></tr></thead><tbody><tr><td><strong>M</strong></td><td><?php echo esc_html__( '55 to 68 kg', 'talab-mubasher' ); ?></td><td>54</td><td>68</td></tr><tr><td><strong>L</strong></td><td><?php echo esc_html__( '68 to 80 kg', 'talab-mubasher' ); ?></td><td>57</td><td>70</td></tr><tr><td><strong>XL</strong></td><td><?php echo esc_html__( '80 to 92 kg', 'talab-mubasher' ); ?></td><td>60</td><td>72</td></tr><tr><td><strong>2XL</strong></td><td><?php echo esc_html__( '92 to 105 kg', 'talab-mubasher' ); ?></td><td>63</td><td>74</td></tr><tr><td><strong>3XL</strong></td><td><?php echo esc_html__( '105 to 118 kg', 'talab-mubasher' ); ?></td><td>66</td><td>76</td></tr></tbody></table></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"talab-mubasher/quantity-bundles"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/whatsapp-reviews"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/faq-cod"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/cod-order-box"} /-->
