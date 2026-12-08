<?php
/**
 * Medexos Surgical Theme Functions.
 *
 * @package Medexos_Surgical
 * @author  Ali Zar
 */

if (!defined('ABSPATH')) {
	exit;
}

define('MEDEXOS_THEME_VERSION', '2.0.7');

require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/widgets.php';
add_action('admin_menu', function () {
	add_theme_page('Medexos Setup', 'Medexos Setup', 'manage_options', 'medexos-setup', function () {
		if (function_exists('medexos_demo_screen')) {
			medexos_demo_screen();
			return;
		}
		echo '<div class="wrap"><h1>Medexos Setup</h1><p>' . esc_html(defined('MEDEXOS_CORE_CONFLICT')
			? MEDEXOS_CORE_CONFLICT
			: __('Upload and activate the regular Medexos Core ZIP under Plugins → Add New → Upload Plugin. Then return here to import the demo.', 'medexos')) . '</p></div>';
	});
});

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('custom-logo', array(
		'height'      => 100,
		'width'       => 280,
		'flex-height' => true,
		'flex-width'  => true,
	));
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
	register_nav_menus(array(
		'primary' => __('Primary navigation (Desktop)', 'medexos'),
		'mobile'  => __('Mobile navigation (Optional override)', 'medexos'),
		'footer'  => __('Footer navigation', 'medexos'),
	));
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'medexos-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style('medexos', get_stylesheet_uri(), array('medexos-fonts'), MEDEXOS_THEME_VERSION);
	wp_enqueue_style(
		'medexos-layout',
		get_template_directory_uri() . '/assets/reference-layout.css',
		array('medexos'),
		MEDEXOS_THEME_VERSION
	);
	wp_enqueue_script(
		'medexos-menu',
		get_template_directory_uri() . '/assets/menu.js',
		array(),
		MEDEXOS_THEME_VERSION,
		true
	);
});

/**
 * Verified social profile URLs sourced from Theme Options.
 */
function medexos_instagram_url() {
	return (string) medexos_get_option('instagram_url', 'https://www.instagram.com/medexossurgical/');
}

function medexos_linkedin_url() {
	return (string) medexos_get_option('linkedin_url', 'https://www.linkedin.com/company/medexos-surgical-enterprises/');
}

/**
 * Resolves the Catalogue Downloads CTA URL from Theme Options.
 *
 * @return string
 */
function medexos_catalogue_downloads_url() {
	$raw = (string) medexos_get_option('catalogue_btn_url', '/portfolio/');
	return medexos_resolve_option_link($raw, 'portfolio');
}

/**
 * Returns the desktop and mobile logo URLs from Theme Options / Custom Logo.
 *
 * @return array{desktop: string, mobile: string}
 */
function medexos_get_logo_urls() {
	$opts    = medexos_get_theme_options();
	$default = get_template_directory_uri() . '/assets/logo.png';

	$desktop = medexos_resolve_media_url($opts['desktop_logo_id'], $opts['desktop_logo_url']);
	if ($desktop === '' && has_custom_logo()) {
		$desktop = (string) wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full');
	}
	if ($desktop === '') {
		$desktop = $default;
	}

	$mobile = medexos_resolve_media_url($opts['mobile_logo_id'], $opts['mobile_logo_url']);

	return array(
		'desktop' => $desktop,
		'mobile'  => $mobile,
	);
}

/**
 * Returns the Homepage Hero image data from Theme Options (defaulting to
 * the packaged text-free grayscale hero medexos-homepage-hero-clean.png).
 *
 * @return array{url: string, alt: string, focal_desktop: string, focal_mobile: string}
 */
function medexos_hero_image_data() {
	$opts    = medexos_get_theme_options();
	$default = get_template_directory_uri() . '/assets/medexos-homepage-hero-clean.png';
	$url     = medexos_resolve_media_url($opts['hero_image_id'], $opts['hero_image_url']);
	if ($url === '') {
		$url = $default;
	}

	return array(
		'url'           => $url,
		'alt'           => (string) $opts['hero_image_alt'],
		'focal_desktop' => (string) $opts['hero_focal_desktop'],
		'focal_mobile'  => (string) $opts['hero_focal_mobile'],
	);
}

/**
 * Returns catalogue definitions from the Medexos Core MU-plugin when active.
 *
 * @return array<string, array<string, mixed>>
 */
function medexos_items() {
	return function_exists('medexos_catalogues') ? medexos_catalogues() : array();
}

