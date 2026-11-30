<?php
/**
 * Plugin Name: Medexos Surgical Core (MU Loader)
 * Plugin URI: https://medexossurgical.com/
 * Description: Must-use core for Medexos Surgical: custom Elementor Free widgets, shared layouts, verified catalogue PDF email delivery, Rank Math Free integration, and repeatable existing-site updater.
 * Version: 2.0.1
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

define('MEDEXOS_MU_CORE_LOADED', true);
define('MEDEXOS_MU_CORE_VERSION', '2.0.1');
define('MEDEXOS_MU_CORE_DIR', __DIR__ . '/medexos-core');
define('MEDEXOS_MU_CORE_URL', plugins_url('medexos-core', __FILE__));

if (!is_dir(MEDEXOS_MU_CORE_DIR)) {
	return;
}

require_once MEDEXOS_MU_CORE_DIR . '/catalogue-data.php';
require_once MEDEXOS_MU_CORE_DIR . '/shared-layouts.php';
require_once MEDEXOS_MU_CORE_DIR . '/catalogue-requests.php';
require_once MEDEXOS_MU_CORE_DIR . '/rank-math-seo.php';
require_once MEDEXOS_MU_CORE_DIR . '/site-updater.php';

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
