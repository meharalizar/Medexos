<?php
/**
 * Medexos Surgical Core — Repeatable Existing-Site Release Updater
 *
 * Matches all 22 Medexos pages, 9 Reusable Blocks, and 2 Shared Layouts strictly by slug,
 * updates existing pages in place while preserving page IDs, URLs, publication status,
 * saved Theme Options, and Rank Math administrator overrides, resolves target-site media
 * URLs without assuming source-site IDs, and provides dry-run + automatic backup/rollback.
 *
 * Running this updater multiple times creates ZERO duplicate pages, blocks, or media.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

define('MEDEXOS_BACKUP_OPTION_KEY', 'medexos_release_backup_snapshot');

/**
 * Loads the bundled Medexos release manifest (generated alongside medexos-pages-import.xml).
 *
 * @return array<string, mixed>|WP_Error
 */
function medexos_updater_load_manifest() {
	$path = MEDEXOS_MU_CORE_DIR . '/release-data/pages-manifest.json';
	if (!is_readable($path)) {
		return new WP_Error('medexos_manifest_missing', __('Bundled release manifest (release-data/pages-manifest.json) was not found.', 'medexos'));
	}

	$raw  = (string) file_get_contents($path);
	$data = json_decode($raw, true);

	if (!is_array($data) || empty($data['pages']) || !is_array($data['pages'])) {
		return new WP_Error('medexos_manifest_invalid', __('Release manifest JSON is invalid or incomplete.', 'medexos'));
	}

	return $data;
}

/**
 * Finds an existing non-trashed post by exact slug (post_name) and post_type.
 * For `home`, checks the assigned static front page (`page_on_front`) first.
 *
 * @param string $slug      Exact post_name.
 * @param string $post_type Post type (page, elementor_library, medexos_layout).
 * @return WP_Post|null
 */
function medexos_updater_find_by_slug($slug, $post_type = 'page') {
	$slug = sanitize_title((string) $slug);

	if ($post_type === 'page' && $slug === 'home') {
		$front_id = (int) get_option('page_on_front', 0);
		if ($front_id > 0) {
			$front_post = get_post($front_id);
			if ($front_post && $front_post->post_type === 'page' && $front_post->post_status !== 'trash') {
				return $front_post;
			}
		}
	}

	$query = new WP_Query(array(
		'name'                   => $slug,
		'post_type'              => $post_type,
		'post_status'            => array('publish', 'draft', 'pending', 'private', 'future'),
		'posts_per_page'         => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	));

	return !empty($query->posts) ? $query->posts[0] : null;
}

/**
 * Looks up an existing target-site Media Library attachment by filename (without creating duplicates).
 *
 * @param string $filename Base filename, e.g. manufacturing-precision.jpg
 * @return array{id: int, url: string}|null
 */
function medexos_updater_find_target_media($filename) {
	global $wpdb;

	$base = sanitize_file_name(basename((string) $filename));
	if ($base === '') {
		return null;
	}

	$stem = pathinfo($base, PATHINFO_FILENAME);
	if ($stem === '') {
		return null;
	}

	// Safe parameterized query checking exact file or webp/scaled variant in uploads.
	$like_exact = '%' . $wpdb->esc_like('/' . $base);
	$like_stem  = '%' . $wpdb->esc_like('/' . $stem . '.');

	$att_id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT pm.post_id
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = '_wp_attached_file'
			   AND p.post_type = 'attachment'
			   AND p.post_status = 'inherit'
			   AND (pm.meta_value LIKE %s OR pm.meta_value LIKE %s)
			 ORDER BY pm.post_id DESC
			 LIMIT 1",
			$like_exact,
			$like_stem
		)
	);

	if ($att_id > 0) {
		$url = wp_get_attachment_url($att_id);
		if ($url) {
			return array(
				'id'  => $att_id,
				'url' => $url,
			);
		}
	}

	return null;
}

/**
 * Resolves theme/MU asset URLs and optional target-site attachment IDs inside an Elementor node tree.
 * Never assumes source-site numeric attachment IDs.
 *
 * @param array<int, mixed> $elements Elementor JSON node array.
 * @return array<int, mixed>
 */
