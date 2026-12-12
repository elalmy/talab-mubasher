<?php
/**
 * Talab Mubasher — Optional Theme Quick-Start Guide (Appearance -> طلب مباشر)
 *
 * Handbook-compliant: no automatic redirect on activation, no intrusive admin notices,
 * no upsells or plugin territory. Only accessible when the user opens Appearance > طلب مباشر.
 *
 * @package Talab_Mubasher
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'talab_mubasher_register_guide_page' ) ) {
	/**
	 * Registers the optional Arabic quick-start page under Appearance.
	 *
	 * @since 1.0.0
	 */
	function talab_mubasher_register_guide_page() {
		add_theme_page(
			__( 'دليل قالب طلب مباشر', 'talab-mubasher' ),
			__( 'طلب مباشر', 'talab-mubasher' ),
			'edit_theme_options',
			'talab-mubasher-guide',
			'talab_mubasher_render_guide_page'
		);
	}
}
add_action( 'admin_menu', 'talab_mubasher_register_guide_page' );

if ( ! function_exists( 'talab_mubasher_enqueue_admin_guide_css' ) ) {
	/**
	 * Loads the guide stylesheet strictly on Appearance -> طلب مباشر.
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
	 * Renders the clean Arabic quick-start guide in wp-admin.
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
					<h1><?php echo esc_html__( 'دليل البدء السريع لقالب طلب مباشر', 'talab-mubasher' ); ?></h1>
					<span class="tm-guide-version">
						<?php
						printf(
							/* translators: %s: Theme version number. */
							esc_html__( 'الإصدار %s', 'talab-mubasher' ),
							esc_html( is_string( $theme_version ) ? $theme_version : '1.0.0' )
						);
						?>
					</span>
				</div>
				<p class="tm-guide-lead">
					<?php echo esc_html__( 'كل إعدادات الألوان والخطوط والهيدر والفوتر وقوالب WooCommerce تُدار مباشرة من محرر الموقع (Site Editor) بدون بُناة صفحات إضافية.', 'talab-mubasher' ); ?>
				</p>
				<div class="tm-guide-actions">
					<a class="button button-primary button-hero" href="<?php echo esc_url( $new_page_url ); ?>"><?php echo esc_html__( 'إنشاء صفحة هبوط جديدة', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $styles_url ); ?>"><?php echo esc_html__( 'الألوان والخطوط العربية', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $site_editor_url ); ?>"><?php echo esc_html__( 'فتح محرر الموقع', 'talab-mubasher' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $templates_url ); ?>"><?php echo esc_html__( 'قوالب المتجر والـ Checkout', 'talab-mubasher' ); ?></a>
				</div>
			</div>

			<div class="tm-guide-notice">
				<strong><?php echo esc_html__( 'تنبيه مهم قبل الإطلاق:', 'talab-mubasher' ); ?></strong>
				<?php echo esc_html__( 'الأسعار وآراء العملاء ونصوص السياسات داخل الأنماط الجاهزة هي أمثلة توضيحية فقط — احرص على استبدالها ببيانات متجرك الفعلية، وإدراج بلوك WooCommerce Checkout أو شورت كود إضافة الدفع عند الاستلام داخل «صندوق الطلب المباشر».', 'talab-mubasher' ); ?>
			</div>

			<div class="tm-guide-grid">
				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '1. أنشئ صفحة هبوط في دقيقة', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'عند الضغط على «إضافة صفحة جديدة» ستظهر لك 4 قوالب كاملة (تجميل، إلكترونيات، أزياء، مقال تسويقي). اختر القالب المناسب، ثم بدّل قالب الصفحة من الشريط الجانبي إلى «صفحة هبوط لمنتج واحد (بدون قوائم)».', 'talab-mubasher' ); ?>
					</p>
				</div>

				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '2. بدّل الألوان والخط العربي', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'من محرر الموقع ← الأنماط (Styles)، يمكنك الاختيار بين 6 تنسيقات ألوان (بينها الوضع الداكن) و3 خطوط عربية محلية (Cairo وTajawal وIBM Plex Sans Arabic) دون تحميل خطوط خارجية.', 'talab-mubasher' ); ?>
					</p>
				</div>

				<div class="tm-guide-step">
					<h2><?php echo esc_html__( '3. اربط صفحة الدفع والسياسات', 'talab-mubasher' ); ?></h2>
					<p>
						<?php echo esc_html__( 'على أي صفحة دفع في متجرك (حتى لو كان رابطها بالعربية)، يمكنك اختيار قالب «صفحة إتمام الطلب (بدون تشتيت)». كما يتضمن القالب نمطًا جاهزًا لسياسات الشحن والاستبدال ونمطًا لصفحة تأكيد الطلب.', 'talab-mubasher' ); ?>
					</p>
				</div>
			</div>

			<div class="tm-guide-footer">
				<p>
					<?php echo esc_html__( 'للمزيد من الأمثلة والتحديثات الخاصة بقالب طلب مباشر، يمكنك زيارة صفحة التوثيق الرسمية.', 'talab-mubasher' ); ?>
				</p>
				<a class="button button-secondary" href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-mubasher/' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html__( 'صفحة التوثيق والشرح', 'talab-mubasher' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}
