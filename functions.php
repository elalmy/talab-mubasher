<?php
/**
 * Talab Mubasher theme functions and definitions.
 *
 * Pure Full Site Editing (FSE) theme architecture — strictly Theme Territory.
 *
 * @package Talab_Mubasher
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/admin-guide.php' );

if ( ! function_exists( 'talab_mubasher_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for WordPress & WooCommerce features.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_setup() {
		load_theme_textdomain( 'talab-mubasher', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );

		// Features declared in the style.css Tags header.
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 400,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		// Custom colors are provided through theme.json (settings.color); declared here for clarity.
		add_theme_support( 'custom-colors' );

		// Native WooCommerce presentation support.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		// Native starter content for fresh installs and WordPress Playground previews.
		add_theme_support(
			'starter-content',
			array(
				'posts' => array(
					'policies' => array(
						'post_type'    => 'page',
						'post_title'   => __( 'سياسات الشحن والاستبدال', 'talab-mubasher' ),
						'post_content' => '<!-- wp:pattern {"slug":"talab-mubasher/store-policies"} /-->',
					),
					'landing'  => array(
						'post_type'    => 'page',
						'post_title'   => __( 'عرض السيروم اليومي', 'talab-mubasher' ),
						'template'     => 'page-landing-product',
						'post_content' => '<!-- wp:pattern {"slug":"talab-mubasher/page-landing-beauty"} /-->',
					),
				),
			)
		);
	}
}
add_action( 'after_setup_theme', 'talab_mubasher_setup' );

if ( ! function_exists( 'talab_mubasher_enqueue_assets' ) ) {
	/**
	 * Enqueues core theme stylesheet, RTL overrides, marquee accessibility control,
	 * conditional WooCommerce CSS, and sticky mobile CTA JS.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_enqueue_assets() {
		$theme_version = wp_get_theme()->get( 'Version' );
		$version       = is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '1.0.0';

		wp_enqueue_style(
			'talab-mubasher-style',
			get_stylesheet_uri(),
			array(),
			$version
		);

		if ( is_rtl() ) {
			wp_enqueue_style(
				'talab-mubasher-rtl',
				get_theme_file_uri( 'rtl.css' ),
				array( 'talab-mubasher-style' ),
				$version
			);
		}

		wp_enqueue_script(
			'talab-mubasher-marquee',
			get_theme_file_uri( 'assets/js/marquee.js' ),
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			'talab-mubasher-marquee',
			'talabMubasherMarquee',
			array(
				'pause' => __( 'إيقاف حركة شريط الإعلانات', 'talab-mubasher' ),
				'play'  => __( 'تشغيل حركة شريط الإعلانات', 'talab-mubasher' ),
			)
		);

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style(
				'talab-mubasher-woocommerce',
				get_theme_file_uri( 'assets/css/woocommerce.css' ),
				array( 'talab-mubasher-style' ),
				$version
			);

			if ( function_exists( 'is_product' ) && is_product() ) {
				wp_enqueue_script(
					'talab-mubasher-sticky-buy',
					get_theme_file_uri( 'assets/js/sticky-buy.js' ),
					array(),
					$version,
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'talab_mubasher_enqueue_assets' );

if ( ! function_exists( 'talab_mubasher_enqueue_block_styles' ) ) {
	/**
	 * Registers per-block stylesheets so CSS is loaded only when each block is rendered.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_enqueue_block_styles() {
		$blocks = array(
			'core/button'  => 'core-button.css',
			'core/details' => 'core-details.css',
			'core/group'   => 'core-group.css',
			'core/image'   => 'core-image.css',
			'core/list'    => 'core-list.css',
		);

		$theme_version = wp_get_theme()->get( 'Version' );
		$version       = is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '1.0.0';

		foreach ( $blocks as $block_name => $file_name ) {
			$slug = str_replace( '/', '-', $block_name );
			wp_enqueue_block_style(
				$block_name,
				array(
					'handle' => 'talab-mubasher-block-' . $slug,
					'src'    => get_theme_file_uri( 'assets/css/blocks/' . $file_name ),
					'path'   => get_theme_file_path( 'assets/css/blocks/' . $file_name ),
					'ver'    => $version,
				)
			);
		}
	}
}
add_action( 'init', 'talab_mubasher_enqueue_block_styles' );

if ( ! function_exists( 'talab_mubasher_register_block_styles' ) ) {
	/**
	 * Registers visual block style variations so merchants can apply badges, cards,
	 * and landing page accents from the editor sidebar without typing CSS classes.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_register_block_styles() {
		register_block_style(
			'core/button',
			array(
				'name'  => 'cta-pulse',
				'label' => __( 'زر طلب بارز', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'marquee',
				'label' => __( 'شريط إعلانات متحرك', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'bundle-featured',
				'label' => __( 'بطاقة باقة مميزة', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'wa-review',
				'label' => __( 'بطاقة رأي عميل', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-sale',
				'label' => __( 'شارة خصم', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-soft',
				'label' => __( 'شارة تمييز ناعمة', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'price-compare',
				'label' => __( 'سعر قديم مشطوب', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/list',
			array(
				'name'  => 'check-list',
				'label' => __( 'قائمة مميزات بعلامة صح', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/image',
			array(
				'name'  => 'product-card',
				'label' => __( 'إطار منتج منسّق', 'talab-mubasher' ),
			)
		);
	}
}
add_action( 'init', 'talab_mubasher_register_block_styles' );

if ( ! function_exists( 'talab_mubasher_register_pattern_categories' ) ) {
	/**
	 * Registers Arabic block pattern categories for Talab Mubasher.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_register_pattern_categories() {
		register_block_pattern_category(
			'talab-mubasher-landing',
			array(
				'label'       => __( 'طلب مباشر: صفحات هبوط كاملة', 'talab-mubasher' ),
				'description' => __( 'قوالب صفحات هبوط كاملة لمنتج واحد جاهزة للتعديل بضغطة واحدة.', 'talab-mubasher' ),
			)
		);

		register_block_pattern_category(
			'talab-mubasher-conversion',
			array(
				'label'       => __( 'طلب مباشر: أقسام التحويل والبيع', 'talab-mubasher' ),
				'description' => __( 'أقسام جاهزة لزيادة المبيعات: باقات الكميات، شارات الثقة، آراء العملاء، والأسئلة الشائعة.', 'talab-mubasher' ),
			)
		);

		register_block_pattern_category(
			'talab-mubasher-store',
			array(
				'label'       => __( 'طلب مباشر: المتجر والسياسات', 'talab-mubasher' ),
				'description' => __( 'أقسام المتجر، شريط الإعلانات، صفحة تأكيد الطلب، وصفحات السياسات.', 'talab-mubasher' ),
			)
		);
	}
}
add_action( 'init', 'talab_mubasher_register_pattern_categories' );

if ( ! function_exists( 'talab_mubasher_render_sticky_buy_bar' ) ) {
	/**
	 * Outputs the lightweight mobile sticky buy bar on WooCommerce single product pages.
	 * Uses wc_get_product( get_queried_object_id() ) so related-product loops cannot overwrite it.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_render_sticky_buy_bar() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'is_product' ) || ! is_product() || ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		$product = wc_get_product( get_queried_object_id() );

		if ( ! $product || ! is_a( $product, 'WC_Product' ) || ! $product->is_purchasable() ) {
			return;
		}
		?>
		<div id="tm-sticky-buy-bar" class="tm-sticky-buy-bar" aria-hidden="true" inert>
			<div class="tm-sticky-buy-bar__inner">
				<div class="tm-sticky-buy-bar__meta">
					<span class="tm-sticky-buy-bar__title"><?php echo esc_html( $product->get_name() ); ?></span>
					<span class="tm-sticky-buy-bar__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				</div>
				<button type="button" class="tm-sticky-buy-bar__btn" data-tm-scroll-buy tabindex="-1">
					<?php echo esc_html__( 'اطلب الآن', 'talab-mubasher' ); ?>
				</button>
			</div>
		</div>
		<?php
	}
}
add_action( 'wp_footer', 'talab_mubasher_render_sticky_buy_bar' );