function medexos_updater_resolve_elementor_refs($elements) {
	$theme_uri = trailingslashit(get_template_directory_uri()) . 'assets/';
	$mu_uri    = trailingslashit(MEDEXOS_MU_CORE_URL) . 'assets/covers/';

	$walk = function (&$nodes) use (&$walk, $theme_uri, $mu_uri) {
		if (!is_array($nodes)) {
			return;
		}
		foreach ($nodes as &$node) {
			if (!is_array($node)) {
				continue;
			}
			if (isset($node['settings']) && is_array($node['settings'])) {
				foreach (array('image', 'custom_image', 'facility_image', 'owner_portrait', 'brand_logo', 'map_image') as $img_key) {
					if (isset($node['settings'][$img_key]) && is_array($node['settings'][$img_key]) && !empty($node['settings'][$img_key]['url'])) {
						$raw_url = (string) $node['settings'][$img_key]['url'];
						$node['settings'][$img_key]['id'] = '';

						if (strpos($raw_url, '/wp-content/themes/medexos-surgical/assets/') !== false) {
							$parsed_path = (string) wp_parse_url($raw_url, PHP_URL_PATH);
							$marker      = '/wp-content/themes/medexos-surgical/assets/';
							$rel_path    = ltrim(substr($parsed_path, strpos($parsed_path, $marker) + strlen($marker)), '/');
							$fname       = basename($rel_path);
							// Keep exact approved hero on theme asset path unless admin overrides in Theme Options.
							if ($fname === 'medexos-homepage-hero-clean.png') {
								$node['settings'][$img_key]['url'] = $theme_uri . $rel_path;
							} else {
								$matched = medexos_updater_find_target_media($fname);
								if ($matched) {
									$node['settings'][$img_key]['id']  = $matched['id'];
									$node['settings'][$img_key]['url'] = $matched['url'];
								} else {
									$node['settings'][$img_key]['url'] = $theme_uri . $rel_path;
								}
							}
						} elseif (strpos($raw_url, '/wp-content/mu-plugins/medexos-core/assets/covers/') !== false) {
							$fname = basename(wp_parse_url($raw_url, PHP_URL_PATH));
							$node['settings'][$img_key]['url'] = $mu_uri . $fname;
						}
					}
				}
			}
			if (!empty($node['elements']) && is_array($node['elements'])) {
				$walk($node['elements']);
			}
		}
	};

	$walk($elements);
	return $elements;
}

/**
 * Runs the repeatable existing-site release update (or dry-run inspection).
 *
 * @param array<string, mixed> $args Options: dry_run (bool), overwrite_rankmath (bool), update_blocks (bool), update_layouts (bool).
 * @return array<string, mixed>|WP_Error
 */