/**
 * Resolves a Medexos inner page URL by slug, using the published page permalink
 * when available and falling back cleanly to the expected root slug URL.
 *
 * @param string $slug Page slug without leading/trailing slashes.
 * @return string
 */
function medexos_page_url($slug) {
	$clean_slug = trim((string) $slug, '/');
	if ($clean_slug === '') {
		return home_url('/');
	}

	$page = get_page_by_path($clean_slug);
	if ($page && $page->post_status === 'publish') {
		return get_permalink($page);
	}

	return home_url('/' . $clean_slug . '/');
}

/**
 * Returns the permalink for a legal page only when it exists and is published.
 *
 * @param string $slug Legal page slug.
 * @return string Empty string if draft or missing.
 */
function medexos_published_page_url($slug) {
	$clean_slug = trim((string) $slug, '/');
	$page       = get_page_by_path($clean_slug);

	if ($page && $page->post_status === 'publish') {
		return get_permalink($page);
	}

	return '';
}

/**
 * Checks whether the current request matches any of the supplied page slugs.
 *
 * @param array<int, string> $slugs List of page slugs (use '' for front page).
 * @return bool
 */
function medexos_is_active_slug($slugs) {
	foreach ((array) $slugs as $slug) {
		if ($slug === '' && is_front_page()) {
			return true;
		}
		if ($slug !== '' && is_page($slug)) {
			return true;
		}
	}

	return false;
}

/**
 * Detects whether the current page uses the Medexos Full Width template or Elementor.
 *
 * @return bool
 */
function medexos_uses_page_builder() {
	$post_id = get_queried_object_id();

	// If the static homepage relies on Medexos Elementor widgets but Medexos Core MU is not loaded,
	// fall back to front-page.php so the homepage never renders blank.
	if ($post_id && is_front_page() && !defined('MEDEXOS_MU_CORE_LOADED')) {
		$raw_el = (string) get_post_meta($post_id, '_elementor_data', true);
		if ($raw_el !== '' && strpos($raw_el, '"widgetType":"medexos-') !== false) {
			return false;
		}
	}

	if (!$post_id || !did_action('elementor/loaded')) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get($post_id);

	return $document && $document->is_built_with_elementor() && !empty($document->get_elements_data());
}

/**
 * Checks whether a registered sidebar contains user-configured widgets rather than
 * only WordPress's auto-migrated default starter blocks (Search, Recent Posts,
 * Recent Comments, Archives, Categories).
 *
 * @param string $sidebar_id Registered sidebar ID.
 * @return bool
 */
function medexos_sidebar_has_real_widgets($sidebar_id) {
	if (!is_active_sidebar($sidebar_id)) {
		return false;
	}

	$sidebars = wp_get_sidebars_widgets();
	$widgets  = isset($sidebars[$sidebar_id]) && is_array($sidebars[$sidebar_id]) ? $sidebars[$sidebar_id] : array();
	if (empty($widgets)) {
		return false;
	}

	$block_widgets = (array) get_option('widget_block', array());
	foreach ($widgets as $widget_id) {
		if (strpos((string) $widget_id, 'block-') !== 0) {
			return true;
		}
		$num = (int) substr((string) $widget_id, 6);
		if (!isset($block_widgets[$num]['content'])) {
			continue;
		}
		$content = trim((string) $block_widgets[$num]['content']);
		$is_wp_starter = (
			strpos($content, '<!-- wp:archives') !== false ||
			strpos($content, '<!-- wp:categories') !== false ||
			strpos($content, '<!-- wp:latest-posts') !== false ||
			strpos($content, '<!-- wp:latest-comments') !== false ||
			strpos($content, '<!-- wp:search') !== false
		);
		if (!$is_wp_starter) {
			return true;
		}
	}

	return false;
}

/**
 * Sanitizes the Customizer WhatsApp phone number to digits only.
 *
 * @param mixed $value Raw Customizer value.
 * @return string
 */
function medexos_sanitize_whatsapp_number($value) {
	return preg_replace('/[^0-9]/', '', (string) $value);
}

