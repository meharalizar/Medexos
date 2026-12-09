<?php
/**
 * Medexos Surgical Core — Rank Math Free Integration, Automatic Schema Enrichment
 * (Zero Duplicate Schema), and Supporting Informational Buying Guides.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Enqueue guide & procurement infographic styling on supporting guides and catalogue pages.
 */
add_action('wp_enqueue_scripts', function () {
	if (!is_singular('page')) {
		return;
	}

	$post_id    = get_queried_object_id();
	$slug       = get_post_field('post_name', $post_id);
	$catalogues = medexos_catalogues();
	$is_guide   = get_post_meta($post_id, '_medexos_seo_guide', true) === '1' || strpos((string) $slug, '-guide') !== false;

	if ($is_guide || isset($catalogues[$slug])) {
		wp_enqueue_style(
			'medexos-guide-infographics',
			medexos_asset_url('guides.css'),
			array(),
			MEDEXOS_MU_CORE_VERSION
		);
	}
});

/**
 * Applies Rank Math titles, descriptions, and primary focus keywords to all mapped
 * Medexos site pages, seven commercial catalogue pages, and four supporting buying guides.
 *
 * @param bool $overwrite Whether to overwrite existing Rank Math post meta.
 * @return array<int, string>
 */
function medexos_core_apply_rank_math_metadata($overwrite = false) {
	$data     = medexos_core_seo_registry();
	$messages = array();
	$home_id  = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;

	foreach ($data['pages'] as $slug => $meta) {
		$page = $slug === 'home'
			? ($home_id ? get_post($home_id) : null)
			: get_page_by_path($slug, OBJECT, 'page');

		if (!$page || in_array($page->post_status, array('trash', 'auto-draft'), true)) {
			$messages[] = sprintf('Skipped %s: create the page (or assign static homepage) and run sync again.', $slug);
			continue;
		}

		$updated    = medexos_core_save_rank_math_meta($page->ID, $meta, $overwrite);
		$messages[] = sprintf('%s (ID %d): %d Rank Math fields updated.', $slug, $page->ID, $updated);
	}

	foreach ($data['guides'] as $slug => $guide) {
		$page = get_page_by_path($slug, OBJECT, 'page');
		if ($page) {
			$id = $page->ID;
		} else {
			$id = wp_insert_post(array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_name'    => $slug,
				'post_title'   => $guide[0],
				'post_content' => medexos_core_build_guide_html($guide),
				'meta_input'   => array('_medexos_seo_guide' => '1'),
			), true);

			if (is_wp_error($id) || !$id) {
				$messages[] = sprintf('Could not create supporting guide %s.', $slug);
				continue;
			}
		}

		$updated    = medexos_core_save_rank_math_meta($id, array($guide[0], $guide[1], $guide[2]), $overwrite);
		$messages[] = sprintf('Guide %s (ID %d): available in Pages, %d Rank Math fields updated.', $slug, $id, $updated);
	}

	return $messages;
}

/**
 * Saves Rank Math title, description, and focus keyword meta fields.
 *
 * @param int                $post_id   WordPress post ID.
 * @param array<int, string> $values    [title, description, focus_keyword].
 * @param bool               $overwrite Whether to overwrite non-empty values.
 * @return int Count of updated fields.
 */
function medexos_core_save_rank_math_meta($post_id, $values, $overwrite = false) {
	$keys  = array('rank_math_title', 'rank_math_description', 'rank_math_focus_keyword');
	$count = 0;

	foreach ($keys as $index => $key) {
		$existing = (string) get_post_meta($post_id, $key, true);
		if ($overwrite || $existing === '') {
			if (update_post_meta($post_id, $key, $values[$index])) {
				$count++;
			}
		}
	}

	return $count;
}

/**
 * Builds clean semantic HTML for a supporting buying guide.
 *
 * @param array<int, mixed> $guide Guide definition array.
 * @return string
 */
function medexos_core_build_guide_html($guide) {
	$html  = '<p>' . esc_html($guide[3]) . '</p>';
	$html .= '<figure class="medexos-seo-flow"><figcaption>' . esc_html__('At a glance', 'medexos') . '</figcaption><ol>';
	foreach ($guide[4] as $step) {
		$html .= '<li>' . esc_html($step) . '</li>';
	}
	$html .= '</ol></figure>';

	foreach ($guide[5] as $heading => $paragraph) {
		$html .= '<h2>' . esc_html($heading) . '</h2><p>' . esc_html($paragraph) . '</p>';
	}

	$html .= '<h2>' . esc_html__('Related Medexos pages', 'medexos') . '</h2><ul>';
	foreach ($guide[6] as $slug => $label) {
		$html .= '<li><a href="' . esc_url(home_url('/' . $slug . '/')) . '">' . esc_html($label) . '</a></li>';
	}

	return $html . '</ul>';
}

