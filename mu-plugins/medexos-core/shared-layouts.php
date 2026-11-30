<?php
/**
 * Medexos Surgical Core — Shared Layouts CPT (medexos_layout)
 *
 * Explicitly separates:
 * - Shared Layouts (medexos_layout): Single-source Header & Footer layouts assigned in
 *   Appearance -> Medexos Theme Options -> Header & Footer Layouts. Edits propagate globally.
 * - Reusable Blocks (elementor_library): Ready-to-insert section templates inserted as
 *   independent editable copies on any page.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

add_action('init', function () {
	register_post_type('medexos_layout', array(
		'labels'              => array(
			'name'               => __('Medexos Shared Layouts', 'medexos'),
			'singular_name'      => __('Shared Layout', 'medexos'),
			'add_new_item'       => __('Add New Shared Layout', 'medexos'),
			'edit_item'          => __('Edit Shared Layout', 'medexos'),
			'new_item'           => __('New Shared Layout', 'medexos'),
			'view_item'          => __('View Shared Layout', 'medexos'),
			'search_items'       => __('Search Shared Layouts', 'medexos'),
			'not_found'          => __('No shared layouts found.', 'medexos'),
			'menu_name'          => __('Medexos Layouts', 'medexos'),
		),
		'public'              => false,
		'publicly_queryable'  => is_user_logged_in(),
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_admin_bar'   => false,
		'menu_position'       => 61,
		'menu_icon'           => 'dashicons-layout',
		'supports'            => array('title', 'editor', 'elementor', 'revisions'),
		'capability_type'     => 'page',
		'map_meta_cap'        => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'exclude_from_search' => true,
		'show_in_rest'        => true,
	));
});

/**
 * Enable Elementor editor support on medexos_layout automatically when Elementor is active.
 */
add_action('elementor/init', function () {
	$cpt_support = get_option('elementor_cpt_support', array('page', 'post'));
	if (!is_array($cpt_support)) {
		$cpt_support = array('page', 'post');
	}
	if (!in_array('medexos_layout', $cpt_support, true)) {
		$cpt_support[] = 'medexos_layout';
		update_option('elementor_cpt_support', $cpt_support);
	}
});

/**
 * Displays a helpful distinction banner on the Medexos Shared Layouts list screen.
 */
add_action('admin_notices', function () {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'medexos_layout') {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>' . esc_html__('Shared Layouts vs. Reusable Blocks:', 'medexos') . '</strong> ';
	echo esc_html__('Edits to a Shared Layout apply everywhere it is assigned under Appearance -> Medexos Theme Options -> Header & Footer Layouts. Reusable Blocks under Templates -> Saved Templates are inserted into pages as independent editable copies.', 'medexos');
	echo '</p></div>';
});