add_action('customize_register', function ($customizer) {
	$customizer->add_section('medexos_contact', array(
		'title'       => __('Medexos Contact', 'medexos'),
		'description' => __('Synced automatically with Appearance -> Medexos Theme Options.', 'medexos'),
	));
	$customizer->add_setting('medexos_whatsapp_number', array(
		'default'           => '923296324928',
		'sanitize_callback' => 'medexos_sanitize_whatsapp_number',
	));
	$customizer->add_control('medexos_whatsapp_number', array(
		'section'     => 'medexos_contact',
		'label'       => __('WhatsApp number (with country code)', 'medexos'),
		'description' => __('Leave blank to hide the button. Also configurable in Appearance -> Medexos Theme Options.', 'medexos'),
		'type'        => 'tel',
	));
});

/**
 * Builds the WhatsApp enquiry link from Theme Options (migrated from Customizer).
 *
 * @return string
 */
function medexos_whatsapp_url() {
	$opts = medexos_get_theme_options();
	if (empty($opts['show_whatsapp_btn'])) {
		return '';
	}
	$number = medexos_sanitize_whatsapp_number($opts['whatsapp_number']);

	return preg_match('/^[1-9][0-9]{7,14}$/D', $number) ? 'https://wa.me/' . $number : '';
}

add_filter('body_class', function ($classes) {
	if (is_page() && medexos_uses_page_builder()) {
		$classes[] = 'medexos-builder-page';
	}
	if (medexos_get_option('sticky_header', 1)) {
		$classes[] = 'has-sticky-header';
	}

	return $classes;
});

/**
 * Inline SVG icons used in header, top strip, and CTA controls.
 */
function medexos_arrow_icon_svg() {
	return '<svg class="arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';
}

function medexos_chevron_icon_svg() {
	return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>';
}

function medexos_whatsapp_icon_svg() {
	return '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.5 11.8a8.5 8.5 0 0 1-12.7 7.4L3 20.5l1.3-4.6a8.5 8.5 0 1 1 16.2-4.1Z"/><path d="M8.1 8.1c.5 3.6 2.2 5.4 5.9 6.5.7.2 1.5-.3 1.8-1l.2-.6-2.2-1.1-.8 1c-1.3-.6-2.3-1.6-2.8-2.9l.9-.8L10 7l-.6.1c-.7.2-1.3.5-1.3 1Z"/></svg>';
}

function medexos_instagram_icon_svg() {
	return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';
}

function medexos_linkedin_icon_svg() {
	return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6Z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>';
}

function medexos_download_icon_svg() {
	return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
}

function medexos_phone_icon_svg() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
}

function medexos_mail_icon_svg() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';
}

function medexos_pin_icon_svg() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
}

function medexos_clock_icon_svg() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>';
}

/**
 * Renders the theme's configurable header markup (shared by header.php and the Medexos Header widget).
 *
 * @param array<string, mixed> $overrides Optional widget-level overrides.
 * @return string
 */