/**
 * Enriches Rank Math Free's native JSON-LD graph without outputting duplicate schema.
 * Strictly factual: no fabricated ratings, prices/offers, or unsupported certifications.
 */
add_filter('rank_math/json_ld', function ($data, $jsonld) {
	if (!is_array($data)) {
		return $data;
	}

	$profile    = medexos_core_business_profile();
	$catalogues = medexos_catalogues();
	$site_url   = trailingslashit($profile['url']);
	$org_id     = $site_url . '#organization';

	// 1. Enrich Organization node (or add if Rank Math omitted it).
	$org_key = null;
	foreach ($data as $key => $node) {
		if (!is_array($node) || empty($node['@type'])) {
			continue;
		}
		$types = (array) $node['@type'];
		if (in_array('Organization', $types, true) || in_array('MedicalBusiness', $types, true)) {
			$org_key = $key;
			break;
		}
	}

	$org_node = $org_key !== null ? $data[$org_key] : array(
		'@type' => 'Organization',
		'@id'   => $org_id,
	);

	$org_node['name']         = $profile['name'];
	$org_node['url']          = $site_url;
	$org_node['email']        = $profile['email'];
	$org_node['telephone']    = $profile['phone_e164'];
	$org_node['sameAs']       = array_values($profile['social']);
	$org_node['address']      = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => $profile['address_line'],
		'addressLocality' => $profile['city'],
		'postalCode'      => $profile['postal_code'],
		'addressCountry'  => $profile['country_code'],
	);
	$org_node['contactPoint'] = array(
		array(
			'@type'       => 'ContactPoint',
			'contactType' => 'sales',
			'telephone'   => $profile['phone_e164'],
			'email'       => $profile['email'],
		),
	);

	if (empty($org_node['logo'])) {
		if (function_exists('medexos_get_logo_urls')) {
			$logos    = medexos_get_logo_urls();
			$logo_url = (string) ($logos['desktop'] ?? '');
		} else {
			$logo_url = get_template_directory_uri() . '/assets/logo.png';
		}
		if ($logo_url !== '' && strpos($logo_url, 'http') !== 0) {
			$logo_url = home_url($logo_url);
		}
		$org_node['logo'] = $logo_url;
	}

	$data[$org_key !== null ? $org_key : 'Organization'] = $org_node;

	if (!is_singular('page')) {
		return $data;
	}

	$slug = (string) get_post_field('post_name', get_queried_object_id());

	// 2. ContactPage schema on /contact/.
	if ($slug === 'contact' && isset($data['WebPage']) && is_array($data['WebPage'])) {
		$data['WebPage']['@type'] = 'ContactPage';
	}

	// 3. CollectionPage + ItemList schema on /portfolio/ catalogue hub.
	if ($slug === 'portfolio') {
		if (isset($data['WebPage']) && is_array($data['WebPage'])) {
			$data['WebPage']['@type'] = 'CollectionPage';
		}

		$list_items = array();
		$position   = 1;
		foreach ($catalogues as $cat_slug => $item) {
			$list_items[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => $item['title'],
				'url'      => home_url('/' . $cat_slug . '/'),
			);
		}

		$data['MedexosCatalogueCollection'] = array(
			'@type'           => 'ItemList',
			'name'            => 'Medexos Surgical Instrument Catalogues',
			'numberOfItems'   => count($list_items),
			'itemListElement' => $list_items,
		);
	}

	// 4. Individual Commercial Catalogue Page schema (no fabricated offers or ratings).
	if (isset($catalogues[$slug])) {
		$item = $catalogues[$slug];
		if (isset($data['WebPage']) && is_array($data['WebPage'])) {
			$data['WebPage']['@type'] = 'ItemPage';
		}

		$data['MedexosCatalogueDocument'] = array(
			'@type'          => 'DigitalDocument',
			'name'           => $item['title'] . ' Catalogue',
			'description'    => $item['description'],
			'encodingFormat' => 'application/pdf',
			'url'            => get_permalink(),
			'publisher'      => array('@id' => $org_id),
		);
	}

	return $data;
}, 99, 2);
