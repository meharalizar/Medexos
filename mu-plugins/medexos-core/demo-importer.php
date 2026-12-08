<?php
/** Dashboard demo installation for the regular Medexos Core plugin. */
if (!defined('ABSPATH')) {
	exit;
}

const MEDEXOS_DEMO_JOB = 'medexos_demo_job';
const MEDEXOS_DEMO_BACKUP = 'medexos_demo_backup';

function medexos_demo_is_stock_privacy($post) {
	if (!$post || $post->post_status !== 'draft' || (int) get_option('wp_page_for_privacy_policy') !== (int) $post->ID) {
		return false;
	}
	require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
	return $post->post_content === WP_Privacy_Policy_Content::get_default_content();
}

function medexos_demo_is_fresh() {
	if (get_option('show_on_front') !== 'posts' || get_option('page_on_front') || wp_get_nav_menus()) {
		return false;
	}
	$posts = get_posts(array(
		'post_type' => array('page', 'post'), 'post_status' => array('publish', 'draft', 'private', 'pending', 'future'),
		'numberposts' => 4, 'suppress_filters' => true,
	));
	foreach ($posts as $post) {
		if (medexos_demo_is_stock_privacy($post)) {
			continue;
		}
		if (
			!in_array($post->post_name, array('sample-page', 'hello-world'), true) ||
			$post->post_date !== $post->post_modified || get_post_meta($post->ID, '_elementor_data', true)
		) {
			return false;
		}
	}
	return true;
}

function medexos_demo_dependencies() {
	if (!function_exists('medexos_default_theme_options')) {
		return new WP_Error('medexos_theme', __('Install and activate the Medexos Surgical theme under Appearance → Themes.', 'medexos'));
	}
	if (!did_action('elementor/loaded') || !post_type_exists('elementor_library')) {
		return new WP_Error('medexos_elementor', __('Install and activate Elementor Website Builder (Free) under Plugins → Add New.', 'medexos'));
	}
	return true;
}

function medexos_demo_sequence($manifest) {
	$steps = array();
	foreach (array('pages', 'reusable_blocks', 'shared_layouts') as $bucket) {
		foreach ($manifest[$bucket] as $index => $spec) {
			$steps[] = array('bucket' => $bucket, 'index' => $index, 'title' => $spec['title']);
		}
	}
	return $steps;
}

function medexos_demo_option_keys() {
	return array(MEDEXOS_OPTIONS_KEY, 'show_on_front', 'page_on_front', 'wp_page_for_privacy_policy', 'permalink_structure', 'nav_menu_locations');
}

function medexos_demo_seed_menu($title, $location, $entries, &$backup) {
	$locations = get_nav_menu_locations();
	if (!empty($locations[$location])) {
		return true;
	}

	// Recover a menu whose creation succeeded before the request was interrupted.
	$menu_name = $title . ' (' . substr($backup['job_id'], 0, 8) . ')';
	$menu = wp_get_nav_menu_object($menu_name);
	$id = $menu ? (int) $menu->term_id : wp_create_nav_menu($menu_name);
	if (is_wp_error($id)) {
		return $id;
	}
	$backup['menus'][$location] = $id;
	update_option(MEDEXOS_DEMO_BACKUP, $backup, false);
	$existing = array();
	foreach ((array) wp_get_nav_menu_items($id) as $item) {
		$existing[get_post_field('post_title', $item->ID) . ':' . $item->object_id . ':' . $item->menu_item_parent] = (int) $item->ID;
	}
	$parents = array();
	foreach ($entries as $entry) {
		list($label, $slug, $parent) = $entry;
		$page = medexos_updater_find_by_slug($slug);
		if (!$page || $page->post_status !== 'publish') {
			return new WP_Error('medexos_menu_page', sprintf(__('The published page needed for the menu is missing: %s', 'medexos'), $slug));
		}
		$parent_id = $parents[$parent] ?? 0;
		$key = $label . ':' . $page->ID . ':' . $parent_id;
		$item = $existing[$key] ?? wp_update_nav_menu_item($id, 0, array(
			'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => (int) $page->ID,
			'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent_id,
		));
		if (is_wp_error($item)) {
			return $item;
		}
		$parents[$slug] = $parents[$slug] ?? $item;
	}
	$locations[$location] = $id;
	set_theme_mod('nav_menu_locations', $locations);
	return true;
}

