<?php
/**
 * Title: فوتر المتجر الكامل
 * Slug: talab-mubasher/hidden-footer-store
 * Inserter: no
 *
 * @package Talab_Mubasher
 */

$talab_mubasher_privacy_url = function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '';
if ( ! is_string( $talab_mubasher_privacy_url ) || '' === $talab_mubasher_privacy_url ) {
	$talab_mubasher_privacy_url = home_url( '/privacy-policy/' );
}
$talab_mubasher_policies_url = home_url( '/policies/' );
?>
<!-- wp:group {"backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:site-title {"level":0} /-->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'متجر عربي لتوصيل المنتجات مباشرة إلى باب البيت مع خيار الدفع عند الاستلام.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'روابط سريعة', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#order-bundles' ) ); ?>"><?php echo esc_html__( 'الباقات والعروض', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#featured-products' ) ); ?>"><?php echo esc_html__( 'المنتجات المتاحة', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#customer-reviews' ) ); ?>"><?php echo esc_html__( 'آراء العملاء', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#faq-cod' ) ); ?>"><?php echo esc_html__( 'الأسئلة الشائعة', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'السياسات', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( $talab_mubasher_policies_url ); ?>"><?php echo esc_html__( 'سياسة الشحن والتوصيل', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( $talab_mubasher_policies_url ); ?>"><?php echo esc_html__( 'سياسة الاستبدال والاسترجاع', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#faq-cod' ) ); ?>"><?php echo esc_html__( 'سياسة الدفع عند الاستلام', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( $talab_mubasher_privacy_url ); ?>"><?php echo esc_html__( 'سياسة الخصوصية', 'talab-mubasher' ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'خدمة العملاء', 'talab-mubasher' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'تواصل معنا خلال ساعات العمل الرسمية لتأكيد الطلبات والاستفسارات.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php echo esc_html__( 'الدفع عند الاستلام · شحن لجميع المحافظات', 'talab-mubasher' ); ?></strong></p>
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
			<p class="has-small-font-size"><?php echo esc_html__( '· جميع الحقوق محفوظة.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-mubasher/' ); ?>" rel="noopener"><?php echo esc_html__( 'مصمّم بقالب طلب مباشر', 'talab-mubasher' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
