<?php
/**
 * Custom Elementor Free Widget: Medexos Footer
 * Inherits global Appearance -> Medexos Theme Options and active Footer Widget Areas.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Medexos_Widget_Footer extends Widget_Base {
	public function get_name() {
		return 'medexos-footer';
	}

	public function get_title() {
		return __('Medexos Footer', 'medexos');
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'footer', 'contact', 'legal', 'social');
	}

	protected function register_controls() {
		$this->start_controls_section('section_footer', array(
			'label' => __('Footer Configuration', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('use_widget_areas', array(
			'label'        => __('Use Populated Footer Widget Areas (Columns 1–4)', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'description'  => __('When enabled, populated Footer Columns 1–4 under Appearance -> Widgets render automatically and empty columns stay hidden.', 'medexos'),
		));

		$this->add_control('columns', array(
			'label'   => __('Default Columns Count', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => '4',
			'options' => array(
				'2' => __('2 Columns', 'medexos'),
				'3' => __('3 Columns', 'medexos'),
				'4' => __('4 Columns', 'medexos'),
			),
		));

		$this->add_control('show_contact', array(
			'label'        => __('Show Verified Contact Details', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('company_summary', array(
			'label'       => __('Company Summary Override (Optional)', 'medexos'),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 2,
			'placeholder' => __('Leave blank to inherit Theme Options summary', 'medexos'),
		));

		$this->add_control('copyright', array(
			'label'       => __('Copyright Override (Optional)', 'medexos'),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => __('Leave blank to inherit Theme Options copyright', 'medexos'),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Footer Styling', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('footer_bg', array(
			'label'     => __('Footer Background', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .footer' => 'background-color: {{VALUE}};',
			),
		));

		$this->add_responsive_control('column_gap', array(
			'label' => __('Column spacing', 'medexos'),
			'type' => Controls_Manager::SLIDER,
			'size_units' => array('px'),
			'selectors' => array('{{WRAPPER}} .footer-inner' => 'gap: {{SIZE}}{{UNIT}};'),
		));
		$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), array(
			'name' => 'links_typography',
			'selector' => '{{WRAPPER}} .footer-links a',
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if (!function_exists('medexos_render_footer_component')) {
			return;
		}

		echo medexos_render_footer_component(array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'use_widget_areas' => ($s['use_widget_areas'] ?? 'yes') === 'yes',
			'columns'          => absint($s['columns'] ?? 4),
			'show_contact'     => ($s['show_contact'] ?? 'yes') === 'yes',
			'company_summary'  => (string) ($s['company_summary'] ?? ''),
			'copyright'        => (string) ($s['copyright'] ?? ''),
		));
	}
}