function medexos_demo_setup_site(&$backup) {
	$home = medexos_updater_find_by_slug('home');
	$privacy = medexos_updater_find_by_slug('privacy-policy');
	$header = medexos_updater_find_by_slug('medexos-shared-header', 'medexos_layout');
	$footer = medexos_updater_find_by_slug('medexos-shared-footer', 'medexos_layout');
	$quality = medexos_updater_find_by_slug('medexos-shared-quality', 'medexos_layout');
	if (!$home || !$privacy || !$header || !$footer || !$quality) {
		return new WP_Error('medexos_demo_incomplete', __('A required page or shared layout is missing. Roll back this import and try again.', 'medexos'));
	}

	$primary = array(
		array('Home', 'home', ''), array('About', 'who-we-are', ''),
		array('Who We Are', 'who-we-are', 'who-we-are'), array('Quality', 'quality', 'who-we-are'),
		array('Solutions', 'for-professionals', ''), array('For Professionals', 'for-professionals', 'for-professionals'),
		array('For B2B / Sales', 'for-b2b-sales', 'for-professionals'), array('B2B Partnerships', 'b2b-partnerships', 'for-professionals'),
		array('Catalogues', 'portfolio', ''), array('All Catalogues', 'portfolio', 'portfolio'),
	);
	foreach (medexos_catalogues() as $slug => $catalogue) {
		$primary[] = array($catalogue['title'], $slug, 'portfolio');
	}
	$primary[] = array('Contact', 'contact', '');
	$result = medexos_demo_seed_menu('Medexos Primary', 'primary', $primary, $backup);
	if (is_wp_error($result)) {
		return $result;
	}
	$result = medexos_demo_seed_menu('Medexos Footer', 'footer', array(
		array('Home', 'home', ''), array('About Medexos', 'who-we-are', ''),
		array('Quality', 'quality', ''), array('Catalogue Downloads', 'portfolio', ''), array('Contact', 'contact', ''),
	), $backup);
	if (is_wp_error($result)) {
		return $result;
	}

	update_option('page_on_front', (int) $home->ID);
	update_option('show_on_front', 'page');
	update_option('wp_page_for_privacy_policy', (int) $privacy->ID);
	if (!get_option('permalink_structure')) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure('/%postname%/');
		flush_rewrite_rules();
	}
	$opts = get_option(MEDEXOS_OPTIONS_KEY, array());
	if (!is_array($opts)) {
		$opts = array();
	}
	$opts += medexos_default_theme_options();
	foreach (array('header' => $header, 'footer' => $footer) as $region => $layout) {
		$key = $region . '_layout_global';
		if (!$opts[$key]) {
			$opts[$key] = (int) $layout->ID;
		}
	}
	update_option(MEDEXOS_OPTIONS_KEY, $opts, false);
	return true;
}

function medexos_demo_rollback() {
	$backup = get_option(MEDEXOS_DEMO_BACKUP);
	if (!$backup) {
		return new WP_Error('medexos_demo_backup', __('There is no demo import to roll back.', 'medexos'));
	}
	if (!empty($backup['posts']) || !empty($backup['created'])) {
		$result = medexos_updater_rollback(MEDEXOS_DEMO_BACKUP);
		if (is_wp_error($result)) {
			return $result;
		}
	}
	foreach ($backup['menus'] ?? array() as $id) {
		wp_delete_nav_menu($id);
	}
	foreach ($backup['options'] ?? array() as $key => $value) {
		if ($key === 'nav_menu_locations') {
			set_theme_mod($key, $value);
		} elseif ($value === null) {
			delete_option($key);
		} else {
			update_option($key, $value);
		}
	}
	global $wp_rewrite;
	$wp_rewrite->init();
	flush_rewrite_rules();
	delete_option(MEDEXOS_DEMO_JOB);
	delete_option(MEDEXOS_DEMO_BACKUP);
	return array('message' => __('Demo rollback finished.', 'medexos'));
}

