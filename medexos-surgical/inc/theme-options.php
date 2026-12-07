<?php
/**
 * Medexos Surgical — Appearance -> Medexos Theme Options, Header/Footer Layout Manager,
 * Live Branding CSS Variables, Customizer WhatsApp Migration, and Validated JSON Export/Import.
 *
 * @package Medexos_Surgical
 * @author  Ali Zar
 */

if (!defined('ABSPATH')) {
	exit;
}

define('MEDEXOS_OPTIONS_KEY', 'medexos_theme_options');
define('MEDEXOS_OPTIONS_SCHEMA_VERSION', '1.0.0');

/**
 * Returns canonical default Theme Options.
 * Uses the packaged text-free grayscale hero (medexos-homepage-hero-clean.png)
 * and verified Medexos Surgical Enterprises contact and social details.
 *
 * @return array<string, mixed>
 */
function medexos_default_theme_options() {
	$theme_assets = get_template_directory_uri() . '/assets/';

	return array(
		// Branding
		'desktop_logo_id'            => 0,
		'desktop_logo_url'           => $theme_assets . 'logo.png',
		'mobile_logo_id'             => 0,
		'mobile_logo_url'            => '',
		'color_navy'                 => '#07466b',
		'color_navy_deep'            => '#062c48',
		'color_crimson'              => '#a3192a',
		'color_surface'              => '#eaf1fa',
		'color_ink'                  => '#1e2c3a',
		'font_display'               => 'Plus Jakarta Sans',
		'font_body'                  => 'DM Sans',
		'base_font_size'             => 16,

		// Header
		'show_top_bar'               => 1,
		'show_top_bar_contact'       => 1,
		'sticky_header'              => 1,
		'show_catalogue_btn'         => 1,
		'catalogue_btn_label'        => 'Catalogue Downloads',
		'catalogue_btn_url'          => '/portfolio/',
		'show_social_icons'          => 1,
		'instagram_url'              => 'https://www.instagram.com/medexossurgical/',
		'linkedin_url'               => 'https://www.linkedin.com/company/medexos-surgical-enterprises/',

		// Contact
		'phone'                      => '+92 329 6324928',
		'email'                      => 'info@medexossurgical.com',
		'address'                    => 'Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan',
		'opening_hours'              => '',
		'whatsapp_number'            => '923296324928',
		'whatsapp_label'             => 'WhatsApp Enquiry',
		'show_whatsapp_btn'          => 1,

		// Homepage Hero
		'hero_image_id'              => 0,
		'hero_image_url'             => $theme_assets . 'medexos-homepage-hero-clean.png',
		'hero_image_alt'             => 'Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings',
		'hero_focal_desktop'         => '56% center',
		'hero_focal_mobile'          => 'center center',

		// Footer
		'footer_logo_id'             => 0,
		'footer_logo_url'            => '',
		'footer_company_summary'     => 'Surgical instruments and veterinary orthopedic implants for healthcare professionals, distributors, and B2B partners.',
		'footer_show_contact'        => 1,
		'footer_columns'             => 4,
		'footer_copyright'           => '© {year} Medexos Surgical Enterprises',

		// Header & Footer Layout Manager (0 = Theme Default, >0 = medexos_layout or elementor_library post ID)
		'header_layout_global'       => 0,
		'header_layout_home'         => 0,
		'header_layout_catalogue'    => 0,
		'footer_layout_global'       => 0,
		'footer_layout_home'         => 0,
		'footer_layout_catalogue'    => 0,
	);
}

/**
 * Allowed font families for safe CSS output.
 *
 * @return array<string, string>
 */
function medexos_allowed_fonts() {
	return array(
		'Plus Jakarta Sans' => "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		'DM Sans'           => "'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		'Inter'             => "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		'Source Sans 3'     => "'Source Sans 3', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		'System UI'         => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
	);
}

/**
 * Allowed focal point positions for the homepage hero image.
 *
 * @return array<string, string>
 */
function medexos_allowed_focal_positions() {
	return array(
		'56% center'    => __('Balanced Instrument Focus (56% center — Recommended)', 'medexos'),
		'center center' => __('Center (center center)', 'medexos'),
		'left center'   => __('Left Technical Drawings (left center)', 'medexos'),
		'right center'  => __('Right Instrument Joint (right center)', 'medexos'),
		'center top'    => __('Top Center (center top)', 'medexos'),
	);
}

/**
 * Non-destructive one-time migration of the legacy Customizer WhatsApp number
 * into medexos_theme_options so existing sites never lose their configured number.
 */
function medexos_maybe_migrate_theme_options() {
	if (get_option('medexos_theme_options_migrated', '') === '1') {
		return;
	}

	$saved    = get_option(MEDEXOS_OPTIONS_KEY, array());
	$saved    = is_array($saved) ? $saved : array();
	$legacy   = get_theme_mod('medexos_whatsapp_number', null);
	$changed  = false;

	if ($legacy !== null && (!isset($saved['whatsapp_number']) || $saved['whatsapp_number'] === '')) {
		$clean = preg_replace('/[^0-9]/', '', (string) $legacy);
		if ($clean !== '') {
			$saved['whatsapp_number'] = $clean;
			$changed                  = true;
		}
	}

	if ($changed) {
		update_option(MEDEXOS_OPTIONS_KEY, $saved, false);
	}

	update_option('medexos_theme_options_migrated', '1', false);
}
add_action('init', 'medexos_maybe_migrate_theme_options', 5);

/**
 * Returns merged Theme Options with defaults applied and existing Customizer
 * WhatsApp number respected if Theme Options have never been saved yet.
 *
 * @return array<string, mixed>
 */
function medexos_get_theme_options() {
	$defaults = medexos_default_theme_options();
	$saved    = get_option(MEDEXOS_OPTIONS_KEY, array());
	if (!is_array($saved)) {
		$saved = array();
	}

	// If options have not been saved yet, honor any existing Customizer WhatsApp value.
	if (!array_key_exists('whatsapp_number', $saved)) {
		$legacy = get_theme_mod('medexos_whatsapp_number', null);
		if ($legacy !== null) {
			$saved['whatsapp_number'] = preg_replace('/[^0-9]/', '', (string) $legacy);
		}
	}

	return array_merge($defaults, $saved);
}

/**
 * Helper to fetch a single Theme Option value.
 *
 * @param string $key     Option key.
 * @param mixed  $default Optional fallback.
 * @return mixed
 */
