<?php
/**
 * Title: صفحة مقال تسويقي (Advertorial / Pre-Sell)
 * Slug: talab-mubasher/page-advertorial-presell
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page, post
 * Viewport width: 960
 * Description: قالب مقال بيعي (Advertorial) جاهز لحملات السوشيال ميديا يعرض المشكلة والحل ويوجّه الزائر مباشرة لصفحة الطلب.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"textColor":"primary-dark","fontSize":"small"} -->
	<p class="has-primary-dark-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'تقرير وتجربة عملية · قراءة في 3 دقائق', 'talab-mubasher' ); ?></strong></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php echo esc_html__( 'لماذا لا تمنح بعض منتجات الترطيب النتيجة المتوقّعة، وما البديل العملي اليوم؟', 'talab-mubasher' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php echo esc_html__( 'مراجعة مختصرة لسبب تكرّر الجفاف رغم استخدام أكثر من منتج، وكيف يساعد تبسيط الروتين اليومي على الوصول لنتيجة أفضل بتكلفة أقل.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"16px"}}} -->
	<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-skincare.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'عبوة السيروم النباتي للترطيب اليومي', 'talab-mubasher' ); ?>" width="960" height="720" style="border-radius:16px"/></figure>
	<!-- /wp:image -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( '1. أين تبدأ المشكلة فعليًا؟', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'يشتري كثير من الناس منتجات متعدّدة كل شهر بحثًا عن حل سريع، لكن السبب غالبًا يكون الاعتماد على تركيبات ثقيلة أو عطور مضافة تُجهد البشرة مع الاستخدام اليومي.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:quote -->
	<blockquote class="wp-block-quote"><!-- wp:paragraph --><p><?php echo esc_html__( '«ظهر الفرق الحقيقي عندما توقفت عن التنقّل بين أربعة منتجات والتزمت بخطوة واحدة واضحة صباحًا ومساءً.»', 'talab-mubasher' ); ?></p><!-- /wp:paragraph --></blockquote>
	<!-- /wp:quote -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( '2. ثلاث نقاط تميّز البديل المقترح', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"is-style-check-list"} -->
	<ul class="wp-block-list is-style-check-list">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'تركيبة مركّزة وسريعة الامتصاص لا تستغرق أكثر من دقيقة يوميًا.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'مكوّنات معلنة بالكامل وخالية من العطور والبارابين.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'متاح بالدفع عند الاستلام مع خيار مراجعة الشحنة قبل السداد.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:group {"backgroundColor":"accent","style":{"border":{"color":"var:preset|color|primary","width":"1px","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-border-color has-accent-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php echo esc_html__( 'العرض الحالي متاح لفترة محدودة', 'talab-mubasher' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color"><?php echo esc_html__( 'اطّلع على تفاصيل الباقات والخصم الحالي، واطلب مباشرة بالدفع عند الاستلام.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-cta-pulse","width":100} -->
			<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'انتقل إلى صفحة العرض والطلب المباشر', 'talab-mubasher' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