function medexos_demo_command($command, $replace) {
	if ($command === 'rollback') {
		return medexos_demo_rollback();
	}
	$result = medexos_demo_dependencies();
	if (is_wp_error($result)) {
		return $result;
	}
	if ($command === 'preview') {
		$result = medexos_updater_run(array('dry_run' => true, 'replace_existing' => $replace));
		if (is_wp_error($result)) {
			return $result;
		}
		$result['fresh'] = medexos_demo_is_fresh();
		return $result;
	}

	$manifest = medexos_updater_load_manifest();
	if (is_wp_error($manifest)) {
		return $manifest;
	}
	$steps = medexos_demo_sequence($manifest);
	$job = get_option(MEDEXOS_DEMO_JOB);
	if (!$job || !empty($job['complete'])) {
		$plan = medexos_updater_run(array('dry_run' => true, 'replace_existing' => $replace));
		if ($job && !$plan['counts']['updated'] && !$plan['counts']['created']) {
			return array('complete' => true, 'message' => __('Existing content and settings were preserved. The demo is already installed.', 'medexos'));
		}
		$job = array('id' => wp_generate_uuid4(), 'version' => $manifest['version'], 'done' => 0, 'replace' => $replace, 'fresh' => medexos_demo_is_fresh());
		$backup = array('created_at' => gmdate('c'), 'version' => $manifest['version'], 'posts' => array(), 'created' => array(), 'job_id' => $job['id']);
		if ($job['fresh']) {
			foreach (medexos_demo_option_keys() as $key) {
				$backup['options'][$key] = $key === 'nav_menu_locations' ? get_nav_menu_locations() : get_option($key, null);
			}
		}
		update_option(MEDEXOS_DEMO_BACKUP, $backup, false);
		update_option(MEDEXOS_DEMO_JOB, $job, false);
	}
	if ($job['version'] !== $manifest['version']) {
		return new WP_Error('medexos_demo_version', __('The release changed during import. Roll back the interrupted import before starting a new one.', 'medexos'));
	}

	if (isset($steps[$job['done']])) {
		$step = $steps[$job['done']];
		$result = medexos_updater_run(array('replace_existing' => $job['replace'], 'demo' => $job + $step));
		if (is_wp_error($result)) {
			return $result;
		}
		$job['done']++;
		update_option(MEDEXOS_DEMO_JOB, $job, false);
		return array('done' => $job['done'], 'total' => count($steps) + 1, 'message' => $step['title']);
	}

	if ($job['fresh']) {
		$backup = get_option(MEDEXOS_DEMO_BACKUP);
		$result = medexos_demo_setup_site($backup);
		if (is_wp_error($result)) {
			return $result;
		}
	}
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	$job['complete'] = true;
	update_option(MEDEXOS_DEMO_JOB, $job, false);
	return array('complete' => true, 'message' => __('Demo import finished. Open the website to review it.', 'medexos'));
}