function medexos_get_option($key, $default = null) {
	$options = medexos_get_theme_options();
	if (array_key_exists($key, $options)) {
		return $options[$key];
	}
	return $default;
}

/**
 * Resolves a Media Library attachment URL first, falling back to saved URL or theme asset.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $fallback_url  Fallback URL.
 * @return string
 */
function medexos_resolve_media_url($attachment_id, $fallback_url = '') {
	$attachment_id = absint($attachment_id);
	if ($attachment_id > 0) {
		$url = wp_get_attachment_image_url($attachment_id, 'full');
		if ($url) {
			return $url;
		}
	}

	return is_string($fallback_url) ? $fallback_url : '';
}

/**
 * Resolves a relative path or full URL into a safe site link.
 *
 * @param string $raw Raw URL or path.
 * @param string $fallback_slug Fallback page slug.
 * @return string
 */
function medexos_resolve_option_link($raw, $fallback_slug = 'portfolio') {
	$raw = trim((string) $raw);
	if ($raw === '') {
		return medexos_page_url($fallback_slug);
	}
	if (strpos($raw, '/') === 0) {
		return home_url($raw);
	}
	if (wp_http_validate_url($raw)) {
		return $raw;
	}
	return medexos_page_url($fallback_slug);
}

/**
 * Sanitizes and validates a complete Theme Options payload (admin save or JSON import).
 *
 * @param array<string, mixed> $input Raw input values.
 * @return array<string, mixed>
 */
function medexos_sanitize_theme_options($input) {
	$defaults   = medexos_default_theme_options();
	$current    = medexos_get_theme_options();
	$input      = is_array($input) ? $input : array();
	$fonts      = medexos_allowed_fonts();
	$focals     = medexos_allowed_focal_positions();
	$clean      = $current;

	$sanitize_color = function ($val, $fallback) {
		$hex = sanitize_hex_color((string) $val);
		return $hex ? $hex : $fallback;
	};

	$sanitize_url_or_path = function ($val, $fallback = '') {
		$val = trim((string) $val);
		if ($val === '') {
			return $fallback;
		}
		if (strpos($val, '/') === 0 && strpos($val, '//') !== 0) {
			return '/' . ltrim(wp_strip_all_tags($val), '/');
		}
		$escaped = esc_url_raw($val, array('http', 'https'));
		return $escaped !== '' ? $escaped : $fallback;
	};

	// Branding
	if (array_key_exists('desktop_logo_id', $input)) {
		$clean['desktop_logo_id'] = absint($input['desktop_logo_id']);
	}
	if (array_key_exists('desktop_logo_url', $input)) {
		$clean['desktop_logo_url'] = $sanitize_url_or_path($input['desktop_logo_url'], $defaults['desktop_logo_url']);
	}
	if (array_key_exists('mobile_logo_id', $input)) {
		$clean['mobile_logo_id'] = absint($input['mobile_logo_id']);
	}
	if (array_key_exists('mobile_logo_url', $input)) {
		$clean['mobile_logo_url'] = $sanitize_url_or_path($input['mobile_logo_url'], '');
	}
	if (array_key_exists('color_navy', $input)) {
		$clean['color_navy'] = $sanitize_color($input['color_navy'], $defaults['color_navy']);
	}
	if (array_key_exists('color_navy_deep', $input)) {
		$clean['color_navy_deep'] = $sanitize_color($input['color_navy_deep'], $defaults['color_navy_deep']);
	}
	if (array_key_exists('color_crimson', $input)) {
		$clean['color_crimson'] = $sanitize_color($input['color_crimson'], $defaults['color_crimson']);
	}
	if (array_key_exists('color_surface', $input)) {
		$clean['color_surface'] = $sanitize_color($input['color_surface'], $defaults['color_surface']);
	}
	if (array_key_exists('color_ink', $input)) {
		$clean['color_ink'] = $sanitize_color($input['color_ink'], $defaults['color_ink']);
	}
	if (array_key_exists('font_display', $input)) {
		$fd = sanitize_text_field((string) $input['font_display']);
		$clean['font_display'] = isset($fonts[$fd]) ? $fd : $defaults['font_display'];
	}
	if (array_key_exists('font_body', $input)) {
		$fb = sanitize_text_field((string) $input['font_body']);
		$clean['font_body'] = isset($fonts[$fb]) ? $fb : $defaults['font_body'];
	}
	if (array_key_exists('base_font_size', $input)) {
		$size = absint($input['base_font_size']);
		$clean['base_font_size'] = ($size >= 14 && $size <= 20) ? $size : 16;
	}

	// Header
	foreach (array('show_top_bar', 'show_top_bar_contact', 'sticky_header', 'show_catalogue_btn', 'show_social_icons', 'show_whatsapp_btn', 'footer_show_contact') as $bool_key) {
		if (array_key_exists($bool_key, $input)) {
			$clean[$bool_key] = !empty($input[$bool_key]) ? 1 : 0;
		}
	}
	if (array_key_exists('catalogue_btn_label', $input)) {
		$lbl = sanitize_text_field((string) $input['catalogue_btn_label']);
		$clean['catalogue_btn_label'] = $lbl !== '' ? $lbl : $defaults['catalogue_btn_label'];
	}
	if (array_key_exists('catalogue_btn_url', $input)) {
		$clean['catalogue_btn_url'] = $sanitize_url_or_path($input['catalogue_btn_url'], '/portfolio/');
	}
	if (array_key_exists('instagram_url', $input)) {
		$clean['instagram_url'] = $sanitize_url_or_path($input['instagram_url'], '');
	}
	if (array_key_exists('linkedin_url', $input)) {
		$clean['linkedin_url'] = $sanitize_url_or_path($input['linkedin_url'], '');
	}

	// Contact
	if (array_key_exists('phone', $input)) {
		$clean['phone'] = sanitize_text_field((string) $input['phone']);
	}
	if (array_key_exists('email', $input)) {
		$em = sanitize_email((string) $input['email']);
		$clean['email'] = is_email($em) ? $em : $defaults['email'];
	}
	if (array_key_exists('address', $input)) {
		$clean['address'] = sanitize_textarea_field((string) $input['address']);
	}
	if (array_key_exists('opening_hours', $input)) {
		$clean['opening_hours'] = sanitize_text_field((string) $input['opening_hours']);
	}
	if (array_key_exists('whatsapp_number', $input)) {
		$clean['whatsapp_number'] = preg_replace('/[^0-9]/', '', (string) $input['whatsapp_number']);
		// Keep Customizer theme_mod synchronized so both controls reflect one source of truth.
		set_theme_mod('medexos_whatsapp_number', $clean['whatsapp_number']);
	}
	if (array_key_exists('whatsapp_label', $input)) {
		$wl = sanitize_text_field((string) $input['whatsapp_label']);
		$clean['whatsapp_label'] = $wl !== '' ? $wl : $defaults['whatsapp_label'];
	}

	// Homepage Hero
	if (array_key_exists('hero_image_id', $input)) {
		$clean['hero_image_id'] = absint($input['hero_image_id']);
	}
	if (array_key_exists('hero_image_url', $input)) {
		$clean['hero_image_url'] = $sanitize_url_or_path($input['hero_image_url'], $defaults['hero_image_url']);
	}
	if (array_key_exists('hero_image_alt', $input)) {
		$alt = sanitize_text_field((string) $input['hero_image_alt']);
		$clean['hero_image_alt'] = $alt !== '' ? $alt : $defaults['hero_image_alt'];
	}
	if (array_key_exists('hero_focal_desktop', $input)) {
		$fdp = sanitize_text_field((string) $input['hero_focal_desktop']);
		$clean['hero_focal_desktop'] = isset($focals[$fdp]) ? $fdp : $defaults['hero_focal_desktop'];
	}
	if (array_key_exists('hero_focal_mobile', $input)) {
		$fmp = sanitize_text_field((string) $input['hero_focal_mobile']);
		$clean['hero_focal_mobile'] = isset($focals[$fmp]) ? $fmp : $defaults['hero_focal_mobile'];
	}

	// Footer
	if (array_key_exists('footer_logo_id', $input)) {
		$clean['footer_logo_id'] = absint($input['footer_logo_id']);
	}
	if (array_key_exists('footer_logo_url', $input)) {
		$clean['footer_logo_url'] = $sanitize_url_or_path($input['footer_logo_url'], '');
	}
	if (array_key_exists('footer_company_summary', $input)) {
		$clean['footer_company_summary'] = sanitize_textarea_field((string) $input['footer_company_summary']);
	}
	if (array_key_exists('footer_columns', $input)) {
		$cols = absint($input['footer_columns']);
		$clean['footer_columns'] = in_array($cols, array(2, 3, 4), true) ? $cols : 4;
	}
	if (array_key_exists('footer_copyright', $input)) {
		$clean['footer_copyright'] = sanitize_text_field((string) $input['footer_copyright']);
	}

	// Layout Manager IDs
	foreach (array(
		'header_layout_global',
		'header_layout_home',
		'header_layout_catalogue',
		'footer_layout_global',
		'footer_layout_home',
		'footer_layout_catalogue',
	) as $layout_key) {
		if (array_key_exists($layout_key, $input)) {
			$clean[$layout_key] = absint($input[$layout_key]);
		}
	}

	return $clean;
}

