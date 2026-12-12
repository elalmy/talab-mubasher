<?php
/**
 * Title: صفحة سياسات المتجر (الشحن والاسترجاع والـ COD)
 * Slug: talab-mubasher/store-policies
 * Categories: talab-mubasher-store
 * Description: نص جاهز ومنسّق لصفحات سياسة الشحن، الاستبدال، والدفع عند الاستلام المطلوبة في المنصات الإعلانية.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'أولًا: سياسة الشحن والتوصيل', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:list {"className":"is-style-check-list"} -->
	<ul class="wp-block-list is-style-check-list">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'يتم تجهيز الطلب وتأكيده هاتفيًا خلال ساعات العمل الرسمية في نفس اليوم أو اليوم التالي كحد أقصى.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'مدة التوصيل داخل المدن الرئيسية من 24 إلى 48 ساعة عمل، ولباقي المحافظات من 2 إلى 4 أيام عمل.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'تكلفة الشحن تظهر بوضوح قبل تأكيد الطلب، وتُعفى الباقات الموفّرة من مصاريف الشحن وفق العرض الساري.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'ثانيًا: سياسة الدفع عند الاستلام والمعاينة', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php echo esc_html__( 'يتيح المتجر خدمة الدفع نقدًا عند الاستلام دون أي رسوم إضافية مخفية. يحق للعميل معاينة الشحنة أمام المندوب للتأكّد من مطابقة المنتج والكمية وسلامة التغليف قبل السداد.', 'talab-mubasher' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'ثالثًا: سياسة الاستبدال والاسترجاع', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:list {"className":"is-style-check-list"} -->
	<ul class="wp-block-list is-style-check-list">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'يحق للعميل طلب الاستبدال أو الاسترجاع خلال 14 يومًا من تاريخ الاستلام بشرط وجود المنتج في حالته الأصلية وعبوته.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'في حال وجود عيب صناعة أو خطأ في التجهيز، يتحمّل المتجر كامل مصاريف الشحن والاستبدال.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'لفتح طلب استبدال أو استرجاع، تواصل مع خدمة العملاء برقم الطلب ورقم الهاتف المسجّل.', 'talab-mubasher' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->
</div>
<!-- /wp:group -->