function medexos_render_header_component($overrides = array()) {
	$opts          = medexos_get_theme_options();
	$logos         = medexos_get_logo_urls();
	$chevron       = medexos_chevron_icon_svg();
	$show_top_bar  = isset($overrides['show_top_bar']) ? (bool) $overrides['show_top_bar'] : !empty($opts['show_top_bar']);
	$show_contact  = isset($overrides['show_top_bar_contact']) ? (bool) $overrides['show_top_bar_contact'] : !empty($opts['show_top_bar_contact']);
	$show_social   = isset($overrides['show_social_icons']) ? (bool) $overrides['show_social_icons'] : !empty($opts['show_social_icons']);
	$show_cat_btn  = isset($overrides['show_catalogue_btn']) ? (bool) $overrides['show_catalogue_btn'] : !empty($opts['show_catalogue_btn']);
	$show_whatsapp = isset($overrides['show_whatsapp_btn']) ? (bool) $overrides['show_whatsapp_btn'] : !empty($opts['show_whatsapp_btn']);
	$sticky        = isset($overrides['sticky_header']) ? (bool) $overrides['sticky_header'] : !empty($opts['sticky_header']);
	$cat_label     = !empty($overrides['catalogue_btn_label']) ? (string) $overrides['catalogue_btn_label'] : (string) $opts['catalogue_btn_label'];
	$cat_url       = !empty($overrides['catalogue_btn_url']) ? medexos_resolve_option_link($overrides['catalogue_btn_url'], 'portfolio') : medexos_catalogue_downloads_url();
	$wa_label      = !empty($overrides['whatsapp_label']) ? (string) $overrides['whatsapp_label'] : (string) $opts['whatsapp_label'];
	$wa_url        = $show_whatsapp ? medexos_whatsapp_url() : '';
	$ig_url        = medexos_instagram_url();
	$li_url        = medexos_linkedin_url();
	$phone_clean   = preg_replace('/[^0-9+]/', '', (string) $opts['phone']);
	$menu_slug     = !empty($overrides['menu_slug']) ? sanitize_text_field((string) $overrides['menu_slug']) : '';
	$nav_id        = !empty($overrides['nav_id']) ? sanitize_html_class((string) $overrides['nav_id']) : 'primary-nav';

	$catalogue_slugs = array(
		'orthopedic-spinal-instruments'    => __('Orthopedic & Spinal Instruments', 'medexos'),
		'ophthalmic-instruments'           => __('Ophthalmic Instruments', 'medexos'),
		'laryngoscopes'                    => __('Laryngoscopes', 'medexos'),
		'liposuction-cannulas-accessories' => __('Liposuction Cannulas & Accessories', 'medexos'),
		'plastic-surgery-instruments'      => __('Plastic Surgery Instruments', 'medexos'),
		'retractor-systems'                => __('Retractor Systems', 'medexos'),
		'veterinary-orthopedic-implants'   => __('Veterinary Orthopedic Implants', 'medexos'),
	);

	ob_start();
	?>
	<div class="mx-site-header-shell<?php echo $sticky ? ' is-sticky' : ''; ?>">
		<?php if ($show_top_bar) : ?>
			<div class="top-bar" aria-label="<?php esc_attr_e('Direct contact, social profiles, and catalogue downloads', 'medexos'); ?>">
				<div class="top-bar-inner">
					<div class="top-bar-meta">
						<?php if ($show_contact && !empty($opts['phone'])) : ?>
							<a class="top-bar-link" href="<?php echo esc_url('tel:' . $phone_clean); ?>"><?php echo esc_html($opts['phone']); ?></a>
						<?php endif; ?>
						<?php if ($show_contact && !empty($opts['email'])) : ?>
							<a class="top-bar-link" href="<?php echo esc_url('mailto:' . $opts['email']); ?>"><?php echo esc_html($opts['email']); ?></a>
						<?php endif; ?>
					</div>
					<div class="top-bar-right">
						<?php if ($show_social && ($ig_url !== '' || $li_url !== '')) : ?>
							<div class="top-social" aria-label="<?php esc_attr_e('Medexos social profiles', 'medexos'); ?>">
								<?php if ($ig_url !== '') : ?>
									<a class="top-social-link" href="<?php echo esc_url($ig_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Medexos Surgical on Instagram', 'medexos'); ?>">
										<?php echo medexos_instagram_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endif; ?>
								<?php if ($li_url !== '') : ?>
									<a class="top-social-link" href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Medexos Surgical Enterprises on LinkedIn', 'medexos'); ?>">
										<?php echo medexos_linkedin_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php if ($show_cat_btn) : ?>
							<a class="top-downloads-btn" href="<?php echo esc_url($cat_url); ?>">
								<?php echo medexos_download_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html($cat_label); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<header class="header wrap">
			<a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
				<img class="brand-logo-desktop" src="<?php echo esc_url($logos['desktop']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
				<?php if ($logos['mobile'] !== '') : ?>
					<img class="brand-logo-mobile" src="<?php echo esc_url($logos['mobile']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
				<?php endif; ?>
			</a>

			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($nav_id); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true" focusable="false">
					<path d="M4 7h16"/>
					<path d="M4 12h16"/>
					<path d="M4 17h16"/>
				</svg>
				<span><?php esc_html_e('Menu', 'medexos'); ?></span>
			</button>

			<nav aria-label="<?php esc_attr_e('Primary navigation', 'medexos'); ?>" id="<?php echo esc_attr($nav_id); ?>" class="mx-primary-nav">
				<?php
				if ($menu_slug !== '') {
					wp_nav_menu(array(
						'menu'       => $menu_slug,
						'container'  => false,
						'menu_class' => 'nav',
					));
				} elseif (has_nav_menu('primary') || has_nav_menu('mobile')) {
					$use_mobile_menu = has_nav_menu('mobile') && get_nav_menu_locations()['mobile'] !== (get_nav_menu_locations()['primary'] ?? 0);
					wp_nav_menu(array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => $use_mobile_menu ? 'nav mx-desktop-menu' : 'nav',
						'fallback_cb'    => false,
					));
					if ($use_mobile_menu) {
						wp_nav_menu(array(
							'theme_location' => 'mobile',
							'container'      => false,
							'menu_class'     => 'nav mx-mobile-menu',
							'fallback_cb'    => false,
						));
					}
				} else {
					$home_active           = medexos_is_active_slug(array(''));
					$about_active          = medexos_is_active_slug(array('who-we-are'));
					$quality_active        = medexos_is_active_slug(array('quality'));
					$about_group_active    = $about_active || $quality_active;
					$prof_active           = medexos_is_active_slug(array('for-professionals'));
					$b2b_active            = medexos_is_active_slug(array('for-b2b-sales'));
					$partner_active        = medexos_is_active_slug(array('b2b-partnerships'));
					$solutions_active      = $prof_active || $b2b_active || $partner_active;
					$portfolio_active      = medexos_is_active_slug(array('portfolio'));
					$catalogue_item_active = medexos_is_active_slug(array_keys($catalogue_slugs));
					$catalogue_group_on    = $portfolio_active || $catalogue_item_active;
					$contact_active        = medexos_is_active_slug(array('contact'));
					?>
					<ul class="nav">
						<li class="<?php echo $home_active ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url(home_url('/')); ?>"<?php echo $home_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Home', 'medexos'); ?></a>
						</li>
						<li class="menu-item-has-children <?php echo $about_group_active ? 'current-menu-ancestor' : ''; ?>">
							<a href="<?php echo esc_url(medexos_page_url('who-we-are')); ?>"<?php echo $about_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('About', 'medexos'); ?></a>
							<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle About submenu', 'medexos'); ?>">
								<?php echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<ul class="sub-menu">
								<li class="<?php echo $about_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url(medexos_page_url('who-we-are')); ?>"<?php echo $about_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('About Medexos', 'medexos'); ?></a>
								</li>
								<li class="<?php echo $quality_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url(medexos_page_url('quality')); ?>"<?php echo $quality_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Quality', 'medexos'); ?></a>
								</li>
							</ul>
						</li>
						<li class="menu-item-has-children <?php echo $solutions_active ? 'current-menu-ancestor' : ''; ?>">
							<a href="<?php echo esc_url(medexos_page_url('for-professionals')); ?>"><?php esc_html_e('Solutions', 'medexos'); ?></a>
							<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle Solutions submenu', 'medexos'); ?>">
								<?php echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<ul class="sub-menu">
								<li class="<?php echo $prof_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url(medexos_page_url('for-professionals')); ?>"<?php echo $prof_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('For Professionals', 'medexos'); ?></a>
								</li>
								<li class="<?php echo $b2b_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url(medexos_page_url('for-b2b-sales')); ?>"<?php echo $b2b_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('For B2B / Sales', 'medexos'); ?></a>
								</li>
								<li class="<?php echo $partner_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url(medexos_page_url('b2b-partnerships')); ?>"<?php echo $partner_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('B2B Partnerships', 'medexos'); ?></a>
								</li>
							</ul>
						</li>
						<li class="menu-item-has-children <?php echo $catalogue_group_on ? 'current-menu-ancestor' : ''; ?>">
							<a href="<?php echo esc_url($cat_url); ?>"<?php echo $portfolio_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Catalogues', 'medexos'); ?></a>
							<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle Catalogues submenu', 'medexos'); ?>">
								<?php echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<ul class="sub-menu">
								<li class="<?php echo $portfolio_active ? 'current-menu-item' : ''; ?>">
									<a href="<?php echo esc_url($cat_url); ?>"<?php echo $portfolio_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('All 7 Catalogues', 'medexos'); ?></a>
								</li>
								<?php foreach ($catalogue_slugs as $cat_slug => $cat_item_label) : ?>
									<?php $is_cat = medexos_is_active_slug(array($cat_slug)); ?>
									<li class="<?php echo $is_cat ? 'current-menu-item' : ''; ?>">
										<a href="<?php echo esc_url(medexos_page_url($cat_slug)); ?>"<?php echo $is_cat ? ' aria-current="page"' : ''; ?>><?php echo esc_html($cat_item_label); ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</li>
						<li class="<?php echo $contact_active ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url(medexos_page_url('contact')); ?>"<?php echo $contact_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Contact', 'medexos'); ?></a>
						</li>
					</ul>
					<?php
				}
				?>
			</nav>

			<?php if ($wa_url !== '') : ?>
				<a class="button medexos-whatsapp" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
					<span><?php echo esc_html($wa_label); ?></span>
					<?php echo medexos_whatsapp_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>
		</header>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Renders the theme's configurable footer markup (shared by footer.php and the Medexos Footer widget).
 * Automatically uses populated Footer Columns 1–4 widget areas (hiding empty areas), or renders
 * complete Theme Options defaults immediately on activation.
 *
 * @param array<string, mixed> $overrides Optional widget-level overrides.
 * @return string
 */
