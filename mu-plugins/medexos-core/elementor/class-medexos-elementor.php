<?php
/**
 * Medexos Surgical Core — Elementor Free Integration & Custom Widget Registry.
 * Loaded strictly inside the `elementor/loaded` hook so the site stays fatal-free
 * when Elementor is inactive.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

class Medexos_Core_Elementor {
	/**
	 * Initialize Elementor category and custom widget registrations.
	 */
	public static function init() {
		add_action('elementor/elements/categories_registered', array(__CLASS__, 'register_category'));
		add_action('elementor/widgets/register', array(__CLASS__, 'register_widgets'));
		add_action('wp_enqueue_scripts', function () {
			wp_register_script('medexos-catalogue-viewer', MEDEXOS_MU_CORE_URL . '/assets/catalogue-viewer.js', array(), MEDEXOS_MU_CORE_VERSION, true);
		});
	}

	/**
	 * Register the dedicated Medexos Surgical category in Elementor Free.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public static function register_category($elements_manager) {
		$elements_manager->add_category(
			'medexos',
			array(
				'title' => __('Medexos Surgical', 'medexos'),
				'icon'  => 'eicon-kit-parts',
			)
		);
	}

	/**
	 * Register all 10 genuine custom Medexos Elementor Free widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public static function register_widgets($widgets_manager) {
		$widget_dir = __DIR__ . '/widgets';
		$files      = array(
			'widget-hero.php'                   => 'Medexos_Widget_Hero',
			'widget-header.php'                 => 'Medexos_Widget_Header',
			'widget-footer.php'                 => 'Medexos_Widget_Footer',
			'widget-catalogue-grid.php'         => 'Medexos_Widget_Catalogue_Grid',
			'widget-catalogue-detail.php'       => 'Medexos_Widget_Catalogue_Detail',
			'widget-request-catalogue-form.php' => 'Medexos_Widget_Request_Catalogue_Form',
			'widget-catalogue-viewer.php'       => 'Medexos_Widget_Catalogue_Viewer',
			'widget-enquiry-form.php'           => 'Medexos_Widget_Enquiry_Form',
			'widget-contact-details.php'        => 'Medexos_Widget_Contact_Details',
			'widget-feature-cards.php'          => 'Medexos_Widget_Feature_Cards',
			'widget-image-content.php'          => 'Medexos_Widget_Image_Content',
			'widget-procurement-steps.php'      => 'Medexos_Widget_Procurement_Steps',
		);

		foreach ($files as $file => $class_name) {
			$path = $widget_dir . '/' . $file;
			if (is_readable($path)) {
				require_once $path;
				if (class_exists($class_name)) {
					$widgets_manager->register(new $class_name());
				}
			}
		}
	}
}

/**
 * Resolve packaged media on the actual installation without changing editor data.
 * A chosen Media Library image or edited external URL takes precedence.
 */
add_filter('elementor/frontend/builder_content_data', 'medexos_core_resolve_packaged_media');

function medexos_core_resolve_packaged_media($elements) {
	foreach ($elements as &$element) {
		if (!empty($element['elements'])) {
			$element['elements'] = medexos_core_resolve_packaged_media($element['elements']);
		}

		$link = $element['settings']['link']['url'] ?? '';
		if (is_string($link) && preg_match('~^/([a-z0-9-]+)/?(?:\?([^#]*))?(#.*)?$~D', $link, $route)) {
			$target = get_page_by_path($route[1]);
			if ($target && $target->post_status === 'publish') {
				$url = get_permalink($target);
				if (!empty($route[2])) {
					$separator = strpos($url, '?') === false ? '?' : '&';
					$url .= $separator . $route[2];
				}
				$element['settings']['link']['url'] = $url . ($route[3] ?? '');
			}
		}

		$image = $element['settings']['image'] ?? array();
		$url = $image['url'] ?? '';
		if (!empty($image['id']) || !is_string($url)) {
			continue;
		}

		$theme_prefix = '/wp-content/themes/medexos-surgical/assets/';
		$cover_prefix = '/wp-content/mu-plugins/medexos-core/assets/covers/';
		if (strpos($url, $theme_prefix) === 0) {
			$file = substr($url, strlen($theme_prefix));
			$element['settings']['image']['url'] = get_template_directory_uri() . '/assets/' . $file;
			if (
				$file === 'medexos-homepage-hero-clean.png' &&
				strpos($element['settings']['_css_classes'] ?? '', 'mx-native-hero-image') !== false &&
				function_exists('medexos_hero_image_data')
			) {
				$hero = medexos_hero_image_data();
				$element['settings']['image']['url'] = $hero['url'];
				$element['settings']['image']['alt'] = $hero['alt'];
			}
		} elseif (strpos((string) wp_parse_url($url, PHP_URL_PATH), $cover_prefix) !== false) {
			$element['settings']['image']['url'] = MEDEXOS_MU_CORE_URL . '/assets/covers/' . basename((string) wp_parse_url($url, PHP_URL_PATH));
		}
	}
	return $elements;
}
