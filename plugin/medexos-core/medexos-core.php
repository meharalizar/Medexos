<?php
/**
 * Plugin Name: Medexos Core
 * Description: Demo import, Elementor layouts and forms, catalogue email, Rank Math support and release updates for Medexos Surgical.
 * Version: 2.0.10
 * Requires PHP: 7.4
 * Author: Ali Zar
 */

if (!defined('ABSPATH')) {
	exit;
}

add_action('plugins_loaded', function () {
	$active = array_merge(
		(array) get_option('active_plugins', array()),
		is_multisite() ? array_keys((array) get_site_option('active_sitewide_plugins', array())) : array()
	);
	$legacy = array_filter($active, function ($file) {
		return (bool) preg_match('~(?:^|/)(?:medexos-catalogue-requests|medexos-seo)\.php$~', $file);
	});
	$problem = '';
	if (defined('MEDEXOS_MU_CORE_LOADED') || function_exists('medexos_core_business_profile')) {
		$problem = __('An older Medexos Core is already loaded. Back up the site and ask your host to remove the old Medexos MU loader from Must-Use Plugins. Leave the regular Medexos Core plugin active.', 'medexos');
	} elseif ($legacy || function_exists('medexos_handle_request') || function_exists('medexos_seo_apply')) {
		$problem = __('Deactivate the legacy Medexos Catalogue Requests and Medexos SEO plugins under Plugins. Keep Medexos Core active.', 'medexos');
	}
	if ($problem) {
		add_action('admin_notices', function () use ($problem) {
			if (current_user_can('activate_plugins')) {
				echo '<div class="notice notice-warning"><p><strong>Medexos Core</strong> ' . esc_html($problem) . '</p></div>';
			}
		});
		define('MEDEXOS_CORE_CONFLICT', $problem);
		return;
	}

	define('MEDEXOS_CORE_REGULAR', true);
	define('MEDEXOS_CORE_PLUGIN_URL', plugin_dir_url(__FILE__));
	// These constants also support sites and layouts built with the previous Core.
	define('MEDEXOS_MU_CORE_LOADED', true);
	define('MEDEXOS_MU_CORE_VERSION', '2.0.10');
	define('MEDEXOS_MU_CORE_DIR', __DIR__ . '/medexos-core');
	define('MEDEXOS_MU_CORE_URL', plugins_url('medexos-core', __FILE__));

	foreach (array('catalogue-data', 'shared-layouts', 'catalogue-requests', 'rank-math-seo', 'site-updater', 'demo-importer') as $file) {
		require_once MEDEXOS_MU_CORE_DIR . '/' . $file . '.php';
	}

	$load_elementor = function () {
		require_once MEDEXOS_MU_CORE_DIR . '/elementor/class-medexos-elementor.php';
		Medexos_Core_Elementor::init();
	};
	if (did_action('elementor/loaded')) {
		$load_elementor();
	} else {
		add_action('elementor/loaded', $load_elementor);
	}
}, 1);
