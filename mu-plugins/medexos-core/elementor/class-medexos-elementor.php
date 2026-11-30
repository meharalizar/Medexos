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
