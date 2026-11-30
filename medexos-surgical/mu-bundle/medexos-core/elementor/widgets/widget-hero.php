<?php
/**
 * Custom Elementor Free Widget: Medexos Hero
 * Uses global Theme Options hero image & desktop/mobile focal defaults with optional page-level overrides.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class Medexos_Widget_Hero extends Widget_Base {
	public function get_name() {
		return 'medexos-hero';
	}

	public function get_title() {
		return __('Medexos Hero', 'medexos');
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'hero', 'banner', 'surgical', 'homepage');
	}

	protected function register_controls() {
		// Content Section
		$this->start_controls_section('section_content', array(
			'label' => __('Hero Copy & Actions', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('kicker', array(
			'label'   => __('Eyebrow / Kicker', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Your partner for surgical instruments and manufacturing enquiries.', 'medexos'),
		));

		$this->add_control('headline_primary', array(
			'label'   => __('Primary Headline', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => 'MEDEXOS.',
		));

		$this->add_control('headline_secondary', array(
			'label'   => __('Secondary Headline', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 2,
			'default' => "surgical\ninstruments.",
		));

		$this->add_control('lead_text', array(
			'label'   => __('Lead Paragraph', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => __('Explore seven dedicated surgical instrument and veterinary orthopedic catalogues, backed by responsive specification and wholesale B2B support from Sialkot.', 'medexos'),
		));

		$this->add_control('primary_btn_text', array(
			'label'   => __('Primary Button Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Who we are', 'medexos'),
		));

		$this->add_control('primary_btn_link', array(
			'label'   => __('Primary Button Link', 'medexos'),
			'type'    => Controls_Manager::URL,
			'default' => array('url' => '/who-we-are/'),
		));

		$this->add_control('secondary_btn_text', array(
			'label'   => __('Secondary Button Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Catalogue downloads', 'medexos'),
		));

		$this->add_control('secondary_btn_link', array(
			'label'   => __('Secondary Button Link', 'medexos'),
			'type'    => Controls_Manager::URL,
			'default' => array('url' => '/portfolio/'),
		));

		$this->end_controls_section();

		// Media Section (Global Default + Optional Page Override)
		$this->start_controls_section('section_media', array(
			'label' => __('Hero Media & Framing', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('use_global_hero', array(
			'label'        => __('Use Global Theme Options Hero Image', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => __('Global', 'medexos'),
			'label_off'    => __('Custom', 'medexos'),
			'return_value' => 'yes',
			'default'      => 'yes',
			'description'  => __('Inherits medexos-homepage-hero-clean.png or your selected Media Library image from Appearance -> Medexos Theme Options.', 'medexos'),
		));

		$this->add_control('custom_image', array(
			'label'     => __('Page-Level Override Image', 'medexos'),
			'type'      => Controls_Manager::MEDIA,
			'condition' => array('use_global_hero!' => 'yes'),
		));

		$this->add_control('custom_image_alt', array(
			'label'       => __('Override Alt Text', 'medexos'),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => __('Precision brushed stainless steel surgical instrument joint', 'medexos'),
			'condition'   => array('use_global_hero!' => 'yes'),
		));

		$this->add_control('focal_desktop_override', array(
			'label'   => __('Desktop Image Position', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'inherit',
			'options' => array(
				'inherit'       => __('Inherit Global Theme Option', 'medexos'),
				'56% center'    => __('Balanced Instrument Focus (56% center)', 'medexos'),
				'center center' => __('Center', 'medexos'),
				'left center'   => __('Left Technical Drawings', 'medexos'),
				'right center'  => __('Right Instrument Joint', 'medexos'),
				'center top'    => __('Top Center', 'medexos'),
			),
		));

		$this->add_control('focal_mobile_override', array(
			'label'   => __('Mobile Image Position', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'inherit',
			'options' => array(
				'inherit'       => __('Inherit Global Theme Option', 'medexos'),
				'center center' => __('Center (Recommended)', 'medexos'),
				'56% center'    => __('Balanced Instrument Focus (56% center)', 'medexos'),
				'center top'    => __('Top Center', 'medexos'),
			),
		));

		$this->end_controls_section();

		// Style & Responsive Section
		$this->start_controls_section('section_style', array(
			'label' => __('Style & Responsive Layout', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('headline_color', array(
			'label'     => __('Primary Headline Color', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .hero h1' => 'color: {{VALUE}};',
			),
		));

		$this->add_control('secondary_headline_color', array(
			'label'     => __('Secondary Headline Color', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .hero h1 span' => 'color: {{VALUE}};',
			),
		));

		$this->add_group_control(Group_Control_Typography::get_type(), array(
			'name'     => 'headline_typography',
			'selector' => '{{WRAPPER}} .hero h1',
		));

		$this->add_responsive_control('hero_min_height', array(
			'label'      => __('Minimum Panel Height', 'medexos'),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array('px'),
			'range'      => array(
				'px' => array('min' => 320, 'max' => 760),
			),
			'selectors'  => array(
				'{{WRAPPER}} .hero-copy, {{WRAPPER}} .hero-art' => 'min-height: {{SIZE}}{{UNIT}};',
			),
		));

		$this->add_responsive_control('copy_padding', array(
			'label'      => __('Copy Panel Padding', 'medexos'),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array('px', 'em'),
			'selectors'  => array(
				'{{WRAPPER}} .hero-copy' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$arrow = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';

		// Resolve image from Theme Options unless overridden at page level.
		$global_hero = function_exists('medexos_hero_image_data')
			? medexos_hero_image_data()
			: array(
				'url'           => get_template_directory_uri() . '/assets/medexos-homepage-hero-clean.png',
				'alt'           => 'Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings',
				'focal_desktop' => '56% center',
				'focal_mobile'  => 'center center',
			);

		$use_global = ($s['use_global_hero'] ?? 'yes') === 'yes';
		$img_url    = $global_hero['url'];
		$img_alt    = $global_hero['alt'];

		if (!$use_global && !empty($s['custom_image']['url'])) {
			$img_url = (string) $s['custom_image']['url'];
			if (!empty($s['custom_image_alt'])) {
				$img_alt = (string) $s['custom_image_alt'];
			}
		}

		$focal_desktop = (!empty($s['focal_desktop_override']) && $s['focal_desktop_override'] !== 'inherit')
			? (string) $s['focal_desktop_override']
			: $global_hero['focal_desktop'];
		$focal_mobile  = (!empty($s['focal_mobile_override']) && $s['focal_mobile_override'] !== 'inherit')
			? (string) $s['focal_mobile_override']
			: $global_hero['focal_mobile'];

		$primary_url   = !empty($s['primary_btn_link']['url']) ? (string) $s['primary_btn_link']['url'] : '/who-we-are/';
		$secondary_url = !empty($s['secondary_btn_link']['url']) ? (string) $s['secondary_btn_link']['url'] : '/portfolio/';

		$style_vars = sprintf(
			'--mx-hero-focal-desktop:%s;--mx-hero-focal-mobile:%s;',
			esc_attr($focal_desktop),
			esc_attr($focal_mobile)
		);
		?>
		<section class="hero mx-widget-hero" aria-label="<?php esc_attr_e('Introduction', 'medexos'); ?>" style="<?php echo esc_attr($style_vars); ?>">
			<div class="panel hero-copy">
				<?php if (!empty($s['kicker'])) : ?>
					<p class="hero-kicker"><?php echo esc_html($s['kicker']); ?></p>
				<?php endif; ?>
				<h1>
					<?php echo esc_html($s['headline_primary'] ?? 'MEDEXOS.'); ?>
					<?php if (!empty($s['headline_secondary'])) : ?>
						<span><?php echo nl2br(esc_html($s['headline_secondary'])); ?></span>
					<?php endif; ?>
				</h1>
				<?php if (!empty($s['lead_text'])) : ?>
					<p class="hero-lead"><?php echo esc_html($s['lead_text']); ?></p>
				<?php endif; ?>
				<div class="actions">
					<?php if (!empty($s['primary_btn_text'])) : ?>
						<a class="button" href="<?php echo esc_url($primary_url); ?>">
							<span><?php echo esc_html($s['primary_btn_text']); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
					<?php if (!empty($s['secondary_btn_text'])) : ?>
						<a class="button alt" href="<?php echo esc_url($secondary_url); ?>">
							<span><?php echo esc_html($s['secondary_btn_text']); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<div class="panel hero-art mx-hero-clean-media">
				<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" width="1672" height="941">
			</div>
		</section>
		<?php
	}
}
