<?php
/**
 * Talab Mubasher — Optional Theme Quick-Start Guide (Appearance > Talab Mubasher)
 *
 * Handbook-compliant: no automatic redirect on activation, no intrusive admin notices,
 * no upsells or plugin territory. Only accessible when the user opens Appearance > Talab Mubasher.
 *
 * @package Talab_Mubasher
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'talab_mubasher_register_guide_page' ) ) {
	/**
	 * Registers the optional quick-start page under Appearance.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_register_guide_page() {
		add_theme_page(
			__( 'Talab Mubasher theme guide', 'talab-mubasher' ),
			__( 'Talab Mubasher', 'talab-mubasher' ),
			'edit_theme_options',
			'talab-mubasher-guide',
			'talab_mubasher_render_guide_page'
		);
	}
}
add_action( 'admin_menu', 'talab_mubasher_register_guide_page' );

if ( ! function_exists( 'talab_mubasher_enqueue_admin_guide_css' ) ) {
	/**
	 * Loads the guide stylesheet strictly on Appearance > Talab Mubasher.
	 *
	 * @since 1.0.0
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 */
	function talab_mubasher_enqueue_admin_guide_css( $hook_suffix ) {
		if ( 'appearance_page_talab-mubasher-guide' !== $hook_suffix ) {
			return;
		}

		$theme_version = wp_get_theme()->get( 'Version' );
		$version       = is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '1.0.0';

		wp_enqueue_style(
			'talab-mubasher-admin-guide',
			get_theme_file_uri( 'assets/css/admin-guide.css' ),
			array(),
			$version
		);
	}
}
add_action( 'admin_enqueue_scripts', 'talab_mubasher_enqueue_admin_guide_css' );

if ( ! function_exists( 'talab_mubasher_render_guide_page' ) ) {
	/**
	 * Renders the quick-start guide in wp-admin.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_render_guide_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$site_editor_url = admin_url( 'site-editor.php' );
		$styles_url      = admin_url( 'site-editor.php?path=%2Fwp_global_styles' );
		$templates_url   = admin_url( 'site-editor.php?path=%2Fwp_template' );
		$new_page_url    = admin_url( 'post-new.php?post_type=page' );
		$theme_version   = wp_get_theme()->get( 'Version' );
		?>
		<div class="wrap tm-guide-wrap">
			<div class="tm-guide-card">
				<div class="tm-guide-hero__head">
					<h1><?php echo esc_html__( 'Talab Mubasher quick-start guide', 'talab-mubasher' ); ?></h1>
					<span class="tm-guide-version">
						<?php
						printf(
							/* translators: %s: Theme version number. */
							esc_html__( 'Version %s', 'talab-mubasher' ),
							esc_html( is_string( $theme_version ) ? $theme_version : '1.0.0' )
						);
						?>
					</span>
				</div>
				<p class="tm-guide-lead">
					<?php echo esc_html__( 'All colors, fonts, headers, footers and WooCommerce templates are managed in the Site Editor, with no extra page builders.', 'talab-mubasher' ); ?>
				</p>
				<div class="tm-guide-actions">
					<a class="button button-primary button-hero" href="<?php echo esc_url( $new_page_url ); ?>"><?php echo esc_html__( 'Create a new landing page', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $styles_url ); ?>"><?php echo esc_html__( 'Arabic colors and fonts', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $site_editor_url ); ?>"><?php echo esc_html__( 'Open the Site Editor', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $templates_url ); ?>"><?php echo esc_html__( 'Store and checkout templates', 'talab-mubasher' ); ?></a>
				</div>
			</div>

			<div class="tm-guide-notice">
				<strong><?php echo esc_html__( 'Important before you launch:', 'talab-mubasher' ); ?></strong>
				<?php echo esc_html__( 'The prices, customer reviews and policy texts in the patterns are examples only. Replace them with your real store details, and add the WooCommerce Checkout block or the shortcode of your cash on delivery plugin inside the “Direct order box”.', 'talab-mubasher' ); ?>
			</div>

			<div class="tm-guide-grid">
				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '1. Create a landing page in a minute', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'When you add a new page you can choose from 5 full page patterns (store front page, beauty, electronics, fashion, advertorial). Pick one, then switch the page template in the sidebar to “Single product landing page (no menus)”, or to “Store front page (full header and footer)” for your home page. To use a page as your home page, select it under Settings > Reading.', 'talab-mubasher' ); ?>
					</p>
				</div>

				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '2. Change the colors and the Arabic font', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'In the Site Editor, open Styles to choose from 6 color schemes (including a dark one) and 3 locally hosted Arabic fonts (Cairo, Tajawal and IBM Plex Sans Arabic), with no external font requests.', 'talab-mubasher' ); ?>
					</p>
				</div>

				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '3. Connect your checkout and policy pages', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'You can choose the “Checkout page (distraction-free)” template for any checkout page, even if its URL is in Arabic. The theme also includes a ready-made pattern for shipping and returns policies and one for the order confirmation page.', 'talab-mubasher' ); ?>
					</p>
				</div>
			</div>

			<div class="tm-guide-footer">
				<p>
					<?php echo esc_html__( 'For more examples and updates about Talab Mubasher, visit the official documentation page.', 'talab-mubasher' ); ?>
				</p>
				<a class="button button-secondary" href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-mubasher/' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html__( 'Documentation', 'talab-mubasher' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}
