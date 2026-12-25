<?php
/**
 * Title: Quantity and value bundle cards
 * Slug: talab-mubasher/quantity-bundles
 * Categories: talab-mubasher-conversion, featured
 * Description: Three sales bundles that raise the average order value (one piece, two pieces with a discount, and three pieces with free shipping).
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","anchor":"order-bundles","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1140px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="order-bundles" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"700px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Value bundles of the daily hydration serum', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Choose the quantity that suits you, with a bigger discount and free shipping on the two-piece and three-piece bundles.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'To try it out', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'One bottle', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 490', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'Instead of EGP 690', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Save EGP 200 on the regular price', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Lasts up to two months of daily use', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-outline"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Order one bottle', 'talab-mubasher' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-bundle-featured","backgroundColor":"base","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-bundle-featured has-base-background-color has-background" style="border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'Most ordered · Free shipping', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Two-bottle bundle', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 850', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'Instead of EGP 1,380 (EGP 425 per bottle)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Save EGP 530 with completely free shipping', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Priority order preparation and dispatch', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Lasts four full months', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-cta-pulse"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Order the two-bottle bundle now', 'talab-mubasher' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|outline","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--outline);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"primary-dark","fontSize":"small"} -->
				<p class="has-primary-dark-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'Best price per bottle', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Family bundle (3 bottles)', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( 'EGP 1,170', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'Instead of EGP 2,070 (EGP 390 per bottle)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Save EGP 900 with fast free shipping', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Great for sharing with the family or extended use', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-outline"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'Order 3 bottles now', 'talab-mubasher' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
