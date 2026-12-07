<?php
/**
 * Custom Elementor Free Widget: Medexos Header
 * Inherits global Appearance -> Medexos Theme Options with optional layout overrides.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Medexos_Widget_Header extends Widget_Base {
	public function get_name() {
		return 'medexos-header';
	}

	public function get_title() {
		return __('Medexos Header', 'medexos');
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'header', 'navigation', 'whatsapp', 'catalogues');
	}

	protected function register_controls() {
		$menus        = wp_get_nav_menus();
		$menu_options = array('' => __('Use Theme Primary Menu / Default', 'medexos'));
		foreach ($menus as $menu) {
			$menu_options[$menu->slug] = $menu->name;
		}

		$this->start_controls_section('section_header', array(
			'label' => __('Header Configuration', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('menu_slug', array(
			'label'   => __('Navigation Menu', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => '',
			'options' => $menu_options,
		));

		$this->add_control('show_top_bar', array(
			'label'        => __('Show Top Utility Bar', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_social_icons', array(
			'label'        => __('Show Verified Social Icons (Instagram & LinkedIn)', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_catalogue_btn', array(
			'label'        => __('Show Catalogue Downloads Button', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_whatsapp_btn', array(
			'label'        => __('Show WhatsApp Enquiry Button', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('sticky_header', array(
			'label'        => __('Sticky Header Behavior', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Header Styling', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('top_bar_bg', array(
			'label'     => __('Top Bar Background', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .top-bar' => 'background-color: {{VALUE}};',
			),
		));

		$this->add_control('header_bg', array(
			'label'     => __('Main Header Bar Background', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .header' => 'background-color: {{VALUE}};',
			),
		));

		$this->add_responsive_control('logo_width', array(
			'label' => __('Logo width', 'medexos'),
			'type' => Controls_Manager::SLIDER,
			'size_units' => array('px'),
			'selectors' => array('{{WRAPPER}} .brand' => 'width: {{SIZE}}{{UNIT}};'),
		));
		$this->add_responsive_control('bar_padding', array(
			'label' => __('Main bar padding', 'medexos'),
			'type' => Controls_Manager::DIMENSIONS,
			'selectors' => array('{{WRAPPER}} .header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'),
		));
		$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), array(
			'name' => 'menu_typography',
			'selector' => '{{WRAPPER}} .mx-primary-nav a',
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if (!function_exists('medexos_render_header_component')) {
			return;
		}

		echo medexos_render_header_component(array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'menu_slug'          => (string) ($s['menu_slug'] ?? ''),
			'show_top_bar'       => ($s['show_top_bar'] ?? 'yes') === 'yes',
			'show_social_icons'  => ($s['show_social_icons'] ?? 'yes') === 'yes',
			'show_catalogue_btn' => ($s['show_catalogue_btn'] ?? 'yes') === 'yes',
			'show_whatsapp_btn'  => ($s['show_whatsapp_btn'] ?? 'yes') === 'yes',
			'sticky_header'      => ($s['sticky_header'] ?? 'yes') === 'yes',
			'nav_id'             => 'mx-nav-' . $this->get_id(),
		));
	}
}
