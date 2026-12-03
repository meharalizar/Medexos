<?php
/* Plugin Name: Medexos Catalogue Requests
Description: Catalogue landing pages and request forms for Medexos Surgical.
Version: 0.1.1
*/
if (!defined('ABSPATH')) exit;
/* Superseded by Medexos Core (MU plugin). Loading both causes 'Cannot redeclare' fatals, so stand down. */
if (defined('MEDEXOS_MU_CORE_LOADED') || function_exists('medexos_core_business_profile')) {
	add_action('admin_notices', function () { if (current_user_can('activate_plugins')) { echo '<div class="notice notice-warning"><p><strong>Medexos Catalogue Requests</strong> is superseded by Medexos Core and has been disabled automatically. Please deactivate and delete this legacy plugin.</p></div>'; } });
	return;
}
/* Function declarations live in a separate file: PHP hoists top-level functions, so a guard + return in the same file would not prevent 'Cannot redeclare'. */
require_once __DIR__ . '/legacy-core.php';
