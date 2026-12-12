<?php
/**
 * Title: شريط شارات الثقة العربية
 * Slug: talab-mubasher/trust-badges-bar
 * Categories: talab-mubasher-conversion
 * Description: أربع شارات ثقة لمتاجر الدفع عند الاستلام بأيقونات SVG محلية تتكيّف تلقائيًا مع ألوان القالب الفاتحة والداكنة والمخصّصة.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"border":{"top":{"color":"var:preset|color|border","width":"1px"},"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"tm-trust-icon tm-icon-cod","layout":{"type":"default"}} -->
				<div class="wp-block-group tm-trust-icon tm-icon-cod"></div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><strong><?php echo esc_html__( 'الدفع عند الاستلام', 'talab-mubasher' ); ?></strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'نقدًا وقت تسليم الشحنة', 'talab-mubasher' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"tm-trust-icon tm-icon-inspection","layout":{"type":"default"}} -->
				<div class="wp-block-group tm-trust-icon tm-icon-inspection"></div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><strong><?php echo esc_html__( 'معاينة قبل الاستلام', 'talab-mubasher' ); ?></strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'راجع الطلب أمام المندوب', 'talab-mubasher' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"tm-trust-icon tm-icon-shipping","layout":{"type":"default"}} -->
				<div class="wp-block-group tm-trust-icon tm-icon-shipping"></div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><strong><?php echo esc_html__( 'شحن سريع لباب البيت', 'talab-mubasher' ); ?></strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'خلال 24 إلى 72 ساعة عمل', 'talab-mubasher' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"tm-trust-icon tm-icon-returns","layout":{"type":"default"}} -->
				<div class="wp-block-group tm-trust-icon tm-icon-returns"></div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><strong><?php echo esc_html__( 'استبدال واسترجاع مرن', 'talab-mubasher' ); ?></strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'بشروط واضحة ومكتوبة', 'talab-mubasher' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