function medexos_render_footer_component($overrides = array()) {
	$opts             = medexos_get_theme_options();
	$whatsapp_url     = medexos_whatsapp_url();
	$wa_label         = (string) $opts['whatsapp_label'];
	$ig_url           = medexos_instagram_url();
	$li_url           = medexos_linkedin_url();
	$phone_clean      = preg_replace('/[^0-9+]/', '', (string) $opts['phone']);
	$footer_logo      = medexos_resolve_media_url($opts['footer_logo_id'], $opts['footer_logo_url']);
	$summary          = !empty($overrides['company_summary']) ? (string) $overrides['company_summary'] : (string) $opts['footer_company_summary'];
	$show_contact     = isset($overrides['show_contact']) ? (bool) $overrides['show_contact'] : !empty($opts['footer_show_contact']);
	$columns          = !empty($overrides['columns']) ? absint($overrides['columns']) : absint($opts['footer_columns']);
	$use_widget_areas = !isset($overrides['use_widget_areas']) || !empty($overrides['use_widget_areas']);
	$copyright_raw    = !empty($overrides['copyright']) ? (string) $overrides['copyright'] : (string) $opts['footer_copyright'];
	$copyright        = str_replace('{year}', gmdate('Y'), $copyright_raw);
	$legal_notice_url = medexos_published_page_url('legal-notice');
	$privacy_url      = get_privacy_policy_url() ? get_privacy_policy_url() : medexos_published_page_url('privacy-policy');
	$terms_url        = medexos_published_page_url('terms-and-conditions');

	// Detect active footer widget areas (1–4) and hide empty ones (or unmodified WP starter widgets) automatically.
	$active_sidebars = array();
	if ($use_widget_areas) {
		for ($i = 1; $i <= 4; $i++) {
			$sid = 'medexos-footer-' . $i;
			if (medexos_sidebar_has_real_widgets($sid)) {
				$active_sidebars[] = $sid;
			}
		}
	}

	$grid_cols = !empty($active_sidebars) ? count($active_sidebars) : (in_array($columns, array(2, 3, 4), true) ? $columns : 4);

	ob_start();
	?>
	<footer class="footer">
		<div class="footer-inner footer-cols-<?php echo esc_attr((string) $grid_cols); ?>">
			<?php if (!empty($active_sidebars)) : ?>
				<?php foreach ($active_sidebars as $sid) : ?>
					<div class="footer-widget-col">
						<?php dynamic_sidebar($sid); ?>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<div>
					<?php if ($footer_logo !== '') : ?>
						<img class="footer-logo-img" src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
					<?php else : ?>
						<p class="footer-brand">MEDEXOS SURGICAL ENTERPRISES</p>
					<?php endif; ?>
					<?php if ($summary !== '') : ?>
						<p class="footer-tagline"><?php echo esc_html($summary); ?></p>
					<?php endif; ?>
					<?php if ($show_contact && !empty($opts['address'])) : ?>
						<address class="footer-address"><?php echo nl2br(esc_html($opts['address'])); ?></address>
					<?php endif; ?>
					<?php if ($ig_url !== '' || $li_url !== '') : ?>
						<div class="footer-social">
							<?php if ($ig_url !== '') : ?>
								<a class="top-social-link" href="<?php echo esc_url($ig_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Medexos Surgical on Instagram', 'medexos'); ?>">
									<?php echo medexos_instagram_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php if ($li_url !== '') : ?>
								<a class="top-social-link" href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Medexos Surgical Enterprises on LinkedIn', 'medexos'); ?>">
									<?php echo medexos_linkedin_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<div>
					<p class="footer-heading"><?php esc_html_e('Company', 'medexos'); ?></p>
					<?php if (has_nav_menu('footer')) :
						wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1, 'fallback_cb' => false));
					else : ?>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'medexos'); ?></a></li>
						<li><a href="<?php echo esc_url(medexos_page_url('who-we-are')); ?>"><?php esc_html_e('About Medexos', 'medexos'); ?></a></li>
						<li><a href="<?php echo esc_url(medexos_page_url('quality')); ?>"><?php esc_html_e('Quality', 'medexos'); ?></a></li>
						<li><a href="<?php echo esc_url(medexos_catalogue_downloads_url()); ?>"><?php echo esc_html($opts['catalogue_btn_label']); ?></a></li>
						<li><a href="<?php echo esc_url(medexos_page_url('contact')); ?>"><?php esc_html_e('Contact', 'medexos'); ?></a></li>
					</ul>
					<?php endif; ?>
				</div>

				<?php if ($grid_cols >= 3) : ?>
					<div>
						<p class="footer-heading"><?php esc_html_e('Solutions', 'medexos'); ?></p>
						<ul class="footer-links">
							<li><a href="<?php echo esc_url(medexos_page_url('for-professionals')); ?>"><?php esc_html_e('For Professionals', 'medexos'); ?></a></li>
							<li><a href="<?php echo esc_url(medexos_page_url('for-b2b-sales')); ?>"><?php esc_html_e('For B2B / Sales', 'medexos'); ?></a></li>
							<li><a href="<?php echo esc_url(medexos_page_url('b2b-partnerships')); ?>"><?php esc_html_e('B2B Partnerships', 'medexos'); ?></a></li>
							<li><a href="<?php echo esc_url(medexos_page_url('portfolio')); ?>"><?php esc_html_e('All 7 Catalogues', 'medexos'); ?></a></li>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ($grid_cols >= 4 && $show_contact) : ?>
					<div>
						<p class="footer-heading"><?php esc_html_e('Direct Contact', 'medexos'); ?></p>
						<ul class="footer-links">
							<?php if (!empty($opts['email'])) : ?>
								<li><a href="<?php echo esc_url('mailto:' . $opts['email']); ?>"><?php echo esc_html($opts['email']); ?></a></li>
							<?php endif; ?>
							<?php if (!empty($opts['phone'])) : ?>
								<li><a href="<?php echo esc_url('tel:' . $phone_clean); ?>"><?php echo esc_html($opts['phone']); ?></a></li>
							<?php endif; ?>
							<?php if (!empty($opts['opening_hours'])) : ?>
								<li><?php echo esc_html($opts['opening_hours']); ?></li>
							<?php endif; ?>
							<?php if ($whatsapp_url !== '') : ?>
								<li><a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wa_label); ?></a></li>
							<?php endif; ?>
							<li><a href="<?php echo esc_url(add_query_arg('enquiry', 'quote', medexos_page_url('contact'))); ?>"><?php esc_html_e('Request a Quotation', 'medexos'); ?></a></li>
						</ul>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="footer-bottom">
			<span><?php echo esc_html($copyright); ?></span>
			<div class="footer-legal">
				<?php if ($legal_notice_url) : ?>
					<a href="<?php echo esc_url($legal_notice_url); ?>"><?php esc_html_e('Legal Notice', 'medexos'); ?></a>
				<?php endif; ?>
				<?php if ($privacy_url) : ?>
					<a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'medexos'); ?></a>
				<?php endif; ?>
				<?php if ($terms_url) : ?>
					<a href="<?php echo esc_url($terms_url); ?>"><?php esc_html_e('Terms and Conditions', 'medexos'); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</footer>
	<?php
	return (string) ob_get_clean();
}

