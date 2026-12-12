<?php
/**
 * Title: صفحة هبوط كاملة — الأزياء والملابس
 * Slug: talab-mubasher/page-landing-fashion
 * Categories: talab-mubasher-landing
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: صفحة هبوط لمنتج ملابس وإكسسوارات مع جدول دليل المقاسات الكامل وباقات التوفير وآراء العملاء.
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
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'قطن طبيعي 100% · استبدال مقاس مجاني', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'هودي قطن ثقيل بقَصّة مريحة ومقاسات من M إلى 3XL', 'talab-mubasher' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'قطن ميلتون ثقيل لا يتنسّل ولا يتغيّر لونه مع الغسيل المتكرر، مع خياطة متينة تناسب الاستخدام اليومي.', 'talab-mubasher' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.85rem"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large"} -->
				<p class="has-primary-color has-text-color has-x-large-font-size"><strong><?php echo esc_html__( '650 ج.م', 'talab-mubasher' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-price-compare","fontSize":"large"} -->
				<p class="is-style-price-compare has-large-font-size"><?php echo esc_html__( '850 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-badge-sale","fontSize":"small"} -->
				<p class="is-style-badge-sale has-small-font-size"><?php echo esc_html__( 'وفّر 200 ج.م', 'talab-mubasher' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-cta-pulse"} -->
				<div class="wp-block-button is-style-cta-pulse"><a class="wp-block-button__link wp-element-button" href="#order-now"><?php echo esc_html__( 'اختر مقاسك واطلب الآن', 'talab-mubasher' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-product-card"} -->
			<figure class="wp-block-image size-large is-style-product-card"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/prod-fashion.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'هودي قطن ثقيل وحقيبة جلدية أنيقة', 'talab-mubasher' ); ?>" width="720" height="720"/></figure>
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
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'دليل المقاسات حسب الوزن', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:table {"hasFixedLayout":true} -->
	<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html__( 'المقاس', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'الوزن المناسب', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'العرض (سم)', 'talab-mubasher' ); ?></th><th><?php echo esc_html__( 'الطول (سم)', 'talab-mubasher' ); ?></th></tr></thead><tbody><tr><td><strong>M</strong></td><td><?php echo esc_html__( '55 إلى 68 كجم', 'talab-mubasher' ); ?></td><td>54</td><td>68</td></tr><tr><td><strong>L</strong></td><td><?php echo esc_html__( '68 إلى 80 كجم', 'talab-mubasher' ); ?></td><td>57</td><td>70</td></tr><tr><td><strong>XL</strong></td><td><?php echo esc_html__( '80 إلى 92 كجم', 'talab-mubasher' ); ?></td><td>60</td><td>72</td></tr><tr><td><strong>2XL</strong></td><td><?php echo esc_html__( '92 إلى 105 كجم', 'talab-mubasher' ); ?></td><td>63</td><td>74</td></tr><tr><td><strong>3XL</strong></td><td><?php echo esc_html__( '105 إلى 118 كجم', 'talab-mubasher' ); ?></td><td>66</td><td>76</td></tr></tbody></table></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"talab-mubasher/quantity-bundles"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/whatsapp-reviews"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/faq-cod"} /-->
<!-- wp:pattern {"slug":"talab-mubasher/cod-order-box"} /-->
