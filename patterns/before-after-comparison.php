<?php
/**
 * Title: مقارنة مزايا الطلب من متجرنا مقابل البدائل
 * Slug: talab-mubasher/before-after-comparison
 * Categories: talab-mubasher-conversion
 * Description: عمودان واضحان لمقارنة مزايا الشراء من متجرك مقابل البدائل غير المضمونة.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1040px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'لماذا يختار العملاء الطلب من متجرنا؟', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-bundle-featured","backgroundColor":"base","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-bundle-featured has-base-background-color has-background" style="border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
				<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'تجربة شراء واضحة', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'عند الطلب المباشر من متجرنا', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'بيانات ومواصفات واضحة ومطبوعة بالكامل على العبوة.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'معاينة الطلب ومطابقة التغليف قبل سداد القيمة للمندوب.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'سياسة استبدال واسترجاع مكتوبة وواضحة مع فاتورة الطلب.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'متابعة للشحنة وخدمة عملاء متاحة بعد الاستلام.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"18px"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:18px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><strong><?php echo esc_html__( 'الشراء العشوائي', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'الطلب بدون ضمان أو معاينة', 'talab-mubasher' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:list {"textColor":"muted","fontSize":"small"} -->
				<ul class="wp-block-list has-muted-color has-text-color has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'مواصفات غير مكتملة أو جودة غير مطابقة للصور المعروضة.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'شحنات مغلقة دون إتاحة التأكّد منها قبل التسليم.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'غياب عنوان تواصل واضح أو سياسة استبدال مكتوبة.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'صعوبة التواصل أو المتابعة بعد استلام الشحنة.', 'talab-mubasher' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