/**
 * Synchronize Customizer changes to medexos_whatsapp_number back into Theme Options.
 */
add_action('customize_save_after', function () {
	$legacy = get_theme_mod('medexos_whatsapp_number', null);
	if ($legacy === null) {
		return;
	}
	$opts                    = medexos_get_theme_options();
	$opts['whatsapp_number'] = preg_replace('/[^0-9]/', '', (string) $legacy);
	update_option(MEDEXOS_OPTIONS_KEY, $opts, false);
});

/**
 * Outputs dynamic CSS custom properties for Branding & Homepage Hero focal controls.
 */
add_action('wp_enqueue_scripts', function () {
	$opts  = medexos_get_theme_options();
	$fonts = medexos_allowed_fonts();

	$display_stack = isset($fonts[$opts['font_display']]) ? $fonts[$opts['font_display']] : $fonts['Plus Jakarta Sans'];
	$body_stack    = isset($fonts[$opts['font_body']]) ? $fonts[$opts['font_body']] : $fonts['DM Sans'];

	$css = sprintf(
		':root{--mx-navy:%1$s;--mx-navy-deep:%2$s;--mx-crimson:%3$s;--mx-bg:%4$s;--mx-ink:%5$s;--mx-font-display:%6$s;--mx-font-body:%7$s;--mx-hero-focal-desktop:%8$s;--mx-hero-focal-mobile:%9$s;}body{font-size:%10$dpx;}',
		esc_attr($opts['color_navy']),
		esc_attr($opts['color_navy_deep']),
		esc_attr($opts['color_crimson']),
		esc_attr($opts['color_surface']),
		esc_attr($opts['color_ink']),
		$display_stack,
		$body_stack,
		esc_attr($opts['hero_focal_desktop']),
		esc_attr($opts['hero_focal_mobile']),
		absint($opts['base_font_size'])
	);

	wp_add_inline_style('medexos-layout', $css);
}, 20);

/**
 * Detects whether the current page is one of the 7 commercial catalogue pages or /portfolio/.
 *
 * @return bool
 */
function medexos_is_catalogue_context() {
	if (!is_page()) {
		return false;
	}
	$slug = (string) get_post_field('post_name', get_queried_object_id());
	if ($slug === 'portfolio') {
		return true;
	}
	$items = medexos_items();
	return isset($items[$slug]);
}

/**
 * Resolves the assigned shared layout ID for 'header' or 'footer' on the current page.
 * Returns 0 when Theme Default should render (or if layout post is unpublished / Elementor inactive).
 *
 * @param string $region 'header' or 'footer'.
 * @return int
 */
function medexos_get_assigned_layout_id($region) {
	if (!in_array($region, array('header', 'footer', 'quality'), true)) {
		return 0;
	}
	if (!did_action('elementor/loaded') || !class_exists('\Elementor\Plugin')) {
		return 0;
	}

	if ($region === 'quality') {
		$layout = get_page_by_path('medexos-shared-quality', OBJECT, 'medexos_layout');
		return $layout && $layout->post_status === 'publish' ? (int) $layout->ID : 0;
	}

	$opts      = medexos_get_theme_options();
	$candidate = 0;

	if (is_front_page() && !empty($opts[$region . '_layout_home'])) {
		$candidate = absint($opts[$region . '_layout_home']);
	} elseif (medexos_is_catalogue_context() && !empty($opts[$region . '_layout_catalogue'])) {
		$candidate = absint($opts[$region . '_layout_catalogue']);
	} elseif (!empty($opts[$region . '_layout_global'])) {
		$candidate = absint($opts[$region . '_layout_global']);
	}

	if ($candidate <= 0) {
		return 0;
	}

	$post = get_post($candidate);
	if (
		!$post ||
		$post->post_status !== 'publish' ||
		!in_array($post->post_type, array('medexos_layout', 'elementor_library'), true)
	) {
		return 0;
	}

	return $candidate;
}

