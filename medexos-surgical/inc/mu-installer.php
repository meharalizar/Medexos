<?php
/**
 * Explicit administrator installer for the bundled Medexos Core must-use plugin.
 *
 * Never installs files silently. Requires an administrator with `install_plugins`
 * capability to click the confirmation button and pass a WordPress nonce check.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Returns filesystem diagnostics for installing the bundled MU-plugin.
 *
 * @return array
 */
function medexos_mu_installer_diagnostics() {
	$bundle_dir    = trailingslashit(get_template_directory()) . 'mu-bundle';
	$bundle_loader = $bundle_dir . '/medexos-mu-loader.php';
	$bundle_core   = $bundle_dir . '/medexos-core';
	$mu_dir        = defined('WPMU_PLUGIN_DIR') ? WPMU_PLUGIN_DIR : WP_CONTENT_DIR . '/mu-plugins';
	$file_mods_off = defined('DISALLOW_FILE_MODS') && DISALLOW_FILE_MODS;
	$wp_content_ok = is_writable(WP_CONTENT_DIR);
	$mu_exists     = is_dir($mu_dir);
	$mu_writable   = $mu_exists ? is_writable($mu_dir) : $wp_content_ok;

	$active_plugins = (array) get_option('active_plugins', array());
	$legacy_active  = array();
	foreach ($active_plugins as $plugin_file) {
		if (
			strpos($plugin_file, 'medexos-catalogue-requests') !== false ||
			strpos($plugin_file, 'medexos-seo') !== false
		) {
			$legacy_active[] = $plugin_file;
		}
	}

	return array(
		'loaded'         => defined('MEDEXOS_MU_CORE_LOADED') && MEDEXOS_MU_CORE_LOADED,
		'version'        => defined('MEDEXOS_MU_CORE_VERSION') ? MEDEXOS_MU_CORE_VERSION : '',
		'bundle_present' => file_exists($bundle_loader) && is_dir($bundle_core),
		'bundle_dir'     => $bundle_dir,
		'mu_dir'         => $mu_dir,
		'mu_exists'      => $mu_exists,
		'file_mods_off'  => $file_mods_off,
		'mu_writable'    => !$file_mods_off && $mu_writable,
		'legacy_active'  => $legacy_active,
	);
}

/**
 * Recursively copies a directory via WP_Filesystem.
 *
 * @param WP_Filesystem_Base $wp_filesystem Filesystem instance.
 * @param string             $source        Source directory path.
 * @param string             $destination   Destination directory path.
 * @return true|WP_Error
 */
function medexos_mu_copy_directory($wp_filesystem, $source, $destination) {
	if (!$wp_filesystem->is_dir($destination)) {
		if (!$wp_filesystem->mkdir($destination, FS_CHMOD_DIR)) {
			return new WP_Error(
				'medexos_mu_mkdir_failed',
				sprintf(__('Could not create directory: %s', 'medexos'), $destination)
			);
		}
	}

	$entries = scandir($source);
	if (!is_array($entries)) {
		return new WP_Error('medexos_mu_read_failed', __('Could not read bundled MU-plugin directory.', 'medexos'));
	}

	foreach ($entries as $entry) {
		if ($entry === '.' || $entry === '..') {
			continue;
		}
		$src_path = trailingslashit($source) . $entry;
		$dst_path = trailingslashit($destination) . $entry;

		if (is_dir($src_path)) {
			$res = medexos_mu_copy_directory($wp_filesystem, $src_path, $dst_path);
			if (is_wp_error($res)) {
				return $res;
			}
		} else {
			if (!$wp_filesystem->copy($src_path, $dst_path, true, FS_CHMOD_FILE)) {
				return new WP_Error(
					'medexos_mu_copy_failed',
					sprintf(__('Could not copy file to %s', 'medexos'), $dst_path)
				);
			}
		}
	}

	return true;
}

/**
 * Registers the Appearance -> Medexos MU Setup screen.
 */
add_action('admin_menu', function () {
	add_theme_page(
		__('Medexos MU-Plugin Setup', 'medexos'),
		__('Medexos MU Setup', 'medexos'),
		'install_plugins',
		'medexos-mu-setup',
		'medexos_render_mu_setup_page'
	);
});

/**
 * Shows a non-intrusive admin notice when the MU-plugin is not yet installed.
 */
