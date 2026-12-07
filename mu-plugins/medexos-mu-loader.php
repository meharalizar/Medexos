<?php
/**
 * Plugin Name: Medexos Surgical Core (MU Loader)
 * Plugin URI: https://medexossurgical.com/
 * Description: Must-use core for Medexos Surgical: custom Elementor Free widgets, shared layouts, verified catalogue PDF email delivery, Rank Math Free integration, and repeatable existing-site updater.
 * Version: 2.0.3
 * Author: Ali Zar
 * License: GPL-2.0-or-later
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
	exit;
}

if (defined('MEDEXOS_MU_CORE_LOADED')) {
	return;
}

/*
 * Safe-load checks. This file works from wp-content/mu-plugins/ (recommended) and also
 * when uploaded through Plugins > Add New. It must never fatal the site, so every
 * precondition is checked and a notice is shown instead of loading when one fails.
 */
$medexos_core_problem = '';
$medexos_core_dir     = __DIR__ . '/medexos-core';
$medexos_core_files   = array('catalogue-data.php', 'shared-layouts.php', 'catalogue-requests.php', 'rank-math-seo.php', 'site-updater.php');

if (version_compare(PHP_VERSION, '7.4', '<')) {
	$medexos_core_problem = 'Medexos Core requires PHP 7.4 or newer.';
} elseif (!is_dir($medexos_core_dir)) {
	$medexos_core_problem = 'The medexos-core folder is missing next to medexos-mu-loader.php. Upload the complete package: the loader file and the medexos-core folder together.';
} else {
	foreach ($medexos_core_files as $medexos_core_file) {
		if (!is_readable($medexos_core_dir . '/' . $medexos_core_file)) {
			$medexos_core_problem = 'Medexos Core is incomplete: medexos-core/' . $medexos_core_file . ' is missing.';
			break;
		}
	}
}
if ('' === $medexos_core_problem && function_exists('medexos_core_business_profile')) {
	$medexos_core_problem = 'Another copy of Medexos Core is already loaded.';
}
if ('' === $medexos_core_problem && function_exists('medexos_handle_request')) {
	$medexos_core_problem = 'The legacy "Medexos Catalogue Requests" plugin is active and conflicts with Medexos Core. Deactivate and delete it.';
}

if ('' !== $medexos_core_problem) {
	add_action('admin_notices', function () use ($medexos_core_problem) {
		if (current_user_can('activate_plugins')) {
			echo '<div class="notice notice-error"><p><strong>Medexos Core was not loaded.</strong> ' . esc_html($medexos_core_problem) . '</p></div>';
		}
	});
	return;
}

define('MEDEXOS_MU_CORE_LOADED', true);
define('MEDEXOS_MU_CORE_VERSION', '2.0.3');
define('MEDEXOS_MU_CORE_DIR', $medexos_core_dir);
define('MEDEXOS_MU_CORE_URL', plugins_url('medexos-core', __FILE__));

foreach ($medexos_core_files as $medexos_core_file) {
	require_once MEDEXOS_MU_CORE_DIR . '/' . $medexos_core_file;
}
unset($medexos_core_problem, $medexos_core_dir, $medexos_core_files, $medexos_core_file);

/**
 * Load Elementor-specific widgets and category registration ONLY when Elementor is active.
 */
add_action('elementor/loaded', function () {
	$elementor_loader = MEDEXOS_MU_CORE_DIR . '/elementor/class-medexos-elementor.php';
	if (is_readable($elementor_loader)) {
		require_once $elementor_loader;
		Medexos_Core_Elementor::init();
	}
});