/**
 * Renders an assigned shared Elementor layout for Header or Footer if valid.
 * Guarantees each page renders strictly ONE header and ONE footer.
 *
 * @param string $region 'header' or 'footer'.
 * @return bool True if a shared layout was rendered; false to render the theme default.
 */
function medexos_render_assigned_layout($region) {
	$layout_id = medexos_get_assigned_layout_id($region);
	if ($layout_id <= 0 || $layout_id === get_queried_object_id()) {
		return false;
	}

	$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($layout_id, true);
	if (!is_string($html) || trim($html) === '') {
		return false;
	}

	echo '<div class="medexos-shared-region medexos-shared-' . esc_attr($region) . '" data-layout-id="' . esc_attr((string) $layout_id) . '">';
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
	return true;
}

/**
 * Lists published Shared Layouts (medexos_layout) and Elementor templates eligible for assignment.
 *
 * @return array<int, string>
 */
function medexos_get_assignable_layouts() {
	$choices = array(
		0 => __('Theme Default (Built-In Header / Footer)', 'medexos'),
	);

	$post_types = array('elementor_library');
	if (post_type_exists('medexos_layout')) {
		array_unshift($post_types, 'medexos_layout');
	}

	$posts = get_posts(array(
		'post_type'      => $post_types,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
	));

	foreach ($posts as $p) {
		if (in_array($p->post_name, array('default-kit', 'medexos-shared-quality'), true)) {
			continue;
		}
		$badge            = $p->post_type === 'medexos_layout' ? __('Shared Layout', 'medexos') : __('Elementor Template', 'medexos');
		$choices[$p->ID] = sprintf('%s [%s #%d]', $p->post_title, $badge, $p->ID);
	}

	return $choices;
}

/**
 * Registers Appearance -> Medexos Theme Options admin page.
 */
add_action('admin_menu', function () {
	add_theme_page(
		__('Medexos Theme Options', 'medexos'),
		__('Medexos Theme Options', 'medexos'),
		'manage_options',
		'medexos-theme-options',
		'medexos_render_theme_options_page'
	);
});

/**
 * Enqueues native WordPress Media Library and Color Picker assets on Theme Options screen.
 */
add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'appearance_page_medexos-theme-options') {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style('wp-color-picker');
	wp_enqueue_script('wp-color-picker');

	$inline_js = <<<'JS'
jQuery(function($){
	$('.medexos-color-field').wpColorPicker();
	$(document).on('click', '.medexos-media-select', function(e){
		e.preventDefault();
		var btn = $(this);
		var targetId = btn.data('target-id');
		var targetUrl = btn.data('target-url');
		var previewEl = btn.data('preview');
		var frame = wp.media({
			title: btn.data('title') || 'Select Image',
			button: { text: 'Use selected image' },
			multiple: false,
			library: { type: 'image' }
		});
		frame.on('select', function(){
			var att = frame.state().get('selection').first().toJSON();
			$('#' + targetId).val(att.id);
			$('#' + targetUrl).val(att.url);
			if (previewEl) {
				$('#' + previewEl).attr('src', att.url).show();
			}
		});
		frame.open();
	});
	$(document).on('click', '.medexos-media-reset', function(e){
		e.preventDefault();
		var btn = $(this);
		var defUrl = btn.data('default-url') || '';
		$('#' + btn.data('target-id')).val('0');
		$('#' + btn.data('target-url')).val(defUrl);
		var previewEl = btn.data('preview');
		if (previewEl) {
			if (defUrl) {
				$('#' + previewEl).attr('src', defUrl).show();
			} else {
				$('#' + previewEl).hide();
			}
		}
	});
});
JS;
	wp_add_inline_script('wp-color-picker', $inline_js);
});

/**
 * Exports validated Theme Options JSON (separate from Pages XML).
 */
add_action('admin_post_medexos_export_theme_options', function () {
	if (!current_user_can('manage_options')) {
		wp_die(esc_html__('Permission denied.', 'medexos'), 403);
	}
	check_admin_referer('medexos_export_theme_options');

	$payload = array(
		'schema'      => 'medexos-theme-options',
		'version'     => MEDEXOS_OPTIONS_SCHEMA_VERSION,
		'exported_at' => gmdate('c'),
		'theme'       => 'medexos-surgical',
		'options'     => medexos_get_theme_options(),
	);

	$json = wp_json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

	nocache_headers();
	header('Content-Type: application/json; charset=utf-8');
	header('Content-Disposition: attachment; filename="medexos-theme-options.json"');
	echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
});

/**
 * Renders the grouped Appearance -> Medexos Theme Options screen.
 */
