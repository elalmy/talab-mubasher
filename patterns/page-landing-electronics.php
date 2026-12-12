<?php
/**
 * Title: صفحة هبوط كاملة — الإلكترونيات والأجهزة
 * Slug: talab-mubasher/page-landing-electronics
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: صفحة هبوط لمنتج إلكتروني تشمل جدول المواصفات الفنية والمقارنة وآراء العملاء وصندوق الدفع عند الاستلام.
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
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'ضمان استبدال 12 شهرًا · شحن سريع', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'سماعة رأس لاسلكية بعزل ضوضاء نشط وبطارية 40 ساعة', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'صوت واضح للمكالمات والعمل اليومي، شحن سريع بمنفذ USB-C، ووسائد أذن مريحة للاستخدام الطويل.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '1,450 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( '1,850 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'وفّر 400 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اطلبها الآن والدفع عند الاستلام', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
			<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-electronics.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'سماعة رأس لاسلكية بعزل ضوضاء باللون الأسود', 'talab-mubasher' ); ?>" width="720" height="720"/></figure>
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
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'المواصفات الفنية الكاملة', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:table {"hasFixedLayout":true} -->
	<figure class="wp-block-table"><table class="has-fixed-layout"><tbody><tr><td><strong><?php echo esc_html__( 'الاتصال', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'Bluetooth 5.3 + منفذ AUX سلكي', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'عمر البطارية', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'حتى 40 ساعة تشغيل متواصل', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'الشحن السريع', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( '10 دقائق شحن تعطي 4 ساعات استخدام (USB-C)', 'talab-mubasher' ); ?></td></tr><tr><td><strong><?php echo esc_html__( 'محتويات العلبة', 'talab-mubasher' ); ?></strong></td><td><?php echo esc_html__( 'السماعة + كابل شحن + كابل صوت + جراب حماية', 'talab-mubasher' ); ?></td></tr></tbody></table></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"talab-mubasher/before-after-comparison"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/whatsapp-reviews"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/faq-cod"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/cod-order-box"} /-->
