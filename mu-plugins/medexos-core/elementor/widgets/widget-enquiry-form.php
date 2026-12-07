<?php
if (!defined('ABSPATH')) {
	exit;
}

class Medexos_Widget_Enquiry_Form extends \Elementor\Widget_Base {
	public function get_name() {
		return 'medexos-enquiry-form';
	}

	public function get_title() {
		return __('Medexos Enquiry & Quotation Form', 'medexos');
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array('medexos');
	}

	protected function register_controls() {
		$this->start_controls_section('form_content', array('label' => __('Enquiry form', 'medexos')));
		$this->add_control('submit_label', array(
			'label' => __('Submit button', 'medexos'),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __('Send Enquiry', 'medexos'),
		));
		$this->add_control('message_label', array(
			'label' => __('Requirements field', 'medexos'),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __('Catalogue References, Quantities & Requirements *', 'medexos'),
		));
		$this->add_control('message_placeholder', array(
			'label' => __('Requirements hint', 'medexos'),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __('Share item codes, quantities, target destination, or documentation needed...', 'medexos'),
		));
		$this->end_controls_section();

		$this->start_controls_section('form_style', array('label' => __('Form style', 'medexos'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control('button_color', array(
			'label' => __('Button background', 'medexos'),
			'type' => \Elementor\Controls_Manager::COLOR,
			'selectors' => array('{{WRAPPER}} button[type="submit"]' => 'background-color: {{VALUE}};'),
		));
		$this->end_controls_section();
	}

	protected function render() {
		echo medexos_core_render_contact_form_shortcode($this->get_settings_for_display()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