function medexos_render_theme_options_page() {
	if (!current_user_can('manage_options')) {
		wp_die(esc_html__('You do not have permission to edit Medexos Theme Options.', 'medexos'));
	}

	$tabs = array(
		'branding' => __('Branding', 'medexos'),
		'header'   => __('Header', 'medexos'),
		'contact'  => __('Contact & WhatsApp', 'medexos'),
		'homepage' => __('Homepage Hero', 'medexos'),
		'footer'   => __('Footer', 'medexos'),
		'layouts'  => __('Header & Footer Layouts', 'medexos'),
		'json'     => __('Export / Import JSON', 'medexos'),
	);

	$active_tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'branding';
	if (!isset($tabs[$active_tab])) {
		$active_tab = 'branding';
	}

	$notice_ok  = '';
	$notice_err = '';

	// Handle Save for current tab
	if (isset($_POST['medexos_save_options_tab'])) {
		check_admin_referer('medexos_save_theme_options_' . $active_tab);
		$raw = isset($_POST['medexos_opts']) && is_array($_POST['medexos_opts'])
			? wp_unslash($_POST['medexos_opts'])
			: array();

		// Explicit unchecked checkbox handling per tab
		$checkbox_map = array(
			'header'  => array('show_top_bar', 'show_top_bar_contact', 'sticky_header', 'show_catalogue_btn', 'show_social_icons'),
			'contact' => array('show_whatsapp_btn'),
			'footer'  => array('footer_show_contact'),
		);
		if (isset($checkbox_map[$active_tab])) {
			foreach ($checkbox_map[$active_tab] as $cb) {
				if (!isset($raw[$cb])) {
					$raw[$cb] = 0;
				}
			}
		}

		$sanitized = medexos_sanitize_theme_options($raw);
		update_option(MEDEXOS_OPTIONS_KEY, $sanitized, false);
		$notice_ok = __('Medexos Theme Options saved. Global changes now apply across theme templates and Medexos Elementor widgets.', 'medexos');
	}

	// Handle Validated JSON Import
	if (isset($_POST['medexos_import_json_submit'])) {
		check_admin_referer('medexos_import_theme_options');
		$raw_json = '';

		if (!empty($_FILES['medexos_options_file']['tmp_name']) && is_uploaded_file($_FILES['medexos_options_file']['tmp_name'])) {
			$file_size = (int) ($_FILES['medexos_options_file']['size'] ?? 0);
			if ($file_size > 262144) {
				$notice_err = __('Options JSON file exceeds the 256 KB safety limit. Existing settings were preserved.', 'medexos');
			} else {
				$raw_json = (string) file_get_contents($_FILES['medexos_options_file']['tmp_name']);
			}
		} elseif (!empty($_POST['medexos_options_json_paste'])) {
			$raw_json = (string) wp_unslash($_POST['medexos_options_json_paste']);
		}

		if ($notice_err === '') {
			$decoded = json_decode($raw_json, true);
			if (
				!is_array($decoded) ||
				($decoded['schema'] ?? '') !== 'medexos-theme-options' ||
				!isset($decoded['options']) ||
				!is_array($decoded['options'])
			) {
				$notice_err = __('Invalid Medexos Theme Options JSON format. Expected schema "medexos-theme-options" with an "options" object. Existing settings were not changed.', 'medexos');
			} else {
				$allowed_keys = array_keys(medexos_default_theme_options());
				$filtered     = array_intersect_key($decoded['options'], array_flip($allowed_keys));
				$sanitized    = medexos_sanitize_theme_options($filtered);
				update_option(MEDEXOS_OPTIONS_KEY, $sanitized, false);
				$notice_ok = __('Theme Options JSON validated and imported successfully.', 'medexos');
			}
		}
	}

	$opts     = medexos_get_theme_options();
	$defaults = medexos_default_theme_options();
	$fonts    = medexos_allowed_fonts();
	$focals   = medexos_allowed_focal_positions();
	$layouts  = medexos_get_assignable_layouts();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Medexos Theme Options', 'medexos'); ?></h1>
		<p><?php esc_html_e('Single source of truth for Medexos branding, header controls, contact & WhatsApp settings, homepage hero defaults, footer settings, and shared header/footer layout assignments.', 'medexos'); ?></p>

		<?php if ($notice_ok !== '') : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html($notice_ok); ?></p></div>
		<?php endif; ?>
		<?php if ($notice_err !== '') : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html($notice_err); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e('Theme Options sections', 'medexos'); ?>">
			<?php foreach ($tabs as $slug => $label) : ?>
				<a href="<?php echo esc_url(admin_url('themes.php?page=medexos-theme-options&tab=' . $slug)); ?>"
				   class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html($label); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php if ($active_tab !== 'json') : ?>
			<form method="post" action="<?php echo esc_url(admin_url('themes.php?page=medexos-theme-options&tab=' . $active_tab)); ?>">
				<?php wp_nonce_field('medexos_save_theme_options_' . $active_tab); ?>
				<table class="form-table" role="presentation">
					<?php if ($active_tab === 'branding') : ?>
						<?php $desktop_logo = medexos_resolve_media_url($opts['desktop_logo_id'], $opts['desktop_logo_url']); ?>
						<?php $mobile_logo  = medexos_resolve_media_url($opts['mobile_logo_id'], $opts['mobile_logo_url']); ?>
						<tr>
							<th scope="row"><?php esc_html_e('Desktop Logo', 'medexos'); ?></th>
							<td>
								<img id="mx-desktop-logo-preview" src="<?php echo esc_url($desktop_logo); ?>" alt="" style="max-height:56px;display:block;margin-bottom:8px;background:#fff;padding:6px;border:1px solid #dcdcde;">
								<input type="hidden" id="mx_desktop_logo_id" name="medexos_opts[desktop_logo_id]" value="<?php echo esc_attr((string) $opts['desktop_logo_id']); ?>">
								<input type="url" class="regular-text" id="mx_desktop_logo_url" name="medexos_opts[desktop_logo_url]" value="<?php echo esc_attr($opts['desktop_logo_url']); ?>">
								<p>
									<button type="button" class="button medexos-media-select" data-target-id="mx_desktop_logo_id" data-target-url="mx_desktop_logo_url" data-preview="mx-desktop-logo-preview" data-title="<?php esc_attr_e('Select Desktop Logo', 'medexos'); ?>"><?php esc_html_e('Select from Media Library', 'medexos'); ?></button>
									<button type="button" class="button medexos-media-reset" data-target-id="mx_desktop_logo_id" data-target-url="mx_desktop_logo_url" data-preview="mx-desktop-logo-preview" data-default-url="<?php echo esc_attr($defaults['desktop_logo_url']); ?>"><?php esc_html_e('Reset to Theme Logo', 'medexos'); ?></button>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Mobile Logo (Optional)', 'medexos'); ?></th>
							<td>
								<img id="mx-mobile-logo-preview" src="<?php echo esc_url($mobile_logo); ?>" alt="" style="max-height:48px;<?php echo $mobile_logo ? 'display:block;' : 'display:none;'; ?>margin-bottom:8px;background:#fff;padding:6px;border:1px solid #dcdcde;">
								<input type="hidden" id="mx_mobile_logo_id" name="medexos_opts[mobile_logo_id]" value="<?php echo esc_attr((string) $opts['mobile_logo_id']); ?>">
								<input type="url" class="regular-text" id="mx_mobile_logo_url" name="medexos_opts[mobile_logo_url]" value="<?php echo esc_attr($opts['mobile_logo_url']); ?>" placeholder="<?php esc_attr_e('Uses desktop logo when blank', 'medexos'); ?>">
								<p>
									<button type="button" class="button medexos-media-select" data-target-id="mx_mobile_logo_id" data-target-url="mx_mobile_logo_url" data-preview="mx-mobile-logo-preview" data-title="<?php esc_attr_e('Select Mobile Logo', 'medexos'); ?>"><?php esc_html_e('Select from Media Library', 'medexos'); ?></button>
									<button type="button" class="button medexos-media-reset" data-target-id="mx_mobile_logo_id" data-target-url="mx_mobile_logo_url" data-preview="mx-mobile-logo-preview" data-default-url=""><?php esc_html_e('Clear Mobile Logo', 'medexos'); ?></button>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Site Icon (Favicon)', 'medexos'); ?></th>
							<td>
								<p class="description">
									<?php esc_html_e('Managed natively in WordPress Site Identity so favicons stay synchronized across themes and browsers.', 'medexos'); ?>
									<a href="<?php echo esc_url(admin_url('customize.php?autofocus[control]=site_icon')); ?>"><?php esc_html_e('Open Site Icon setting', 'medexos'); ?></a>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Brand Colors', 'medexos'); ?></th>
							<td>
								<p><label><?php esc_html_e('Primary Navy', 'medexos'); ?><br><input type="text" class="medexos-color-field" name="medexos_opts[color_navy]" value="<?php echo esc_attr($opts['color_navy']); ?>" data-default-color="#07466b"></label></p>
								<p><label><?php esc_html_e('Deep Navy (Top Bar & Footer)', 'medexos'); ?><br><input type="text" class="medexos-color-field" name="medexos_opts[color_navy_deep]" value="<?php echo esc_attr($opts['color_navy_deep']); ?>" data-default-color="#062c48"></label></p>
								<p><label><?php esc_html_e('Accent Crimson (Catalogues & CTAs)', 'medexos'); ?><br><input type="text" class="medexos-color-field" name="medexos_opts[color_crimson]" value="<?php echo esc_attr($opts['color_crimson']); ?>" data-default-color="#a3192a"></label></p>
								<p><label><?php esc_html_e('Page Background Surface', 'medexos'); ?><br><input type="text" class="medexos-color-field" name="medexos_opts[color_surface]" value="<?php echo esc_attr($opts['color_surface']); ?>" data-default-color="#eaf1fa"></label></p>
								<p><label><?php esc_html_e('Primary Body Ink', 'medexos'); ?><br><input type="text" class="medexos-color-field" name="medexos_opts[color_ink]" value="<?php echo esc_attr($opts['color_ink']); ?>" data-default-color="#1e2c3a"></label></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Typography', 'medexos'); ?></th>
							<td>
								<p>
									<label for="mx_font_display"><?php esc_html_e('Headings Font:', 'medexos'); ?> </label>
									<select id="mx_font_display" name="medexos_opts[font_display]">
										<?php foreach ($fonts as $font_name => $stack) : ?>
											<option value="<?php echo esc_attr($font_name); ?>" <?php selected($opts['font_display'], $font_name); ?>><?php echo esc_html($font_name); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p>
									<label for="mx_font_body"><?php esc_html_e('Body Font:', 'medexos'); ?> </label>
									<select id="mx_font_body" name="medexos_opts[font_body]">
										<?php foreach ($fonts as $font_name => $stack) : ?>
											<option value="<?php echo esc_attr($font_name); ?>" <?php selected($opts['font_body'], $font_name); ?>><?php echo esc_html($font_name); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p>
									<label for="mx_base_font_size"><?php esc_html_e('Base Body Size (px):', 'medexos'); ?> </label>
									<input type="number" id="mx_base_font_size" name="medexos_opts[base_font_size]" min="14" max="20" value="<?php echo esc_attr((string) $opts['base_font_size']); ?>" class="small-text">
								</p>
							</td>
						</tr>

					<?php elseif ($active_tab === 'header') : ?>
						<tr>
							<th scope="row"><?php esc_html_e('Top Utility Bar', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[show_top_bar]" value="1" <?php checked($opts['show_top_bar'], 1); ?>> <?php esc_html_e('Display the dark navy top bar above the main header', 'medexos'); ?></label><br>
								<label><input type="checkbox" name="medexos_opts[show_top_bar_contact]" value="1" <?php checked($opts['show_top_bar_contact'], 1); ?>> <?php esc_html_e('Display phone and email links in the top bar', 'medexos'); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Sticky Header', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[sticky_header]" value="1" <?php checked($opts['sticky_header'], 1); ?>> <?php esc_html_e('Keep the primary header sticky while scrolling on desktop and mobile', 'medexos'); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Desktop & Mobile Navigation', 'medexos'); ?></th>
							<td>
								<p class="description">
									<?php esc_html_e('Assign menus to "Primary navigation" and optional "Mobile navigation" under Appearance -> Menus. When unassigned, Medexos renders a verified default dropdown menu automatically.', 'medexos'); ?>
									<a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>"><?php esc_html_e('Manage Menus', 'medexos'); ?></a>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Catalogue Downloads CTA', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[show_catalogue_btn]" value="1" <?php checked($opts['show_catalogue_btn'], 1); ?>> <?php esc_html_e('Show prominent Catalogue Downloads button in header', 'medexos'); ?></label>
								<p><label><?php esc_html_e('Button Label', 'medexos'); ?><br><input type="text" class="regular-text" name="medexos_opts[catalogue_btn_label]" value="<?php echo esc_attr($opts['catalogue_btn_label']); ?>"></label></p>
								<p><label><?php esc_html_e('Destination Path or URL', 'medexos'); ?><br><input type="text" class="regular-text code" name="medexos_opts[catalogue_btn_url]" value="<?php echo esc_attr($opts['catalogue_btn_url']); ?>"></label></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Header Social Icons', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[show_social_icons]" value="1" <?php checked($opts['show_social_icons'], 1); ?>> <?php esc_html_e('Display verified Medexos Instagram and LinkedIn icons', 'medexos'); ?></label>
								<p><label><?php esc_html_e('Instagram URL', 'medexos'); ?><br><input type="url" class="regular-text code" name="medexos_opts[instagram_url]" value="<?php echo esc_attr($opts['instagram_url']); ?>"></label></p>
								<p><label><?php esc_html_e('LinkedIn URL', 'medexos'); ?><br><input type="url" class="regular-text code" name="medexos_opts[linkedin_url]" value="<?php echo esc_attr($opts['linkedin_url']); ?>"></label></p>
							</td>
						</tr>

					<?php elseif ($active_tab === 'contact') : ?>
						<tr>
							<th scope="row"><label for="mx_phone"><?php esc_html_e('Phone Number', 'medexos'); ?></label></th>
							<td><input type="text" id="mx_phone" class="regular-text" name="medexos_opts[phone]" value="<?php echo esc_attr($opts['phone']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_email"><?php esc_html_e('Enquiry Email', 'medexos'); ?></label></th>
							<td><input type="email" id="mx_email" class="regular-text" name="medexos_opts[email]" value="<?php echo esc_attr($opts['email']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_address"><?php esc_html_e('Verified Business Address', 'medexos'); ?></label></th>
							<td><textarea id="mx_address" class="large-text" rows="2" name="medexos_opts[address]"><?php echo esc_textarea($opts['address']); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hours"><?php esc_html_e('Opening Hours (Optional)', 'medexos'); ?></label></th>
							<td>
								<input type="text" id="mx_hours" class="regular-text" name="medexos_opts[opening_hours]" value="<?php echo esc_attr($opts['opening_hours']); ?>" placeholder="<?php esc_attr_e('Leave blank unless verified hours are ready', 'medexos'); ?>">
								<p class="description"><?php esc_html_e('Hidden automatically on the site when left blank.', 'medexos'); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('WhatsApp Enquiry Button', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[show_whatsapp_btn]" value="1" <?php checked($opts['show_whatsapp_btn'], 1); ?>> <?php esc_html_e('Show pill-shaped WhatsApp Enquiry button in header and contact areas', 'medexos'); ?></label>
								<p><label><?php esc_html_e('WhatsApp Number (digits with country code)', 'medexos'); ?><br><input type="tel" class="regular-text code" name="medexos_opts[whatsapp_number]" value="<?php echo esc_attr($opts['whatsapp_number']); ?>"></label></p>
								<p><label><?php esc_html_e('Button Label', 'medexos'); ?><br><input type="text" class="regular-text" name="medexos_opts[whatsapp_label]" value="<?php echo esc_attr($opts['whatsapp_label']); ?>"></label></p>
								<p class="description"><?php esc_html_e('Automatically migrated from the legacy Customizer WhatsApp setting and kept in sync.', 'medexos'); ?></p>
							</td>
						</tr>

					<?php elseif ($active_tab === 'homepage') : ?>
						<?php $hero_url = medexos_resolve_media_url($opts['hero_image_id'], $opts['hero_image_url']); ?>
						<tr>
							<th scope="row"><?php esc_html_e('Default Homepage Hero Image', 'medexos'); ?></th>
							<td>
								<img id="mx-hero-preview" src="<?php echo esc_url($hero_url); ?>" alt="" style="max-width:440px;height:auto;display:block;margin-bottom:10px;border:1px solid #dcdcde;background:#fff;">
								<input type="hidden" id="mx_hero_image_id" name="medexos_opts[hero_image_id]" value="<?php echo esc_attr((string) $opts['hero_image_id']); ?>">
								<input type="url" class="large-text code" id="mx_hero_image_url" name="medexos_opts[hero_image_url]" value="<?php echo esc_attr($opts['hero_image_url']); ?>">
								<p>
									<button type="button" class="button medexos-media-select" data-target-id="mx_hero_image_id" data-target-url="mx_hero_image_url" data-preview="mx-hero-preview" data-title="<?php esc_attr_e('Select Homepage Hero Image', 'medexos'); ?>"><?php esc_html_e('Select from Media Library', 'medexos'); ?></button>
									<button type="button" class="button medexos-media-reset" data-target-id="mx_hero_image_id" data-target-url="mx_hero_image_url" data-preview="mx-hero-preview" data-default-url="<?php echo esc_attr($defaults['hero_image_url']); ?>"><?php esc_html_e('Reset to Approved Clean Hero (medexos-homepage-hero-clean.png)', 'medexos'); ?></button>
								</p>
								<p class="description"><?php esc_html_e('Used by both the Medexos Hero Elementor widget (unless overridden on a page) and the WordPress theme fallback.', 'medexos'); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hero_alt"><?php esc_html_e('Hero Image Alt Text', 'medexos'); ?></label></th>
							<td><input type="text" id="mx_hero_alt" class="large-text" name="medexos_opts[hero_image_alt]" value="<?php echo esc_attr($opts['hero_image_alt']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hero_focal_desktop"><?php esc_html_e('Desktop Framing Position', 'medexos'); ?></label></th>
							<td>
								<select id="mx_hero_focal_desktop" name="medexos_opts[hero_focal_desktop]">
									<?php foreach ($focals as $val => $lbl) : ?>
										<option value="<?php echo esc_attr($val); ?>" <?php selected($opts['hero_focal_desktop'], $val); ?>><?php echo esc_html($lbl); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hero_focal_mobile"><?php esc_html_e('Mobile Framing Position', 'medexos'); ?></label></th>
							<td>
								<select id="mx_hero_focal_mobile" name="medexos_opts[hero_focal_mobile]">
									<?php foreach ($focals as $val => $lbl) : ?>
										<option value="<?php echo esc_attr($val); ?>" <?php selected($opts['hero_focal_mobile'], $val); ?>><?php echo esc_html($lbl); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>

					<?php elseif ($active_tab === 'footer') : ?>
						<?php $footer_logo = medexos_resolve_media_url($opts['footer_logo_id'], $opts['footer_logo_url']); ?>
						<tr>
							<th scope="row"><?php esc_html_e('Footer Logo (Optional)', 'medexos'); ?></th>
							<td>
								<img id="mx-footer-logo-preview" src="<?php echo esc_url($footer_logo); ?>" alt="" style="max-height:48px;<?php echo $footer_logo ? 'display:block;' : 'display:none;'; ?>margin-bottom:8px;background:#062c48;padding:8px;">
								<input type="hidden" id="mx_footer_logo_id" name="medexos_opts[footer_logo_id]" value="<?php echo esc_attr((string) $opts['footer_logo_id']); ?>">
								<input type="url" class="regular-text" id="mx_footer_logo_url" name="medexos_opts[footer_logo_url]" value="<?php echo esc_attr($opts['footer_logo_url']); ?>" placeholder="<?php esc_attr_e('Uses company wordmark when blank', 'medexos'); ?>">
								<p>
									<button type="button" class="button medexos-media-select" data-target-id="mx_footer_logo_id" data-target-url="mx_footer_logo_url" data-preview="mx-footer-logo-preview" data-title="<?php esc_attr_e('Select Footer Logo', 'medexos'); ?>"><?php esc_html_e('Select from Media Library', 'medexos'); ?></button>
									<button type="button" class="button medexos-media-reset" data-target-id="mx_footer_logo_id" data-target-url="mx_footer_logo_url" data-preview="mx-footer-logo-preview" data-default-url=""><?php esc_html_e('Use Wordmark', 'medexos'); ?></button>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_footer_summary"><?php esc_html_e('Company Summary', 'medexos'); ?></label></th>
							<td><textarea id="mx_footer_summary" class="large-text" rows="3" name="medexos_opts[footer_company_summary]"><?php echo esc_textarea($opts['footer_company_summary']); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e('Footer Contact Block', 'medexos'); ?></th>
							<td>
								<label><input type="checkbox" name="medexos_opts[footer_show_contact]" value="1" <?php checked($opts['footer_show_contact'], 1); ?>> <?php esc_html_e('Show verified address, phone, email, and WhatsApp links in the default footer', 'medexos'); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_footer_cols"><?php esc_html_e('Default Footer Columns', 'medexos'); ?></label></th>
							<td>
								<select id="mx_footer_cols" name="medexos_opts[footer_columns]">
									<option value="2" <?php selected($opts['footer_columns'], 2); ?>>2 Columns</option>
									<option value="3" <?php selected($opts['footer_columns'], 3); ?>>3 Columns</option>
									<option value="4" <?php selected($opts['footer_columns'], 4); ?>>4 Columns (Recommended)</option>
								</select>
								<p class="description"><?php esc_html_e('If widgets are placed into Appearance -> Widgets (Footer Columns 1–4), active widget areas automatically override the default columns and hide empty areas.', 'medexos'); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_footer_copy"><?php esc_html_e('Copyright Text', 'medexos'); ?></label></th>
							<td>
								<input type="text" id="mx_footer_copy" class="large-text" name="medexos_opts[footer_copyright]" value="<?php echo esc_attr($opts['footer_copyright']); ?>">
								<p class="description"><?php esc_html_e('Use {year} to render the current year automatically.', 'medexos'); ?></p>
							</td>
						</tr>

					<?php elseif ($active_tab === 'layouts') : ?>
						<tr>
							<th scope="row" colspan="2">
								<p class="description">
									<?php esc_html_e('Assign Shared Layouts (built with Medexos Header / Footer widgets under Medexos Shared Layouts) globally, with optional overrides for Home and the 7 Catalogue pages. Each page renders strictly one header and one footer, automatically falling back to the theme default if a layout is unpublished or Elementor is inactive.', 'medexos'); ?>
								</p>
							</th>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hl_global"><?php esc_html_e('Global Header Layout', 'medexos'); ?></label></th>
							<td>
								<select id="mx_hl_global" name="medexos_opts[header_layout_global]">
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['header_layout_global'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hl_home"><?php esc_html_e('Home Header Override', 'medexos'); ?></label></th>
							<td>
								<select id="mx_hl_home" name="medexos_opts[header_layout_home]">
									<option value="0" <?php selected($opts['header_layout_home'], 0); ?>><?php esc_html_e('Inherit Global Header', 'medexos'); ?></option>
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<?php if ($lid === 0) continue; ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['header_layout_home'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_hl_cat"><?php esc_html_e('Catalogue Pages Header Override', 'medexos'); ?></label></th>
							<td>
								<select id="mx_hl_cat" name="medexos_opts[header_layout_catalogue]">
									<option value="0" <?php selected($opts['header_layout_catalogue'], 0); ?>><?php esc_html_e('Inherit Global Header', 'medexos'); ?></option>
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<?php if ($lid === 0) continue; ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['header_layout_catalogue'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_fl_global"><?php esc_html_e('Global Footer Layout', 'medexos'); ?></label></th>
							<td>
								<select id="mx_fl_global" name="medexos_opts[footer_layout_global]">
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['footer_layout_global'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_fl_home"><?php esc_html_e('Home Footer Override', 'medexos'); ?></label></th>
							<td>
								<select id="mx_fl_home" name="medexos_opts[footer_layout_home]">
									<option value="0" <?php selected($opts['footer_layout_home'], 0); ?>><?php esc_html_e('Inherit Global Footer', 'medexos'); ?></option>
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<?php if ($lid === 0) continue; ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['footer_layout_home'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="mx_fl_cat"><?php esc_html_e('Catalogue Pages Footer Override', 'medexos'); ?></label></th>
							<td>
								<select id="mx_fl_cat" name="medexos_opts[footer_layout_catalogue]">
									<option value="0" <?php selected($opts['footer_layout_catalogue'], 0); ?>><?php esc_html_e('Inherit Global Footer', 'medexos'); ?></option>
									<?php foreach ($layouts as $lid => $ltitle) : ?>
										<?php if ($lid === 0) continue; ?>
										<option value="<?php echo esc_attr((string) $lid); ?>" <?php selected($opts['footer_layout_catalogue'], $lid); ?>><?php echo esc_html($ltitle); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					<?php endif; ?>
				</table>

				<p class="submit">
					<button type="submit" name="medexos_save_options_tab" value="1" class="button button-primary">
						<?php esc_html_e('Save Theme Options', 'medexos'); ?>
					</button>
				</p>
			</form>
		<?php else : ?>
			<div style="max-width:780px;margin-top:20px;">
				<h2><?php esc_html_e('Export Theme Options JSON', 'medexos'); ?></h2>
				<p><?php esc_html_e('Downloads a standalone, schema-validated medexos-theme-options.json file separate from the WordPress Pages XML import.', 'medexos'); ?></p>
				<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
					<input type="hidden" name="action" value="medexos_export_theme_options">
					<?php wp_nonce_field('medexos_export_theme_options'); ?>
					<p><button type="submit" class="button button-primary"><?php esc_html_e('Download medexos-theme-options.json', 'medexos'); ?></button></p>
				</form>

				<hr>

				<h2><?php esc_html_e('Import Theme Options JSON', 'medexos'); ?></h2>
				<p><?php esc_html_e('Upload a validated medexos-theme-options.json file or paste its JSON below. Unknown keys and invalid values are rejected safely.', 'medexos'); ?></p>
				<form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('themes.php?page=medexos-theme-options&tab=json')); ?>">
					<?php wp_nonce_field('medexos_import_theme_options'); ?>
					<p>
						<label for="mx_options_file"><strong><?php esc_html_e('Upload JSON file:', 'medexos'); ?></strong></label><br>
						<input type="file" id="mx_options_file" name="medexos_options_file" accept=".json,application/json">
					</p>
					<p>
						<label for="mx_options_paste"><strong><?php esc_html_e('Or paste JSON content:', 'medexos'); ?></strong></label><br>
						<textarea id="mx_options_paste" name="medexos_options_json_paste" class="large-text code" rows="8" placeholder='{"schema":"medexos-theme-options","version":"1.0.0","options":{...}}'></textarea>
					</p>
					<p><button type="submit" name="medexos_import_json_submit" value="1" class="button button-secondary"><?php esc_html_e('Validate & Import Theme Options', 'medexos'); ?></button></p>
				</form>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