function medexos_updater_run($args = array()) {
	$manifest = medexos_updater_load_manifest();
	if (is_wp_error($manifest)) {
		return $manifest;
	}

	$demo = $args['demo'] ?? array();
	$backup_key = $demo ? MEDEXOS_DEMO_BACKUP : MEDEXOS_BACKUP_OPTION_KEY;
	if (isset($demo['bucket'], $demo['index'])) {
		$bucket = $demo['bucket'];
		$index = $demo['index'];
		foreach (array('pages', 'reusable_blocks', 'shared_layouts') as $key) {
			$manifest[$key] = $key === $bucket ? array_slice($manifest[$key], $index, 1) : array();
		}
	}
	$record_marker = $demo ? array('_medexos_demo_run' => $demo['id']) : array();

	$dry_run            = !empty($args['dry_run']);
	$replace_existing   = !empty($args['replace_existing']);
	$overwrite_rankmath = !empty($args['overwrite_rankmath']);
	$publish_legal      = !empty($args['publish_legal_pages']);
	$legal_slugs        = array('legal-notice', 'privacy-policy', 'terms-and-conditions');
	$update_blocks      = !isset($args['update_blocks']) || !empty($args['update_blocks']);
	$update_layouts     = !isset($args['update_layouts']) || !empty($args['update_layouts']);
	$release_ver        = (string) ($manifest['version'] ?? MEDEXOS_MU_CORE_VERSION);

	$report = array(
		'dry_run'    => $dry_run,
		'version'    => $release_ver,
		'pages'      => array(),
		'blocks'     => array(),
		'layouts'    => array(),
		'counts'     => array('updated' => 0, 'created' => 0, 'skipped' => 0),
		'backup_ids' => array(),
	);

	$backup_snapshot = ($demo ? get_option($backup_key, null) : null) ?: array(
		'created_at' => gmdate('c'),
		'version'    => $release_ver,
		'posts'      => array(),
		'created'    => array(),
	);

	$capture_backup = function ($post) use (&$backup_snapshot, &$report, $backup_key) {
		$pid = (int) $post->ID;
		if (isset($backup_snapshot['posts'][$pid]) || in_array($pid, $backup_snapshot['created'], true)) {
			return;
		}
		$backup_snapshot['posts'][$pid] = array(
			'ID'                      => $pid,
			'post_type'               => $post->post_type,
			'post_name'               => $post->post_name,
			'post_title'              => $post->post_title,
			'post_status'             => $post->post_status,
			'post_content'            => $post->post_content,
			'_wp_page_template'       => (string) get_post_meta($pid, '_wp_page_template', true),
			'_elementor_edit_mode'    => (string) get_post_meta($pid, '_elementor_edit_mode', true),
			'_elementor_template_type'=> (string) get_post_meta($pid, '_elementor_template_type', true),
			'_elementor_version'      => (string) get_post_meta($pid, '_elementor_version', true),
			'_elementor_data'         => (string) get_post_meta($pid, '_elementor_data', true),
			'_medexos_seo_guide'      => (string) get_post_meta($pid, '_medexos_seo_guide', true),
			'_medexos_release_slug'   => (string) get_post_meta($pid, '_medexos_release_slug', true),
			'_medexos_release_version' => (string) get_post_meta($pid, '_medexos_release_version', true),
			'rank_math_title'         => (string) get_post_meta($pid, 'rank_math_title', true),
			'rank_math_description'   => (string) get_post_meta($pid, 'rank_math_description', true),
			'rank_math_focus_keyword' => (string) get_post_meta($pid, 'rank_math_focus_keyword', true),
		);
		$report['backup_ids'][] = $pid;
		update_option($backup_key, $backup_snapshot, false);
	};

	$record_created = function ($id) use (&$backup_snapshot, $backup_key) {
		if (in_array((int) $id, $backup_snapshot['created'], true)) {
			return;
		}
		$backup_snapshot['created'][] = (int) $id;
		update_option($backup_key, $backup_snapshot, false);
	};

	$retry_post = function ($post) use ($demo, &$backup_snapshot, $record_created) {
		if (!$post || !$demo) {
			return false;
		}
		if (get_post_meta($post->ID, '_medexos_demo_run', true) === $demo['id']) {
			$record_created($post->ID);
			return true;
		}
		return isset($backup_snapshot['posts'][$post->ID]);
	};

	// 1. Sync WordPress pages in place by slug
	foreach ($manifest['pages'] as $page_spec) {
		$slug        = sanitize_title((string) ($page_spec['slug'] ?? ''));
		$title       = (string) ($page_spec['title'] ?? '');
		$init_status = in_array(($page_spec['status'] ?? 'publish'), array('publish', 'draft'), true)
			? (string) $page_spec['status']
			: 'publish';
		$existing    = medexos_updater_find_by_slug($slug, 'page');
		$el_nodes    = isset($page_spec['elementor_data']) && is_array($page_spec['elementor_data'])
			? medexos_updater_resolve_elementor_refs($page_spec['elementor_data'])
			: array();
		$has_el      = !empty($el_nodes);
		$html_body   = (string) ($page_spec['content_html'] ?? '');

		$retry = $retry_post($existing);
		$stock_privacy = $existing && $slug === 'privacy-policy' && !empty($demo['fresh']) && medexos_demo_is_stock_privacy($existing);
		if ($existing && !$replace_existing && !$retry && !$stock_privacy && (
			trim((string) $existing->post_content) !== '' ||
			trim((string) get_post_meta($existing->ID, '_elementor_data', true)) !== ''
		)) {
			$report['counts']['skipped']++;
			$report['pages'][] = array(
				'slug' => $slug, 'action' => 'preserve_existing', 'id' => $existing->ID, 'status' => $existing->post_status,
			);
			continue;
		}

		if ($existing) {
			$will_publish_legal = $stock_privacy || ($publish_legal && in_array($slug, $legal_slugs, true) && $existing->post_status !== 'publish');
			$target_status      = $will_publish_legal ? 'publish' : $existing->post_status;
			$report['counts']['updated']++;
			$report['pages'][] = array(
				'slug'   => $slug,
				'action' => $will_publish_legal ? 'update_and_publish' : 'update_in_place',
				'id'     => $existing->ID,
				'status' => $target_status,
				'title'  => $existing->post_title,
			);

			if (!$dry_run) {
				$capture_backup($existing);
				// Preserve existing ID, post_name (URL), post_parent, and post_status (unless publish_legal_pages is explicitly checked).
				$update_payload = array(
					'ID'           => $existing->ID,
					'post_content' => wp_slash($html_body),
				);
				if ($will_publish_legal) {
					$update_payload['post_status'] = 'publish';
				}
				$updated = wp_update_post($update_payload, true);
				if (is_wp_error($updated)) {
					return $updated;
				}
				$post_id = $existing->ID;
			} else {
				continue;
			}
		} else {
			$report['counts']['created']++;
			if ($dry_run) {
				$report['pages'][] = array(
					'slug'   => $slug,
					'action' => 'create',
					'id'     => 0,
					'status' => $init_status,
					'title'  => $title,
				);
				continue;
			}

			// WordPress can automatically append new top-level pages to existing menus.
			$hide_from_menus = !empty($page_spec['is_viewer']) && remove_action('transition_post_status', '_wp_auto_add_pages_to_menu', 10);
			try {
				$post_id = wp_insert_post(array(
					'post_type'    => 'page',
					'post_name'    => $slug,
					'post_title'   => $title,
					'post_status'  => $init_status,
					'post_content' => wp_slash($html_body),
					'meta_input'   => $record_marker,
				), true);
			} finally {
				if ($hide_from_menus) {
					add_action('transition_post_status', '_wp_auto_add_pages_to_menu', 10, 3);
				}
			}

			if (is_wp_error($post_id)) {
				return $post_id;
			}

			$record_created($post_id);
			$report['pages'][] = array(
				'slug'   => $slug,
				'action' => 'created',
				'id'     => (int) $post_id,
				'status' => $init_status,
				'title'  => $title,
			);
		}

		if ($has_el) {
			$el_json = wp_json_encode($el_nodes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			update_post_meta($post_id, '_wp_page_template', 'templates/elementor-full-width.php');
			update_post_meta($post_id, '_elementor_edit_mode', 'builder');
			update_post_meta($post_id, '_elementor_template_type', 'wp-page');
			update_post_meta($post_id, '_elementor_version', '3.25.0');
			update_post_meta($post_id, '_elementor_data', wp_slash($el_json));
		}

		if (!empty($page_spec['is_guide'])) {
			update_post_meta($post_id, '_medexos_seo_guide', '1');
		}

		update_post_meta($post_id, '_medexos_release_slug', $slug);
		update_post_meta($post_id, '_medexos_release_version', $release_ver);

		// Rank Math metadata: preserve administrator overrides unless explicitly overwritten.
		if (!empty($page_spec['rank_math']) && is_array($page_spec['rank_math']) && function_exists('medexos_core_save_rank_math_meta')) {
			$rm = $page_spec['rank_math'];
			medexos_core_save_rank_math_meta(
				$post_id,
				array(
					(string) ($rm['title'] ?? ''),
					(string) ($rm['description'] ?? ''),
					(string) ($rm['focus_keyword'] ?? ''),
				),
				$overwrite_rankmath
			);
		}
	}

	// 2. Sync 9 Reusable Blocks (elementor_library) in place by slug (zero duplicates)
	if ($update_blocks && !empty($manifest['reusable_blocks']) && is_array($manifest['reusable_blocks'])) {
		foreach ($manifest['reusable_blocks'] as $block) {
			$slug     = sanitize_title((string) ($block['slug'] ?? ''));
			$title    = (string) ($block['title'] ?? '');
			$existing = medexos_updater_find_by_slug($slug, 'elementor_library');
			$el_nodes = medexos_updater_resolve_elementor_refs($block['elementor_data'] ?? array());
			$el_json  = wp_json_encode($el_nodes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

			$retry = $retry_post($existing);
			if ($existing && !$replace_existing && !$retry) {
				$report['counts']['skipped']++;
				$report['blocks'][] = array('slug' => $slug, 'action' => 'preserve_existing', 'id' => $existing->ID);
				continue;
			}

			if ($existing) {
				$report['counts']['updated']++;
				$report['blocks'][] = array('slug' => $slug, 'action' => 'update_in_place', 'id' => $existing->ID);
				if (!$dry_run) {
					$capture_backup($existing);
					update_post_meta($existing->ID, '_elementor_edit_mode', 'builder');
					update_post_meta($existing->ID, '_elementor_template_type', 'section');
					update_post_meta($existing->ID, '_elementor_version', '3.25.0');
					update_post_meta($existing->ID, '_elementor_data', wp_slash($el_json));
				}
			} else {
				$report['counts']['created']++;
				if ($dry_run) {
					$report['blocks'][] = array('slug' => $slug, 'action' => 'create', 'id' => 0);
					continue;
				}
				$bid = wp_insert_post(array(
					'post_type'   => 'elementor_library',
					'post_name'   => $slug,
					'post_title'  => $title,
					'post_status' => 'publish',
					'meta_input'  => $record_marker,
				), true);
				if (is_wp_error($bid)) {
					return $bid;
				}
				if ($bid) {
					$record_created($bid);
					update_post_meta($bid, '_elementor_edit_mode', 'builder');
					update_post_meta($bid, '_elementor_template_type', 'section');
					update_post_meta($bid, '_elementor_version', '3.25.0');
					update_post_meta($bid, '_elementor_data', wp_slash($el_json));
					if (taxonomy_exists('elementor_library_type')) {
						wp_set_object_terms($bid, 'section', 'elementor_library_type');
					}
					$report['blocks'][] = array('slug' => $slug, 'action' => 'created', 'id' => (int) $bid);
				}
			}
		}
	}

	// 3. Sync 2 Shared Layouts (medexos_layout) in place by slug (zero duplicates)
	if ($update_layouts && !empty($manifest['shared_layouts']) && is_array($manifest['shared_layouts']) && post_type_exists('medexos_layout')) {
		foreach ($manifest['shared_layouts'] as $layout) {
			$slug     = sanitize_title((string) ($layout['slug'] ?? ''));
			$title    = (string) ($layout['title'] ?? '');
			$existing = medexos_updater_find_by_slug($slug, 'medexos_layout');
			$el_nodes = medexos_updater_resolve_elementor_refs($layout['elementor_data'] ?? array());
			$el_json  = wp_json_encode($el_nodes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

			$retry = $retry_post($existing);
			if ($existing && !$replace_existing && !$retry) {
				$report['counts']['skipped']++;
				$report['layouts'][] = array('slug' => $slug, 'action' => 'preserve_existing', 'id' => $existing->ID);
				continue;
			}

			if ($existing) {
				$report['counts']['updated']++;
				$report['layouts'][] = array('slug' => $slug, 'action' => 'update_in_place', 'id' => $existing->ID);
				if (!$dry_run) {
					$capture_backup($existing);
					update_post_meta($existing->ID, '_elementor_edit_mode', 'builder');
					update_post_meta($existing->ID, '_elementor_template_type', 'section');
					update_post_meta($existing->ID, '_elementor_version', '3.25.0');
					update_post_meta($existing->ID, '_elementor_data', wp_slash($el_json));
				}
			} else {
				$report['counts']['created']++;
				if ($dry_run) {
					$report['layouts'][] = array('slug' => $slug, 'action' => 'create', 'id' => 0);
					continue;
				}
				$lid = wp_insert_post(array(
					'post_type'   => 'medexos_layout',
					'post_name'   => $slug,
					'post_title'  => $title,
					'post_status' => 'publish',
					'meta_input'  => $record_marker,
				), true);
				if (is_wp_error($lid)) {
					return $lid;
				}
				if ($lid) {
					$record_created($lid);
					update_post_meta($lid, '_elementor_edit_mode', 'builder');
					update_post_meta($lid, '_elementor_template_type', 'section');
					update_post_meta($lid, '_elementor_version', '3.25.0');
					update_post_meta($lid, '_elementor_data', wp_slash($el_json));
					update_post_meta($lid, '_medexos_layout_region', sanitize_key($layout['region'] ?? ''));
					$report['layouts'][] = array('slug' => $slug, 'action' => 'created', 'id' => (int) $lid);
				}
			}
		}
	}

	if (!$dry_run && !$demo) {
		if (did_action('elementor/loaded') && class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->files_manager)) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	return $report;
}

/**
 * Restores the most recent pre-update backup snapshot (rollback).
 *
 * @return int|WP_Error Count of restored posts.
 */
function medexos_updater_rollback($backup_key = MEDEXOS_BACKUP_OPTION_KEY) {
	$snapshot = get_option($backup_key, null);
	if (!is_array($snapshot) || (empty($snapshot['posts']) && empty($snapshot['created']))) {
		return new WP_Error('medexos_no_backup', __('No pre-update backup snapshot is stored on this site.', 'medexos'));
	}

	$restored = 0;
	foreach (($snapshot['posts'] ?? array()) as $pid => $entry) {
		$post = get_post((int) $pid);
		if (!$post) {
			continue;
		}
		wp_update_post(array(
			'ID'           => (int) $pid,
			'post_content' => wp_slash((string) ($entry['post_content'] ?? '')),
			'post_status'  => (string) ($entry['post_status'] ?? $post->post_status),
		));

		foreach (array(
			'_wp_page_template',
			'_elementor_edit_mode',
			'_elementor_template_type',
			'_elementor_version',
			'_medexos_seo_guide',
			'_medexos_release_slug',
			'_medexos_release_version',
			'rank_math_title',
			'rank_math_description',
			'rank_math_focus_keyword',
		) as $meta_key) {
			if (isset($entry[$meta_key]) && $entry[$meta_key] !== '') {
				update_post_meta((int) $pid, $meta_key, $entry[$meta_key]);
			} else {
				delete_post_meta((int) $pid, $meta_key);
			}
		}

		if (isset($entry['_elementor_data']) && $entry['_elementor_data'] !== '') {
			update_post_meta((int) $pid, '_elementor_data', wp_slash((string) $entry['_elementor_data']));
		} else {
			delete_post_meta((int) $pid, '_elementor_data');
		}

		$restored++;
	}

	foreach (array_reverse($snapshot['created'] ?? array()) as $created_id) {
		if (get_post_status($created_id) && get_post_status($created_id) !== 'trash' && wp_trash_post($created_id)) {
			$restored++;
		}
	}

	if (did_action('elementor/loaded') && class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->files_manager)) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	return $restored;
}

/**
 * Registers Tools -> Medexos Release Updater in wp-admin.
 */
add_action('admin_menu', function () {
	add_management_page(
		__('Medexos Release Updater', 'medexos'),
		__('Medexos Release Updater', 'medexos'),
		'manage_options',
		'medexos-release-updater',
		'medexos_updater_render_admin_page'
	);
});

/**
 * Renders the Existing-Site Updater admin interface.
 */
function medexos_updater_render_admin_page() {
	if (!current_user_can('manage_options')) {
		wp_die(esc_html__('Permission denied.', 'medexos'));
	}

	$report   = null;
	$notice   = '';
	$err_msg  = '';
	$snapshot = get_option(MEDEXOS_BACKUP_OPTION_KEY, null);

	if (isset($_POST['medexos_updater_dry_run'])) {
		check_admin_referer('medexos_release_updater_action');
		$res = medexos_updater_run(array(
			'dry_run'             => true,
			'overwrite_rankmath'  => !empty($_POST['overwrite_rankmath']),
			'replace_existing'   => !empty($_POST['replace_existing']),
			'publish_legal_pages' => !empty($_POST['publish_legal_pages']),
		));
		if (is_wp_error($res)) {
			$err_msg = $res->get_error_message();
		} else {
			$report = $res;
		}
	} elseif (isset($_POST['medexos_updater_apply'])) {
		check_admin_referer('medexos_release_updater_action');
		$res = medexos_updater_run(array(
			'dry_run'             => false,
			'overwrite_rankmath'  => !empty($_POST['overwrite_rankmath']),
			'replace_existing'   => !empty($_POST['replace_existing']),
			'publish_legal_pages' => !empty($_POST['publish_legal_pages']),
		));
		if (is_wp_error($res)) {
			$err_msg = $res->get_error_message();
		} else {
			$report   = $res;
			$snapshot = get_option(MEDEXOS_BACKUP_OPTION_KEY, null);
			$notice   = sprintf(
				__('Release update applied safely: %d updated in place, %d created, 0 duplicates. Saved Theme Options and existing page IDs/URLs were preserved.', 'medexos'),
				$res['counts']['updated'],
				$res['counts']['created']
			);
		}
	} elseif (isset($_POST['medexos_updater_rollback'])) {
		check_admin_referer('medexos_release_rollback_action');
		$res = medexos_updater_rollback();
		if (is_wp_error($res)) {
			$err_msg = $res->get_error_message();
		} else {
			$notice = sprintf(__('Rollback complete: %d posts restored to their pre-update snapshot.', 'medexos'), $res);
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Medexos Existing-Site Release Updater', 'medexos'); ?></h1>
		<p><?php esc_html_e('Updates existing Medexos sites cleanly in place by matching all 22 pages, 9 Reusable Blocks, and 3 Shared Layouts by slug. Preserves page IDs, URLs, publication statuses, saved Theme Options, and Rank Math overrides. Safe to run multiple times with zero duplicates.', 'medexos'); ?></p>

		<?php if ($notice !== '') : ?>
			<div class="notice notice-success"><p><?php echo esc_html($notice); ?></p></div>
		<?php endif; ?>
		<?php if ($err_msg !== '') : ?>
			<div class="notice notice-error"><p><?php echo esc_html($err_msg); ?></p></div>
		<?php endif; ?>

		<form method="post" style="margin:20px 0;background:#fff;border:1px solid #dcdcde;padding:20px;max-width:860px;">
			<?php wp_nonce_field('medexos_release_updater_action'); ?>
			<p>
				<label>
					<input type="checkbox" name="publish_legal_pages" value="1">
					<?php esc_html_e('Publish Legal Notice, Privacy Policy, and Terms and Conditions on staging if currently Draft (all other existing page statuses remain preserved)', 'medexos'); ?>
				</label>
			</p>
			<p>
				<label>
					<input type="checkbox" name="overwrite_rankmath" value="1">
					<?php esc_html_e('Overwrite existing Rank Math SEO titles, descriptions, and focus keywords (unchecked by default to preserve administrator edits)', 'medexos'); ?>
				</label>
			</p>
			<p>
				<label>
					<input type="checkbox" name="replace_existing" value="1" <?php checked(!empty($_POST['replace_existing'])); ?>>
					<?php esc_html_e('Replace the content and Elementor layouts of matched pages, blocks, and shared layouts with this release. Leave unchecked to preserve existing edits.', 'medexos'); ?>
				</label>
			</p>
			<p>
				<button type="submit" name="medexos_updater_dry_run" value="1" class="button button-secondary">
					<?php esc_html_e('1. Preview Changes (Dry Run)', 'medexos'); ?>
				</button>
				<button type="submit" name="medexos_updater_apply" value="1" class="button button-primary">
					<?php esc_html_e('2. Apply In-Place Update Now', 'medexos'); ?>
				</button>
			</p>
		</form>

		<?php if (is_array($snapshot) && (!empty($snapshot['posts']) || !empty($snapshot['created']))) : ?>
			<form method="post" style="margin:20px 0;background:#fff8e5;border:1px solid #dba617;padding:16px 20px;max-width:860px;">
				<?php wp_nonce_field('medexos_release_rollback_action'); ?>
				<p>
					<strong><?php esc_html_e('Pre-Update Backup Snapshot Ready:', 'medexos'); ?></strong>
					<?php echo esc_html(sprintf(__('%d updated posts backed up on %s (UTC).', 'medexos'), count($snapshot['posts'] ?? array()), $snapshot['created_at'] ?? '')); ?>
				</p>
				<p>
					<button type="submit" name="medexos_updater_rollback" value="1" class="button">
						<?php esc_html_e('Restore Pre-Update Snapshot (Rollback)', 'medexos'); ?>
					</button>
				</p>
			</form>
		<?php endif; ?>

		<?php if (is_array($report)) : ?>
			<h2><?php echo $report['dry_run'] ? esc_html__('Dry-Run Preview Plan', 'medexos') : esc_html__('Applied Release Report', 'medexos'); ?></h2>
			<p>
				<?php
				echo esc_html(sprintf(
					__('Updated in place: %d | Created: %d | Reusable Blocks: %d | Shared Layouts: %d', 'medexos'),
					$report['counts']['updated'],
					$report['counts']['created'],
					count($report['blocks']),
					count($report['layouts'])
				));
				?>
			</p>
			<table class="widefat striped" style="max-width:960px;">
				<thead>
					<tr>
						<th><?php esc_html_e('Slug', 'medexos'); ?></th>
						<th><?php esc_html_e('Action', 'medexos'); ?></th>
						<th><?php esc_html_e('Post ID', 'medexos'); ?></th>
						<th><?php esc_html_e('Status Preserved', 'medexos'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($report['pages'] as $row) : ?>
						<tr>
							<td><code>/<?php echo esc_html($row['slug']); ?>/</code></td>
							<td><?php echo esc_html($row['action']); ?></td>
							<td><?php echo esc_html((string) $row['id']); ?></td>
							<td><?php echo esc_html($row['status']); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Optional WP-CLI command (`wp medexos update-site`) for automated staging runs.
 */
if (defined('WP_CLI') && WP_CLI) {
	WP_CLI::add_command('medexos update-site', function ($args, $assoc_args) {
		if (!empty($assoc_args['rollback'])) {
			$res = medexos_updater_rollback();
			if (is_wp_error($res)) {
				WP_CLI::error($res->get_error_message());
			}
			WP_CLI::success(sprintf('Rollback restored %d posts.', $res));
			return;
		}

		$dry_run       = !empty($assoc_args['dry-run']);
		$overwrite     = !empty($assoc_args['overwrite-rankmath']);
		$publish_legal = !empty($assoc_args['publish-legal']);
		$res           = medexos_updater_run(array(
			'dry_run'             => $dry_run,
			'overwrite_rankmath'  => $overwrite,
			'replace_existing'   => !empty($assoc_args['replace-existing']),
			'publish_legal_pages' => $publish_legal,
		));

		if (is_wp_error($res)) {
			WP_CLI::error($res->get_error_message());
		}

		WP_CLI::success(sprintf(
			'%s complete: %d updated in place, %d created, %d blocks synced, %d shared layouts synced.',
			$dry_run ? 'Dry-run' : 'Update',
			$res['counts']['updated'],
			$res['counts']['created'],
			count($res['blocks']),
			count($res['layouts'])
		));
	});
}
