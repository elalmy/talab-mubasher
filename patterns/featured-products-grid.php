<?php
/**
 * Title: شبكة منتجات مختارة (أحدث العروض)
 * Slug: talab-mubasher/featured-products-grid
 * Categories: talab-mubasher-store, featured
 * Description: يعرض أحدث منتجات WooCommerce المنشورة تلقائيًا عبر بلوك Product Collection، مع بطاقات عرض تجريبية عند عدم وجود منتجات بعد.
 *
 * @package Talab_Mubasher
 */

$talab_mubasher_has_wc_products = false;
if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) {
	$talab_mubasher_product_ids     = wc_get_products(
		array(
			'limit'  => 1,
			'status' => 'publish',
			'return' => 'ids',
		)
	);
	$talab_mubasher_has_wc_products = is_array( $talab_mubasher_product_ids ) && ! empty( $talab_mubasher_product_ids );
}
?>
<!-- wp:group {"align":"full","anchor":"featured-products","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="featured-products" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"700px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center">
			<?php echo esc_html__('منتجات أخرى متاحة في المتجر', 'talab-mubasher'); ?>
		</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color">
			<?php echo esc_html__('تشكيلة جاهزة للشحن السريع مع الدفع عند الاستلام.', 'talab-mubasher'); ?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<?php if ( $talab_mubasher_has_wc_products ) : ?>
	<!-- wp:woocommerce/product-collection {"queryId":9,"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","inherit":false,"isProductCollectionBlock":true},"displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"align":"wide"} -->
	<div class="wp-block-woocommerce-product-collection alignwide">
		<!-- wp:woocommerce/product-template -->
			<!-- wp:woocommerce/product-image {"isDescendentOfQueryLoop":true} /-->
			<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
			<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"medium"} /-->
			<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"width":100} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->
	<?php else : ?>
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background"
				style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
				<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-electronics.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'سماعة رأس لاسلكية بعزل ضوضاء باللون الأسود المطفي', 'talab-mubasher' ); ?>" width="720" height="720"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size">
					<?php echo esc_html__('خصم 22%', 'talab-mubasher'); ?>
				</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">
					<?php echo esc_html__('سماعة رأس لاسلكية بعزل ضوضاء نشط', 'talab-mubasher'); ?>
				</h3>
				<!-- /wp:heading -->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"textColor":"primary","fontSize":"large"} -->
					<p class="has-primary-color has-text-color has-large-font-size">
						<strong><?php echo esc_html__('1,450 ج.م', 'talab-mubasher'); ?></strong>
					</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
					<p class="is-style-price-compare has-small-font-size">
						<?php echo esc_html__('1,850 ج.م', 'talab-mubasher'); ?>
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100"><a
							class="wp-block-button__link wp-element-button"
							href="#order-now"><?php echo esc_html__('اطلب الآن', 'talab-mubasher'); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background"
				style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
				<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-perfume.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'زجاجة عطر عنبر وأخشاب مركّز بغطاء خشبي', 'talab-mubasher' ); ?>" width="720" height="720"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size">
					<?php echo esc_html__('خصم 25%', 'talab-mubasher'); ?>
				</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">
					<?php echo esc_html__('عطر عنبر وأخشاب مركّز 100 مل', 'talab-mubasher'); ?>
				</h3>
				<!-- /wp:heading -->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"textColor":"primary","fontSize":"large"} -->
					<p class="has-primary-color has-text-color has-large-font-size">
						<strong><?php echo esc_html__('750 ج.م', 'talab-mubasher'); ?></strong>
					</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
					<p class="is-style-price-compare has-small-font-size">
						<?php echo esc_html__('1,000 ج.م', 'talab-mubasher'); ?>
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100"><a
							class="wp-block-button__link wp-element-button"
							href="#order-now"><?php echo esc_html__('اطلب الآن', 'talab-mubasher'); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background"
				style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
				<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-fashion.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'طقم هودي قطن ثقيل رمادي داكن مع حقيبة جلدية بنّية', 'talab-mubasher' ); ?>" width="720" height="720"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size">
					<?php echo esc_html__('خصم 20%', 'talab-mubasher'); ?>
				</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">
					<?php echo esc_html__('طقم هودي قطن ثقيل وحقيبة جلدية', 'talab-mubasher'); ?>
				</h3>
				<!-- /wp:heading -->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"textColor":"primary","fontSize":"large"} -->
					<p class="has-primary-color has-text-color has-large-font-size">
						<strong><?php echo esc_html__('920 ج.م', 'talab-mubasher'); ?></strong>
					</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
					<p class="is-style-price-compare has-small-font-size">
						<?php echo esc_html__('1,150 ج.م', 'talab-mubasher'); ?>
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100"><a
							class="wp-block-button__link wp-element-button"
							href="#order-now"><?php echo esc_html__('اطلب الآن', 'talab-mubasher'); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<?php endif; ?>
</div>
<!-- /wp:group -->