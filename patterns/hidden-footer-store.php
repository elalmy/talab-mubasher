<?php
/**
 * Title: Full store footer
 * Slug: talab-mubasher/hidden-footer-store
 * Inserter: no
 *
 * @package Talab_Mubasher
 */

// Only link to policy pages that exist and are published.
$talab_mubasher_policy_ids = array( (int) get_option( 'wp_page_for_privacy_policy' ) );

if ( function_exists( 'wc_get_page_id' ) ) {
	$talab_mubasher_policy_ids[] = (int) wc_get_page_id( 'refund_returns' );
	$talab_mubasher_policy_ids[] = (int) wc_get_page_id( 'terms' );
}

$talab_mubasher_policies_page = get_page_by_path( 'policies' );
if ( $talab_mubasher_policies_page instanceof WP_Post ) {
	$talab_mubasher_policy_ids[] = $talab_mubasher_policies_page->ID;
}

$talab_mubasher_policy_ids = array_filter(
	array_unique( $talab_mubasher_policy_ids ),
	static function ( $talab_mubasher_page_id ) {
		return $talab_mubasher_page_id > 0 && 'publish' === get_post_status( $talab_mubasher_page_id );
	}
);
?>
<!-- wp:group {"backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--outline);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:site-title {"level":0} /-->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'A store that delivers products straight to your door, with cash on delivery available.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Quick links', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Footer', 'talab-mubasher' ); ?>","fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} /-->
		</div>
		<!-- /wp:column -->

		<?php if ( ! empty( $talab_mubasher_policy_ids ) ) : ?>
		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Policies', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<?php foreach ( $talab_mubasher_policy_ids as $talab_mubasher_policy_id ) : ?>
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( get_permalink( $talab_mubasher_policy_id ) ); ?>"><?php echo esc_html( get_the_title( $talab_mubasher_policy_id ) ); ?></a></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
		<?php endif; ?>

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Customer service', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Contact us during working hours to confirm orders and ask questions.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php echo esc_html__( 'Cash on delivery · Nationwide shipping', 'talab-mubasher' ); ?></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"textColor":"muted","fontSize":"small"} -->
	<div class="wp-block-group has-muted-color has-text-color has-small-font-size">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0.4rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:site-title {"level":0,"isLink":false,"fontSize":"small"} /-->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html__( '· All rights reserved.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-mubasher/' ); ?>" rel="noopener"><?php echo esc_html__( 'Designed with the Talab Mubasher theme', 'talab-mubasher' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