add_action('admin_notices', function () {
	if (!current_user_can('install_plugins')) {
		return;
	}
	if (defined('MEDEXOS_MU_CORE_LOADED') && MEDEXOS_MU_CORE_LOADED) {
		return;
	}
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if ($screen && $screen->id === 'appearance_page_medexos-mu-setup') {
		return;
	}

	$setup_url = admin_url('themes.php?page=medexos-mu-setup');
	echo '<div class="notice notice-info"><p><strong>' . esc_html__('Medexos Surgical:', 'medexos') . '</strong> ';
	echo esc_html__('Catalogue requests, approved PDF email delivery, and Rank Math schema enrichment live in the Medexos Core must-use plugin.', 'medexos') . ' ';
	echo '<a href="' . esc_url($setup_url) . '">' . esc_html__('Open Medexos MU-Plugin Setup', 'medexos') . '</a></p></div>';
});

/**
 * Renders the explicit MU-plugin installer page and handles confirmed installs.
 */
function medexos_render_mu_setup_page() {
	if (!current_user_can('install_plugins')) {
		wp_die(esc_html__('You do not have permission to manage must-use plugins.', 'medexos'));
	}

	$diag    = medexos_mu_installer_diagnostics();
	$message = '';
	$error   = '';

	if (isset($_POST['medexos_install_mu_submit'])) {
		check_admin_referer('medexos_install_mu_plugin');

		if ($diag['file_mods_off']) {
			$error = __('WordPress has DISALLOW_FILE_MODS enabled on this host. Upload medexos-mu-plugins.zip manually into wp-content/mu-plugins/ via SFTP or your hosting File Manager.', 'medexos');
		} elseif (!$diag['bundle_present']) {
			$error = __('The bundled MU-plugin files were not found inside the theme directory. Upload the standalone medexos-mu-plugins.zip package manually.', 'medexos');
		} else {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$creds = request_filesystem_credentials(admin_url('themes.php?page=medexos-mu-setup'), '', false, WP_CONTENT_DIR);
			if ($creds === false) {
				return;
			}
			if (!WP_Filesystem($creds)) {
				$error = __('WordPress could not initialize filesystem access to wp-content/mu-plugins/. Use the manual medexos-mu-plugins.zip upload instructions below.', 'medexos');
			} else {
				global $wp_filesystem;
				$mu_dir = $diag['mu_dir'];

				if (!$wp_filesystem->is_dir($mu_dir) && !$wp_filesystem->mkdir($mu_dir, FS_CHMOD_DIR)) {
					$error = sprintf(
						__('Unable to create %s. Check directory permissions or upload medexos-mu-plugins.zip manually.', 'medexos'),
						$mu_dir
					);
				} else {
					$loader_ok = $wp_filesystem->copy(
						$diag['bundle_dir'] . '/medexos-mu-loader.php',
						trailingslashit($mu_dir) . 'medexos-mu-loader.php',
						true,
						FS_CHMOD_FILE
					);
					$core_res  = $loader_ok
						? medexos_mu_copy_directory($wp_filesystem, $diag['bundle_dir'] . '/medexos-core', trailingslashit($mu_dir) . 'medexos-core')
						: new WP_Error('medexos_mu_loader_failed', __('Could not copy medexos-mu-loader.php into wp-content/mu-plugins/.', 'medexos'));

					if (is_wp_error($core_res)) {
						$error = $core_res->get_error_message();
					} else {
						$message = __('Medexos Core must-use plugin has been installed in wp-content/mu-plugins/. Reload the dashboard to access Tools -> Medexos Catalogue & SEO.', 'medexos');
						$diag    = medexos_mu_installer_diagnostics();
					}
				}
			}
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Medexos Core Must-Use Plugin Setup', 'medexos'); ?></h1>
		<p><?php esc_html_e('The Medexos catalogue request forms, server-side approved PDF delivery, contact form handler, and Rank Math Free JSON-LD enrichment run as a WordPress must-use (MU) plugin.', 'medexos'); ?></p>

		<?php if ($message !== '') : ?>
			<div class="notice notice-success"><p><?php echo esc_html($message); ?></p></div>
		<?php endif; ?>
		<?php if ($error !== '') : ?>
			<div class="notice notice-error"><p><?php echo esc_html($error); ?></p></div>
		<?php endif; ?>

		<?php if (!empty($diag['legacy_active'])) : ?>
			<div class="notice notice-warning">
				<p>
					<strong><?php esc_html_e('Legacy standalone plugin detected:', 'medexos'); ?></strong>
					<?php echo esc_html(implode(', ', $diag['legacy_active'])); ?>.
					<?php esc_html_e('Once the MU-plugin is active, deactivate and remove the old standalone plugin(s) from Plugins -> Installed Plugins so only one integration remains.', 'medexos'); ?>
				</p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e('Environment & Permission Check', 'medexos'); ?></h2>
		<table class="widefat striped" style="max-width:820px">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e('Medexos MU-Plugin Status', 'medexos'); ?></strong></td>
					<td>
						<?php
						if ($diag['loaded']) {
							echo esc_html(sprintf(__('Active (version %s)', 'medexos'), $diag['version']));
						} else {
							esc_html_e('Not yet active', 'medexos');
						}
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Target Directory', 'medexos'); ?></strong></td>
					<td><code><?php echo esc_html($diag['mu_dir']); ?></code></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('File Modifications Allowed', 'medexos'); ?></strong></td>
					<td><?php echo $diag['file_mods_off'] ? esc_html__('Blocked (DISALLOW_FILE_MODS is true)', 'medexos') : esc_html__('Allowed', 'medexos'); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('MU-Plugins Directory Writable', 'medexos'); ?></strong></td>
					<td><?php echo $diag['mu_writable'] ? esc_html__('Writable', 'medexos') : esc_html__('Not writable by PHP (manual upload required)', 'medexos'); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Bundled Files Inside Theme', 'medexos'); ?></strong></td>
					<td><?php echo $diag['bundle_present'] ? esc_html__('Ready', 'medexos') : esc_html__('Missing (use standalone ZIP)', 'medexos'); ?></td>
				</tr>
			</tbody>
		</table>

		<h2 style="margin-top:24px"><?php esc_html_e('Option 1: Install or Update via WordPress Admin (Explicit Confirmation)', 'medexos'); ?></h2>
		<?php if ($diag['mu_writable'] && $diag['bundle_present']) : ?>
			<p><?php esc_html_e('Click the button below to copy medexos-mu-loader.php and medexos-core/ into wp-content/mu-plugins/. Nothing is written until you confirm.', 'medexos'); ?></p>
			<form method="post">
				<?php wp_nonce_field('medexos_install_mu_plugin'); ?>
				<p>
					<button type="submit" name="medexos_install_mu_submit" value="1" class="button button-primary">
						<?php echo $diag['loaded'] ? esc_html__('Update Medexos MU-Plugin Files', 'medexos') : esc_html__('Install Medexos MU-Plugin Now', 'medexos'); ?>
					</button>
				</p>
			</form>
		<?php else : ?>
			<p><?php esc_html_e('One-click installation is unavailable on this host because wp-content/mu-plugins/ is not writable or DISALLOW_FILE_MODS is enabled. Use Option 2 below.', 'medexos'); ?></p>
		<?php endif; ?>

		<h2 style="margin-top:24px"><?php esc_html_e('Option 2: Manual Installation (Recommended for Locked/Managed Hosting)', 'medexos'); ?></h2>
		<ol style="max-width:760px">
			<li><?php esc_html_e('Download the standalone medexos-mu-plugins.zip archive provided with this release.', 'medexos'); ?></li>
			<li><?php esc_html_e('Connect via SFTP or your hosting File Manager and open wp-content/mu-plugins/ (create the mu-plugins folder if it does not exist).', 'medexos'); ?></li>
			<li><?php esc_html_e('Extract medexos-mu-plugins.zip directly inside wp-content/mu-plugins/ so wp-content/mu-plugins/medexos-mu-loader.php and wp-content/mu-plugins/medexos-core/ sit directly inside that folder.', 'medexos'); ?></li>
			<li><?php esc_html_e('Open Plugins -> Must-Use in wp-admin to confirm "Medexos Surgical Core (Catalogues & Rank Math Integration)" is loaded, then deactivate any older standalone Medexos plugins.', 'medexos'); ?></li>
			<li><?php esc_html_e('Keep Rank Math SEO (Free) active as your sole SEO plugin, and open Tools -> Medexos Catalogue & SEO to verify SMTP email delivery and sync Rank Math metadata.', 'medexos'); ?></li>
		</ol>
	</div>
	<?php
}
