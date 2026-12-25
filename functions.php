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
				'posts'   => array(
					'front'    => array(
						'post_type'    => 'page',
						'post_title'   => __( 'Home', 'talab-mubasher' ),
						'template'     => 'page-storefront',
						'post_content' => '<!-- wp:pattern {"slug":"talab-mubasher/page-storefront"} /-->',
					),
					'blog'     => array(
						'post_type'  => 'page',
						'post_title' => __( 'Blog', 'talab-mubasher' ),
					),
					'policies' => array(
						'post_type'    => 'page',
						'post_title'   => __( 'Shipping and returns policies', 'talab-mubasher' ),
						'post_content' => '<!-- wp:pattern {"slug":"talab-mubasher/store-policies"} /-->',
					),
					'landing'  => array(
						'post_type'    => 'page',
						'post_title'   => __( 'Daily serum offer', 'talab-mubasher' ),
						'template'     => 'page-landing-product',
						'post_content' => '<!-- wp:pattern {"slug":"talab-mubasher/page-landing-beauty"} /-->',
					),
				),
				'options' => array(
					'show_on_front'  => 'page',
					'page_on_front'  => '{{front}}',
					'page_for_posts' => '{{blog}}',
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
				'pause' => __( 'Pause the announcement bar', 'talab-mubasher' ),
				'play'  => __( 'Play the announcement bar', 'talab-mubasher' ),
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
				'label' => __( 'Prominent order button', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'marquee',
				'label' => __( 'Moving announcement bar', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'bundle-featured',
				'label' => __( 'Featured bundle card', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'wa-review',
				'label' => __( 'Customer review card', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-sale',
				'label' => __( 'Sale badge', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-soft',
				'label' => __( 'Soft highlight badge', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'price-compare',
				'label' => __( 'Old price (struck through)', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/list',
			array(
				'name'  => 'check-list',
				'label' => __( 'Checkmark feature list', 'talab-mubasher' ),
			)
		);

		register_block_style(
			'core/image',
			array(
				'name'  => 'product-card',
				'label' => __( 'Styled product frame', 'talab-mubasher' ),
			)
		);
	}
}
add_action( 'init', 'talab_mubasher_register_block_styles' );

if ( ! function_exists( 'talab_mubasher_register_pattern_categories' ) ) {
	/**
	 * Registers the block pattern categories for Talab Mubasher.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_register_pattern_categories() {
		register_block_pattern_category(
			'talab-mubasher-landing',
			array(
				'label'       => __( 'Talab Mubasher: Full landing pages', 'talab-mubasher' ),
				'description' => __( 'Complete single-product landing pages, ready to edit in one click.', 'talab-mubasher' ),
			)
		);

		register_block_pattern_category(
			'talab-mubasher-conversion',
			array(
				'label'       => __( 'Talab Mubasher: Conversion and sales sections', 'talab-mubasher' ),
				'description' => __( 'Ready-made sections that support sales: quantity bundles, trust badges, customer reviews and FAQs.', 'talab-mubasher' ),
			)
		);

		register_block_pattern_category(
			'talab-mubasher-store',
			array(
				'label'       => __( 'Talab Mubasher: Store and policies', 'talab-mubasher' ),
				'description' => __( 'Store sections, announcement bar, order confirmation page and policy pages.', 'talab-mubasher' ),
			)
		);
	}
}
add_action( 'init', 'talab_mubasher_register_pattern_categories' );

if ( ! function_exists( 'talab_mubasher_hide_woocommerce_templates' ) ) {
	/**
	 * Hides the WooCommerce-only templates while WooCommerce is inactive, so the
	 * Site Editor never lists templates made of unregistered blocks.
	 *
	 * @since 1.0.2
	 *
	 * @param WP_Block_Template[] $templates     Templates found for the query.
	 * @param array               $query         Template query arguments.
	 * @param string              $template_type Template post type.
	 * @return WP_Block_Template[] Filtered templates.
	 */
	function talab_mubasher_hide_woocommerce_templates( $templates, $query, $template_type ) {
		if ( 'wp_template' !== $template_type || class_exists( 'WooCommerce' ) ) {
			return $templates;
		}

		$woocommerce_templates = array(
			'archive-product',
			'single-product',
			'taxonomy-product_cat',
			'product-search-results',
			'order-confirmation',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $woocommerce_templates ) {
					return ! in_array( $template->slug, $woocommerce_templates, true );
				}
			)
		);
	}
}
add_filter( 'get_block_templates', 'talab_mubasher_hide_woocommerce_templates', 10, 3 );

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
					<?php echo esc_html__( 'Order now', 'talab-mubasher' ); ?>
				</button>
			</div>
		</div>
		<?php
	}
}
add_action( 'wp_footer', 'talab_mubasher_render_sticky_buy_bar' );
