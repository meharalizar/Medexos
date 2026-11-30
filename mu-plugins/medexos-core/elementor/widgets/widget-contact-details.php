<?php
/**
 * Custom Elementor Free Widget: Medexos Contact Details & Enquiry CTA
 *
 * Supports 6 modular layouts:
 * - cta_band: Home / subpage closing enquiry band
 * - contact_hero_card: DOPPKON-aligned white contact details card (with icons) beside a large facility image
 * - owner_intro: Matching portrait-and-introduction section (Muhammad Omer) with separate undistorted Medexos logo
 * - map_address: Visual placeholder map section beside verified Sialkot address card (no unverified directions link)
 * - channels: Direct contact channels grid
 * - contact_form: Full Contact & Quotation form + direct Medexos desk card
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Medexos_Widget_Contact_Details extends Widget_Base {
	public function get_name() {
		return 'medexos-contact-details';
	}

	public function get_title() {
		return __('Medexos Contact Details & CTA', 'medexos');
	}

	public function get_icon() {
		return 'eicon-mail';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'contact', 'owner', 'map', 'whatsapp', 'quote', 'enquiry', 'phone');
	}

	protected function register_controls() {
		$theme_assets = trailingslashit(get_template_directory_uri()) . 'assets/';

		$this->start_controls_section('section_content', array(
			'label' => __('Contact & Layout Settings', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('layout', array(
			'label'   => __('Display Layout', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'cta_band',
			'options' => array(
				'cta_band'          => __('Enquiry CTA Band (Home / Subpage Closing)', 'medexos'),
				'contact_hero_card' => __('Contact Card (Icons) + Large Facility Image', 'medexos'),
				'owner_intro'       => __('Owner Portrait & Introduction (Muhammad Omer + Logo)', 'medexos'),
				'map_address'       => __('Map Placeholder & Verified Address Section', 'medexos'),
				'channels'          => __('Direct Contact Channels Grid', 'medexos'),
				'contact_form'      => __('Full Contact & Quotation Form + Details', 'medexos'),
			),
		));

		$this->add_control('kicker', array(
			'label'   => __('Eyebrow / Kicker', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Feel free to send us a request', 'medexos'),
		));

		$this->add_control('heading', array(
			'label'   => __('Heading', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 2,
			'default' => "Have a question?\nWe're here to help.",
		));

		$this->add_control('intro', array(
			'label'   => __('Primary Description', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => __('Reach our team in Sialkot via WhatsApp, telephone, email, or our structured Contact & Quotation page.', 'medexos'),
		));

		$this->add_control('sub_heading', array(
			'label'     => __('Right Column Subheading', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __("Let's talk about your requirements.", 'medexos'),
			'condition' => array('layout' => 'cta_band'),
		));

		$this->add_control('sub_body', array(
			'label'     => __('Secondary Description', 'medexos'),
			'type'      => Controls_Manager::TEXTAREA,
			'rows'      => 3,
			'default'   => __('Our team assists with product specifications, approved catalogue PDF requests, and wholesale or distributor quotations.', 'medexos'),
			'condition' => array('layout' => array('cta_band', 'owner_intro')),
		));

		// Contact Hero Card controls
		$this->add_control('facility_image', array(
			'label'     => __('Facility Image (Conceptual Visual / Actual Photo)', 'medexos'),
			'type'      => Controls_Manager::MEDIA,
			'default'   => array('url' => $theme_assets . 'medexos-factory-concept.png'),
			'condition' => array('layout' => 'contact_hero_card'),
		));

		$this->add_control('facility_alt', array(
			'label'     => __('Facility Image Alt Text', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Conceptual architectural illustration of a modern medical instrument manufacturing facility (concept visual only)', 'medexos'),
			'condition' => array('layout' => 'contact_hero_card'),
		));

		$this->add_control('facility_caption', array(
			'label'     => __('Facility Image Caption', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Conceptual architectural visual for Medexos — not an actual photograph of the premises.', 'medexos'),
			'condition' => array('layout' => 'contact_hero_card'),
		));

		// Owner Portrait & Introduction controls
		$this->add_control('owner_portrait', array(
			'label'     => __('Owner Portrait Image (Muhammad Omer)', 'medexos'),
			'type'      => Controls_Manager::MEDIA,
			'default'   => array('url' => $theme_assets . 'muhammad-omer-portrait.png'),
			'condition' => array('layout' => 'owner_intro'),
		));

		$this->add_control('owner_portrait_alt', array(
			'label'     => __('Owner Portrait Alt Text', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Portrait of Muhammad Omer, Owner of Medexos Surgical Enterprises', 'medexos'),
			'condition' => array('layout' => 'owner_intro'),
		));

		$this->add_control('owner_portrait_caption', array(
			'label'     => __('Portrait Caption (Optional)', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => '',
			'condition' => array('layout' => 'owner_intro'),
		));

		$this->add_control('show_brand_logo', array(
			'label'        => __('Show Separate Authentic Medexos Logo', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'condition'    => array('layout' => 'owner_intro'),
		));

		$this->add_control('brand_logo', array(
			'label'       => __('Medexos Logo (Leave default to inherit Theme Options logo)', 'medexos'),
			'type'        => Controls_Manager::MEDIA,
			'default'     => array('url' => $theme_assets . 'logo.png'),
			'description' => __('Rendered at its natural aspect ratio as a separate editable element.', 'medexos'),
			'condition'   => array('layout' => 'owner_intro', 'show_brand_logo' => 'yes'),
		));

		$this->add_control('owner_name', array(
			'label'     => __('Owner Name', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => 'Muhammad Omer',
			'condition' => array('layout' => 'owner_intro'),
		));

		$this->add_control('owner_role', array(
			'label'     => __('Owner Role / Title', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Owner · Medexos Surgical Enterprises', 'medexos'),
			'condition' => array('layout' => 'owner_intro'),
		));

		// Map Placeholder & Address controls
		$this->add_control('map_image', array(
			'label'     => __('Map Visual Image (Placeholder until verified location)', 'medexos'),
			'type'      => Controls_Manager::MEDIA,
			'default'   => array('url' => $theme_assets . 'medexos-map-placeholder.png'),
			'condition' => array('layout' => 'map_address'),
		));

		$this->add_control('map_alt', array(
			'label'     => __('Map Image Alt Text', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Visual location placeholder map showing Kotli Loharan, Sialkot with an unverified Medexos pin (not for directions)', 'medexos'),
			'condition' => array('layout' => 'map_address'),
		));

		$this->add_control('map_disclaimer', array(
			'label'     => __('Map Placeholder Notice', 'medexos'),
			'type'      => Controls_Manager::TEXTAREA,
			'rows'      => 2,
			'default'   => __('Visual placeholder only: the Medexos pin shown near Kotli Loharan is unverified and must not be used for directions. A directions link will only be enabled once exact premises coordinates are confirmed.', 'medexos'),
			'condition' => array('layout' => 'map_address'),
		));

		$this->add_control('verified_maps_url', array(
			'label'       => __('Verified Google Maps Link (Optional — leave empty until confirmed)', 'medexos'),
			'type'        => Controls_Manager::URL,
			'placeholder' => 'https://maps.google.com/...',
			'description' => __('Leave blank while using the unverified placeholder map. A directions button only appears once a verified URL is provided.', 'medexos'),
			'condition'   => array('layout' => 'map_address'),
		));

		$this->add_control('show_whatsapp', array(
			'label'        => __('Show WhatsApp Enquiry Button', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_address', array(
			'label'        => __('Show Verified Sialkot Address', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Style & Spacing', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('panel_bg', array(
			'label'     => __('Panel Background', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .ref-contact-panel, {{WRAPPER}} .mx-contact-white-card, {{WRAPPER}} .mx-contact-owner-panel, {{WRAPPER}} .mx-contact-address-card' => 'background-color: {{VALUE}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s            = $this->get_settings_for_display();
		$theme_assets = trailingslashit(get_template_directory_uri()) . 'assets/';
		$profile      = function_exists('medexos_core_business_profile') ? medexos_core_business_profile() : array(
			'email'         => 'info@medexossurgical.com',
			'phone'         => '+92 329 6324928',
			'phone_e164'    => '+923296324928',
			'full_address'  => 'Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan',
			'opening_hours' => '',
		);
		$layout      = (string) ($s['layout'] ?? 'cta_band');
		$wa_url      = ($s['show_whatsapp'] ?? 'yes') === 'yes' && function_exists('medexos_whatsapp_url') ? medexos_whatsapp_url() : '';
		$wa_label    = function_exists('medexos_get_option') ? (string) medexos_get_option('whatsapp_label', __('WhatsApp Enquiry', 'medexos')) : __('WhatsApp Enquiry', 'medexos');
		$arrow       = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$wa_icon     = function_exists('medexos_whatsapp_icon_svg') ? medexos_whatsapp_icon_svg() : '';
		$phone_icon  = function_exists('medexos_phone_icon_svg') ? medexos_phone_icon_svg() : '';
		$mail_icon   = function_exists('medexos_mail_icon_svg') ? medexos_mail_icon_svg() : '';
		$pin_icon    = function_exists('medexos_pin_icon_svg') ? medexos_pin_icon_svg() : '';
		$clock_icon  = function_exists('medexos_clock_icon_svg') ? medexos_clock_icon_svg() : '';
		$contact_url = function_exists('medexos_page_url') ? medexos_page_url('contact') : home_url('/contact/');
		$hub_url     = function_exists('medexos_catalogue_downloads_url') ? medexos_catalogue_downloads_url() : home_url('/portfolio/');
		$show_addr   = ($s['show_address'] ?? 'yes') === 'yes';

		if ($layout === 'contact_hero_card') :
			$fac_url = !empty($s['facility_image']['url']) ? (string) $s['facility_image']['url'] : ($theme_assets . 'medexos-factory-concept.png');
			$fac_alt = !empty($s['facility_alt']) ? (string) $s['facility_alt'] : __('Conceptual architectural illustration for Medexos (concept visual only)', 'medexos');
			$fac_cap = isset($s['facility_caption']) ? (string) $s['facility_caption'] : '';
			?>
			<section class="mx-contact-split-hero mx-widget-contact-hero" aria-label="<?php esc_attr_e('Contact Medexos Surgical Enterprises', 'medexos'); ?>">
				<div class="mx-contact-white-card">
					<div>
						<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
						<?php if (!empty($s['heading'])) : ?><h1><?php echo nl2br(esc_html($s['heading'])); ?></h1><?php endif; ?>
						<?php if (!empty($s['intro'])) : ?><p class="page-hero-lead"><?php echo esc_html($s['intro']); ?></p><?php endif; ?>
					</div>

					<ul class="mx-contact-icon-list">
						<li class="mx-contact-icon-row">
							<span class="mx-contact-icon-box" aria-hidden="true"><?php echo $phone_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div>
								<span class="mx-contact-icon-label"><?php esc_html_e('Telephone & WhatsApp', 'medexos'); ?></span>
								<span class="mx-contact-icon-val"><a href="<?php echo esc_url('tel:' . $profile['phone_e164']); ?>"><?php echo esc_html($profile['phone']); ?></a></span>
							</div>
						</li>
						<li class="mx-contact-icon-row">
							<span class="mx-contact-icon-box" aria-hidden="true"><?php echo $mail_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div>
								<span class="mx-contact-icon-label"><?php esc_html_e('Email', 'medexos'); ?></span>
								<span class="mx-contact-icon-val"><a href="<?php echo esc_url('mailto:' . $profile['email']); ?>"><?php echo esc_html($profile['email']); ?></a></span>
							</div>
						</li>
						<?php if ($show_addr && !empty($profile['full_address'])) : ?>
							<li class="mx-contact-icon-row">
								<span class="mx-contact-icon-box" aria-hidden="true"><?php echo $pin_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div>
									<span class="mx-contact-icon-label"><?php esc_html_e('Office & Manufacturing Location', 'medexos'); ?></span>
									<span class="mx-contact-icon-val"><?php echo esc_html($profile['full_address']); ?></span>
								</div>
							</li>
						<?php endif; ?>
						<?php if (!empty($profile['opening_hours'])) : ?>
							<li class="mx-contact-icon-row">
								<span class="mx-contact-icon-box" aria-hidden="true"><?php echo $clock_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div>
									<span class="mx-contact-icon-label"><?php esc_html_e('Business Hours', 'medexos'); ?></span>
									<span class="mx-contact-icon-val"><?php echo esc_html($profile['opening_hours']); ?></span>
								</div>
							</li>
						<?php endif; ?>
					</ul>

					<div class="actions">
						<?php if ($wa_url !== '') : ?>
							<a class="button medexos-whatsapp" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
								<span><?php echo esc_html($wa_label); ?></span>
								<?php echo $wa_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
						<a class="button alt" href="<?php echo esc_url($hub_url); ?>">
							<span><?php esc_html_e('Catalogue Downloads', 'medexos'); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</div>

				<figure class="mx-contact-media-card">
					<img src="<?php echo esc_url($fac_url); ?>" alt="<?php echo esc_attr($fac_alt); ?>" loading="eager">
					<?php if ($fac_cap !== '') : ?>
						<figcaption class="mx-contact-media-caption"><?php echo esc_html($fac_cap); ?></figcaption>
					<?php endif; ?>
				</figure>
			</section>
			<?php
		elseif ($layout === 'owner_intro') :
			$portrait_url = !empty($s['owner_portrait']['url']) ? (string) $s['owner_portrait']['url'] : ($theme_assets . 'muhammad-omer-portrait.png');
			$portrait_alt = !empty($s['owner_portrait_alt']) ? (string) $s['owner_portrait_alt'] : __('Portrait of Muhammad Omer, Owner of Medexos Surgical Enterprises', 'medexos');
			$portrait_cap = isset($s['owner_portrait_caption']) ? (string) $s['owner_portrait_caption'] : '';
			$show_logo    = ($s['show_brand_logo'] ?? 'yes') === 'yes';
			$logos        = function_exists('medexos_get_logo_urls') ? medexos_get_logo_urls() : array('desktop' => $theme_assets . 'logo.png');
			$logo_url     = !empty($s['brand_logo']['url']) ? (string) $s['brand_logo']['url'] : (string) $logos['desktop'];
			$owner_name   = !empty($s['owner_name']) ? (string) $s['owner_name'] : 'Muhammad Omer';
			$owner_role   = !empty($s['owner_role']) ? (string) $s['owner_role'] : __('Owner · Medexos Surgical Enterprises', 'medexos');
			?>
			<section class="subpage-section compact mx-widget-owner-intro" aria-label="<?php esc_attr_e('Owner introduction', 'medexos'); ?>">
				<div class="mx-contact-owner-panel">
					<figure class="mx-owner-portrait-wrap">
						<div class="mx-owner-portrait-frame">
							<img src="<?php echo esc_url($portrait_url); ?>" alt="<?php echo esc_attr($portrait_alt); ?>" loading="lazy">
						</div>
						<?php if ($portrait_cap !== '') : ?>
							<figcaption class="mx-owner-portrait-caption"><?php echo esc_html($portrait_cap); ?></figcaption>
						<?php endif; ?>
					</figure>

					<div class="mx-owner-intro-copy">
						<?php if ($show_logo && $logo_url !== '') : ?>
							<div class="mx-owner-brand-logo">
								<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name') ?: 'Medexos Surgical'); ?>">
							</div>
						<?php endif; ?>
						<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
						<h2><?php echo esc_html($owner_name); ?></h2>
						<p class="mx-owner-role"><?php echo esc_html($owner_role); ?></p>
						<?php if (!empty($s['intro'])) : ?><p><?php echo esc_html($s['intro']); ?></p><?php endif; ?>
						<?php if (!empty($s['sub_body'])) : ?><p><?php echo esc_html($s['sub_body']); ?></p><?php endif; ?>
						<div class="actions">
							<a class="button" href="#enquiry-form">
								<span><?php esc_html_e('Send a Direct Enquiry', 'medexos'); ?></span>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php if ($wa_url !== '') : ?>
								<a class="button white" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
									<span><?php echo esc_html($wa_label); ?></span>
									<?php echo $wa_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>
			<?php
		elseif ($layout === 'map_address') :
			$map_url        = !empty($s['map_image']['url']) ? (string) $s['map_image']['url'] : ($theme_assets . 'medexos-map-placeholder.png');
			$map_alt        = !empty($s['map_alt']) ? (string) $s['map_alt'] : __('Visual placeholder map near Kotli Loharan, Sialkot (unverified pin — not for directions)', 'medexos');
			$map_disclaimer = isset($s['map_disclaimer']) ? (string) $s['map_disclaimer'] : '';
			$verified_maps  = !empty($s['verified_maps_url']['url']) ? esc_url($s['verified_maps_url']['url']) : '';
			$ig_url         = function_exists('medexos_instagram_url') ? medexos_instagram_url() : '';
			$li_url         = function_exists('medexos_linkedin_url') ? medexos_linkedin_url() : '';
			?>
			<section class="subpage-section compact mx-widget-map-address" aria-label="<?php esc_attr_e('Location and address', 'medexos'); ?>">
				<div class="mx-contact-map-grid">
					<figure class="mx-contact-map-frame">
						<img src="<?php echo esc_url($map_url); ?>" alt="<?php echo esc_attr($map_alt); ?>" loading="lazy">
						<figcaption class="mx-contact-media-caption"><?php esc_html_e('Visual map placeholder — pin location near Kotli Loharan is unverified and not for directions.', 'medexos'); ?></figcaption>
					</figure>

					<aside class="mx-contact-address-card">
						<div>
							<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
							<?php if (!empty($s['heading'])) : ?><h2><?php echo nl2br(esc_html($s['heading'])); ?></h2><?php endif; ?>
							<address class="address-meta">
								<strong><?php esc_html_e('Medexos Surgical Enterprises', 'medexos'); ?></strong><br>
								<?php echo esc_html($profile['full_address']); ?><br>
								<a href="<?php echo esc_url('tel:' . $profile['phone_e164']); ?>"><?php echo esc_html($profile['phone']); ?></a>
								&middot;
								<a href="<?php echo esc_url('mailto:' . $profile['email']); ?>"><?php echo esc_html($profile['email']); ?></a>
							</address>
						</div>

						<?php if ($map_disclaimer !== '') : ?>
							<p class="mx-map-placeholder-note"><?php echo esc_html($map_disclaimer); ?></p>
						<?php endif; ?>

						<div class="actions">
							<?php if ($verified_maps !== '') : ?>
								<a class="button alt" href="<?php echo $verified_maps; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer">
									<span><?php esc_html_e('Open Verified Map Location', 'medexos'); ?></span>
									<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php if ($ig_url !== '') : ?>
								<a class="button white" href="<?php echo esc_url($ig_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Instagram', 'medexos'); ?></a>
							<?php endif; ?>
							<?php if ($li_url !== '') : ?>
								<a class="button white" href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('LinkedIn', 'medexos'); ?></a>
							<?php endif; ?>
						</div>
					</aside>
				</div>
			</section>
			<?php
		elseif ($layout === 'channels') :
			?>
			<section class="subpage-section mx-widget-contact-channels">
				<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
				<?php if (!empty($s['heading'])) : ?><h2><?php echo nl2br(esc_html($s['heading'])); ?></h2><?php endif; ?>
				<div class="contact-channels">
					<article class="spec-group-card">
						<span class="spec-series-code"><?php esc_html_e('Telephone', 'medexos'); ?></span>
						<h3><a href="<?php echo esc_url('tel:' . $profile['phone_e164']); ?>"><?php echo esc_html($profile['phone']); ?></a></h3>
						<p><?php esc_html_e('Direct line for hospital procurement, catalogue assistance, and B2B order enquiries.', 'medexos'); ?></p>
					</article>
					<article class="spec-group-card">
						<span class="spec-series-code"><?php esc_html_e('Email Desk', 'medexos'); ?></span>
						<h3><a href="<?php echo esc_url('mailto:' . $profile['email']); ?>"><?php echo esc_html($profile['email']); ?></a></h3>
						<p><?php esc_html_e('Send item code lists, quotation requests, or distributor onboarding specifications.', 'medexos'); ?></p>
					</article>
					<?php if ($wa_url !== '') : ?>
						<article class="spec-group-card">
							<span class="spec-series-code"><?php esc_html_e('WhatsApp', 'medexos'); ?></span>
							<h3><a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wa_label); ?></a></h3>
							<p><?php esc_html_e('Fast commercial messaging with our Sialkot export and quotation team.', 'medexos'); ?></p>
						</article>
					<?php endif; ?>
					<?php if ($show_addr && !empty($profile['full_address'])) : ?>
						<article class="spec-group-card">
							<span class="spec-series-code"><?php esc_html_e('Manufacturing Location', 'medexos'); ?></span>
							<h3><?php esc_html_e('Sialkot, Pakistan', 'medexos'); ?></h3>
							<p><?php echo esc_html($profile['full_address']); ?></p>
							<?php if (!empty($profile['opening_hours'])) : ?>
								<p><strong><?php esc_html_e('Hours:', 'medexos'); ?></strong> <?php echo esc_html($profile['opening_hours']); ?></p>
							<?php endif; ?>
						</article>
					<?php endif; ?>
				</div>
			</section>
			<?php
		elseif ($layout === 'contact_form') :
			?>
			<section class="subpage-section compact mx-widget-contact-form" id="enquiry-form">
				<div class="contact-main-grid">
					<div class="panel content">
						<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
						<?php if (!empty($s['heading'])) : ?><h2><?php echo nl2br(esc_html($s['heading'])); ?></h2><?php endif; ?>
						<?php if (!empty($s['intro'])) : ?><p><?php echo esc_html($s['intro']); ?></p><?php endif; ?>
						<?php
						if (function_exists('medexos_core_render_contact_form_shortcode')) {
							echo medexos_core_render_contact_form_shortcode(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
					<aside class="quote-action-card">
						<span class="ref-kicker"><?php esc_html_e('Direct Medexos Desk', 'medexos'); ?></span>
						<h3><?php esc_html_e('Medexos Surgical Enterprises', 'medexos'); ?></h3>
						<?php if ($show_addr && !empty($profile['full_address'])) : ?>
							<p><?php echo esc_html($profile['full_address']); ?></p>
						<?php endif; ?>
						<?php if (!empty($profile['opening_hours'])) : ?>
							<p><strong><?php esc_html_e('Opening Hours:', 'medexos'); ?></strong> <?php echo esc_html($profile['opening_hours']); ?></p>
						<?php endif; ?>
						<p>
							<strong><?php esc_html_e('Phone:', 'medexos'); ?></strong>
							<a href="<?php echo esc_url('tel:' . $profile['phone_e164']); ?>"><?php echo esc_html($profile['phone']); ?></a><br>
							<strong><?php esc_html_e('Email:', 'medexos'); ?></strong>
							<a href="<?php echo esc_url('mailto:' . $profile['email']); ?>"><?php echo esc_html($profile['email']); ?></a>
						</p>
						<div class="actions">
							<?php if ($wa_url !== '') : ?>
								<a class="button medexos-whatsapp" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
									<span><?php echo esc_html($wa_label); ?></span>
									<?php echo $wa_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<a class="button alt" href="<?php echo esc_url($hub_url); ?>">
								<span><?php esc_html_e('Catalogue Downloads', 'medexos'); ?></span>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</aside>
				</div>
			</section>
			<?php
		else :
			?>
			<section class="ref-contact mx-widget-contact-cta" id="contact">
				<div class="ref-contact-panel">
					<div>
						<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
						<?php if (!empty($s['heading'])) : ?><h2><?php echo nl2br(esc_html($s['heading'])); ?></h2><?php endif; ?>
						<?php if (!empty($s['intro'])) : ?><p><?php echo esc_html($s['intro']); ?></p><?php endif; ?>
					</div>
					<div>
						<?php if (!empty($s['sub_heading'])) : ?><h3><?php echo esc_html($s['sub_heading']); ?></h3><?php endif; ?>
						<?php if (!empty($s['sub_body'])) : ?><p><?php echo esc_html($s['sub_body']); ?></p><?php endif; ?>
						<div class="actions">
							<?php if ($wa_url !== '') : ?>
								<a class="button medexos-whatsapp" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
									<span><?php echo esc_html($wa_label); ?></span>
									<?php echo $wa_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<a class="button white" href="<?php echo esc_url($contact_url); ?>">
								<span><?php esc_html_e('Contact & Quote', 'medexos'); ?></span>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php if (!empty($profile['phone'])) : ?>
								<a class="button white" href="<?php echo esc_url('tel:' . $profile['phone_e164']); ?>"><?php echo esc_html($profile['phone']); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>
			<?php
		endif;
	}
}
