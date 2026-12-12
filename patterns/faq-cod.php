<?php
/**
 * Title: الأسئلة الشائعة للدفع عند الاستلام
 * Slug: talab-mubasher/faq-cod
 * Categories: talab-mubasher-conversion
 * Description: قائمة أسئلة شائعة تفاعلية ببلوك core/details الأصلي بدون JavaScript إضافي.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","anchor":"faq-cod","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="faq-cod" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'الأسئلة الشائعة قبل الطلب', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details {"showContent":true} -->
	<details class="wp-block-details" open>
		<summary><?php echo esc_html__( 'هل يمكنني مراجعة الشحنة قبل الدفع للمندوب؟', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'نعم، يحق لك فتح الطرد والتأكّد من مطابقة المنتج والكمية أمام مندوب التوصيل قبل دفع المبلغ.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'كم تستغرق مدة التوصيل؟', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'يصل الطلب داخل المدن الرئيسية خلال 24 إلى 48 ساعة عمل، ولباقي المحافظات خلال يومين إلى أربعة أيام عمل بعد التأكيد الهاتفي.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'هل أحتاج إلى بطاقة بنكية لإتمام الطلب؟', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'لا. يكفي إدخال الاسم ورقم الهاتف والعنوان، وسيتصل بك فريقنا لتأكيد الموعد ثم تدفع نقدًا وقت الاستلام.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'كيف أطلب الاستبدال أو الاسترجاع عند الحاجة؟', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'يتاح الاستبدال والاسترجاع خلال 14 يومًا من الاستلام في حال وجود عيب صناعة أو اختلاف في المواصفات عبر التواصل برقم الطلب.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