add_action('wp_ajax_medexos_demo', function () {
	check_ajax_referer('medexos_demo');
	if (!current_user_can('manage_options')) {
		wp_send_json_error(array('message' => __('You do not have permission to import the demo.', 'medexos')), 403);
	}
	$command = sanitize_key(wp_unslash($_POST['command'] ?? ''));
	if (!in_array($command, array('preview', 'step', 'rollback'), true)) {
		wp_send_json_error(array('message' => __('Unknown setup action.', 'medexos')), 400);
	}

	// The database lock also releases on interrupted requests or closed connections.
	global $wpdb;
	$lock = 'mx-demo-' . md5(DB_NAME . ':' . $wpdb->prefix);
	if ((string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
		wp_send_json_error(array('message' => __('A setup request is still running. Wait a moment, then retry.', 'medexos')), 409);
	}
	try {
		$result = medexos_demo_command($command, !empty($_POST['replace']));
	} finally {
		$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
	}
	if (is_wp_error($result)) {
		wp_send_json_error(array('message' => $result->get_error_message()), 400);
	}
	wp_send_json_success($result);
});

function medexos_demo_screen() {
	if (!current_user_can('manage_options')) {
		return;
	}
	$ready = medexos_demo_dependencies();
	$job = get_option(MEDEXOS_DEMO_JOB);
	$paused = $job && empty($job['complete']);
	$manifest = medexos_updater_load_manifest();
	$total = is_wp_error($manifest) ? 1 : count(medexos_demo_sequence($manifest)) + 1;
	wp_enqueue_script('medexos-demo', MEDEXOS_CORE_PLUGIN_URL . 'demo-import.js', array(), MEDEXOS_MU_CORE_VERSION, true);
	wp_localize_script('medexos-demo', 'medexosDemo', array(
		'url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('medexos_demo'), 'paused' => (bool) $paused,
	));
	?>
	<div class="wrap" id="medexos-demo">
		<h1>Medexos Setup</h1>
		<img width="460" style="max-width:100%;height:auto" src="<?php echo esc_url(get_theme_file_uri('assets/medexos-homepage-hero-clean.png')); ?>" alt="Medexos surgical instrument hero artwork">
		<p>Import 29 Medexos pages, including seven dedicated catalogue viewers, plus nine reusable Elementor blocks and three shared layouts. The seven packaged PDFs are registered from the plugin at the current site URL. On a fresh site, setup also assigns the homepage, menus and site-wide layouts. All catalogue and enquiry forms are built into the pages.</p>
		<p><a href="<?php echo esc_url(home_url('/')); ?>">View website</a> · <a href="<?php echo esc_url(admin_url('themes.php?page=medexos-theme-options')); ?>">Theme Options</a></p>
		<?php foreach (array('header' => 'Edit Header', 'footer' => 'Edit Footer', 'quality' => 'Edit Quality Layout') as $region => $label) :
			$id = medexos_get_assigned_layout_id($region);
			if ($id && current_user_can('edit_post', $id)) : ?>
				<p><a class="button" href="<?php echo esc_url(add_query_arg(array('post' => $id, 'action' => 'elementor'), admin_url('post.php'))); ?>"><?php echo esc_html($label); ?></a></p>
			<?php endif;
		endforeach; ?>
		<?php if (is_wp_error($ready)) : ?>
			<div class="notice notice-warning"><p><?php echo esc_html($ready->get_error_message()); ?></p></div>
		<?php endif; ?>
		<p>Take a full database and files backup before updating an existing site. By default populated content, form settings, menus and options are preserved.</p>
		<label><input type="checkbox" id="medexos-demo-replace" <?php disabled((bool) $paused); ?>> Replace content and Elementor layouts of matching records in place</label>
		<p>
			<button class="button" data-medexos="preview" <?php disabled(is_wp_error($ready) || $paused); ?>>Dry run</button>
			<button class="button button-primary" data-medexos="step" <?php disabled(is_wp_error($ready)); ?>><?php echo $paused ? 'Resume import' : 'Import Demo'; ?></button>
			<button class="button" data-medexos="rollback" <?php disabled(!get_option(MEDEXOS_DEMO_BACKUP)); ?>>Roll back demo</button>
		</p>
		<progress id="medexos-demo-progress" value="<?php echo esc_attr(!empty($job['complete']) ? $total : ($job['done'] ?? 0)); ?>" max="<?php echo esc_attr($total); ?>" style="width: min(100%,30rem)"></progress>
		<p id="medexos-demo-status" role="status" aria-live="polite"><?php if ($paused) { echo 'An unfinished import can be resumed.'; } elseif (!empty($job['complete'])) { echo 'Demo import finished. Open the website to review it.'; } ?></p>
		<ul id="medexos-demo-plan"></ul>
	</div>
	<?php
}
