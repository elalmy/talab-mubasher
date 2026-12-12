<?php
/**
 * Title: بطل منتج واحد عالي التحويل
 * Slug: talab-mubasher/hero-single-product
 * Categories: talab-mubasher-conversion, featured
 * Description: القسم الافتتاحي لصفحة هبوط منتج واحد مع صورة المنتج والسعر قبل وبعد وشارة التوفير وزر الطلب المباشر.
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
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'الأكثر طلبًا هذا الشهر · الدفع عند الاستلام', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'سيروم الترطيب اليومي بتركيبة نباتية خفيفة', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'تمتصّه البشرة خلال ثوانٍ دون أثر دهني. يمنح ترطيبًا ثابتًا طوال اليوم ويناسب البشرة العادية والمختلطة والحساسة.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '490 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( '690 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'وفّر 200 ج.م (29%)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
			<ul class="wp-block-list is-style-check-list has-small-font-size">
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'خالٍ من العطور والبارابين ومختبر على البشرة الحساسة.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'عبوة زجاجية 50 مل تكفي من 6 إلى 8 أسابيع من الاستخدام اليومي.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'متاح بباقات توفير مع شحن مجاني عند طلب قطعتين أو أكثر.', 'talab-mubasher' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اطلب الآن والدفع عند الاستلام', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-bundles"><?php echo esc_html__( 'عرض باقات التوفير', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-skincare.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'عبوة سيروم الترطيب اليومي بغطاء ذهبي مع العلبة الكرتونية', 'talab-mubasher' ); ?>" width="960" height="720" style="border-radius:20px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