/**
 * Renders the surgical catalogues grid.
 * Uses the Medexos Core MU-plugin's medexos_catalogues() when active and falls back
 * gracefully to core Medexos instrument ranges when the MU-plugin is not yet installed.
 *
 * @param array<string, mixed> $args Optional rendering arguments (slugs, columns, cta_label, show_meta).
 * @return string
 */
function medexos_render_catalogues_grid($args = array()) {
	$args        = is_array($args) ? $args : array();
	$items       = medexos_items();
	$arrow       = medexos_arrow_icon_svg();
	$contact_url = medexos_page_url('contact');
	$columns     = !empty($args['columns']) ? absint($args['columns']) : 3;
	$cta_label   = !empty($args['cta_label']) ? (string) $args['cta_label'] : __('View catalogue & request PDF', 'medexos');
	$show_meta   = !isset($args['show_meta']) || !empty($args['show_meta']);
	$filter_slug = !empty($args['slugs']) && is_array($args['slugs']) ? array_map('sanitize_key', $args['slugs']) : array();

	if (!empty($filter_slug) && !empty($items)) {
		$items = array_intersect_key($items, array_flip($filter_slug));
	}

	$grid_class = 'grid medexos-catalogue-grid mx-cols-' . max(1, min(4, $columns));

	ob_start();

	if (!empty($items) && is_array($items)) :
		?>
		<div class="<?php echo esc_attr($grid_class); ?>">
			<?php
			foreach ($items as $key => $item) :
				$title       = isset($item['title']) ? (string) $item['title'] : (string) $key;
				$description = !empty($item['description']) ? (string) $item['description'] : '';
				$edition     = !empty($item['pages_count']) ? (string) $item['pages_count'] : '';
				$page        = get_page_by_path($key);
				$has_cover   = function_exists('medexos_asset_url');
				$target_url  = ($page && $page->post_status === 'publish') ? get_permalink($page) : home_url('/' . $key . '/');
				?>
				<article class="card">
					<div class="card-media">
						<?php if ($has_cover) : ?>
							<img src="<?php echo esc_url(medexos_asset_url('covers/' . $key . '.jpg')); ?>" alt="<?php echo esc_attr($title . ' catalogue cover'); ?>" loading="lazy">
						<?php else : ?>
							<div class="card-emblem" aria-hidden="true">
								<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><path d="M8 7h6"/><path d="M8 11h8"/></svg>
								<span class="card-emblem-code"><?php esc_html_e('CATALOGUE', 'medexos'); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<div class="card-body">
						<?php if ($show_meta && $edition !== '') : ?>
							<span class="spec-series-code"><?php echo esc_html($edition); ?></span>
						<?php endif; ?>
						<h3><?php echo esc_html($title); ?></h3>
						<?php if ($description !== '') : ?>
							<p><?php echo esc_html($description); ?></p>
						<?php endif; ?>
						<a class="card-link" href="<?php echo esc_url($target_url); ?>">
							<?php echo esc_html($cta_label); ?>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	else :
		$fallback_ranges = array(
			array(
				'code'        => 'RANGE 01',
				'title'       => __('Orthopedic & Spinal Instruments', 'medexos'),
				'description' => __('Kerrison bone punches, cervical laminectomy punches, and spinal disc rongeurs for orthopedic procedures.', 'medexos'),
				'icon'        => '<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.12 15.88"/><path d="M14.47 14.48 20 20"/><path d="M8.12 8.12 12 12"/></svg>',
			),
			array(
				'code'        => 'RANGE 02',
				'title'       => __('Ophthalmic & Plastic Surgery', 'medexos'),
				'description' => __('Titanium micro-forceps, needle holders, dissecting scissors, and rhinoplasty instruments.', 'medexos'),
				'icon'        => '<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
			),
			array(
				'code'        => 'RANGE 03',
				'title'       => __('Laryngoscopes, Cannulas & Retractors', 'medexos'),
				'description' => __('Fiber optic and conventional laryngoscopes, liposuction cannulas, and self-retaining retractor systems.', 'medexos'),
				'icon'        => '<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><path d="M8 7h6"/><path d="M8 11h8"/></svg>',
			),
			array(
				'code'        => 'RANGE 04',
				'title'       => __('Veterinary Orthopedic Implants', 'medexos'),
				'description' => __('Titanium TTA cages, plates, forks, bone anchors, tubular and locking plates, and orthopedic screws.', 'medexos'),
				'icon'        => '<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/><rect x="3" y="3" width="18" height="18" rx="4"/></svg>',
			),
		);
		?>
		<div class="<?php echo esc_attr($grid_class); ?>">
			<?php foreach ($fallback_ranges as $range) : ?>
				<article class="card">
					<div class="card-media">
						<div class="card-emblem" aria-hidden="true">
							<?php echo $range['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="card-emblem-code"><?php echo esc_html($range['code']); ?></span>
						</div>
					</div>
					<div class="card-body">
						<h3><?php echo esc_html($range['title']); ?></h3>
						<p><?php echo esc_html($range['description']); ?></p>
						<a class="card-link" href="<?php echo esc_url($contact_url); ?>">
							<?php esc_html_e('Request catalogue', 'medexos'); ?>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="catalogue-fallback-note">
			<?php esc_html_e('All 7 downloadable catalogue editions publish here automatically when the Medexos Core must-use plugin is installed. Contact our team directly for full product catalogues.', 'medexos'); ?>
		</p>
		<?php
	endif;

	return (string) ob_get_clean();
}

if (!shortcode_exists('medexos_catalogues')) {
	add_shortcode('medexos_catalogues', 'medexos_render_catalogues_grid');
}
