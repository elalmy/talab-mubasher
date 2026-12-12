<?php
/**
 * Title: بطاقات باقات الكميات والتوفير
 * Slug: talab-mubasher/quantity-bundles
 * Categories: talab-mubasher-conversion, featured
 * Description: ثلاث باقات بيع لرفع متوسط قيمة الطلب (قطعة، قطعتين مع خصم، وثلاث قطع مع شحن مجاني).
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","anchor":"order-bundles","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1140px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="order-bundles" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"700px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'باقات التوفير على سيروم الترطيب اليومي', 'talab-mubasher' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'اختر الكمية المناسبة لاستخدامك، مع خصم أعلى وشحن مجاني على باقتي القطعتين والثلاث قطع.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'للتجربة', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'عبوة واحدة', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '490 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'بدلاً من 690 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'توفير 200 ج.م عن السعر المعتاد', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'تكفي حتى شهرين من الاستخدام اليومي', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-outline"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اطلب عبوة واحدة', 'talab-mubasher' ); ?></a></div>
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
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'الأكثر طلبًا · شحن مجاني', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'باقة العبوتين', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '850 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'بدلاً من 1,380 ج.م (425 ج.م للعبوة)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'توفير 530 ج.م مع شحن مجاني كامل', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'أولوية في تجهيز الطلب وخروجه للشحن', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'تكفي أربعة أشهر كاملة', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-cta-pulse"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اطلب باقة العبوتين الآن', 'talab-mubasher' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"primary-dark","fontSize":"small"} -->
				<p class="has-primary-dark-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'أفضل سعر للعبوة', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'باقة العائلة (3 عبوات)', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '1,170 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"small"} -->
				<p class="is-style-price-compare has-small-font-size"><?php echo esc_html__( 'بدلاً من 2,070 ج.م (390 ج.م للعبوة)', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'توفير 900 ج.م مع شحن مجاني سريع', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'مناسبة للمشاركة العائلية أو الاستخدام الممتد', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-outline"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اطلب 3 عبوات الآن', 'talab-mubasher' ); ?></a></div>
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
