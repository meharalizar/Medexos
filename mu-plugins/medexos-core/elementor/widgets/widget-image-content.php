<?php
/**
 * Custom Elementor Free Widget: Medexos Image & Content Section
 * Powers the manufacturing intro, alternating For Professionals / B2B panels,
 * and inner page split visual-editorial blocks with full content & responsive controls.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Medexos_Widget_Image_Content extends Widget_Base {
	public function get_name() {
		return 'medexos-image-content';
	}

	public function get_title() {
		return __('Medexos Image & Content Section', 'medexos');
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'image', 'content', 'split', 'about', 'professionals', 'b2b');
	}

	protected function register_controls() {
		$this->start_controls_section('section_layout', array(
			'label' => __('Layout & Visual', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('variant', array(
			'label'   => __('Section Style', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'intro_split',
			'options' => array(
				'intro_split'     => __('Editorial Split (Image Left / Content Right)', 'medexos'),
				'audience_right'  => __('White Card Panel (Content Left / Image Right)', 'medexos'),
				'audience_left'   => __('White Card Panel Reversed (Image Left / Content Right)', 'medexos'),
			),
		));

		$this->add_control('section_heading', array(
			'label'       => __('Outer Section Title (For White Card Panel)', 'medexos'),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => __('e.g. For Professionals or For B2B / Sales', 'medexos'),
		));

		$this->add_control('number_badge', array(
			'label'       => __('Optional Number Badge', 'medexos'),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => '01',
		));

		$this->add_control('kicker', array(
			'label'   => __('Eyebrow / Kicker', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('What we do', 'medexos'),
		));

		$this->add_control('heading', array(
			'label'   => __('Headline', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Our dedication is to surgical instrumentation.', 'medexos'),
		));

		$this->add_control('body_primary', array(
			'label'   => __('Primary Paragraph', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => __('Medexos Surgical Enterprises supplies surgical instruments and veterinary orthopedic implants across seven dedicated catalogue lines.', 'medexos'),
		));

		$this->add_control('body_secondary', array(
			'label' => __('Secondary Paragraph (Optional)', 'medexos'),
			'type'  => Controls_Manager::TEXTAREA,
			'rows'  => 2,
		));

		$this->add_control('meta_strip', array(
			'label'       => __('Meta Highlights (Pipe-separated, optional)', 'medexos'),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => '7 Specialty Catalogues | Human & Veterinary Ranges | Wholesale & B2B Supply',
		));

		$checklist_rep = new Repeater();
		$checklist_rep->add_control('text', array(
			'label'   => __('Bullet Item', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Seven specialty product catalogues', 'medexos'),
		));
		$this->add_control('checklist', array(
			'label'       => __('Checklist Bullets (Optional)', 'medexos'),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $checklist_rep->get_controls(),
			'title_field' => '{{{ text }}}',
		));

		$this->add_control('image', array(
			'label'   => __('Section Image', 'medexos'),
			'type'    => Controls_Manager::MEDIA,
			'default' => array(
				'url' => get_template_directory_uri() . '/assets/manufacturing-precision.jpg',
			),
		));

		$this->add_control('image_alt', array(
			'label'   => __('Image Alt Text', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Medexos Surgical Enterprises precision surgical instruments', 'medexos'),
		));

		$this->add_control('primary_btn_text', array(
			'label' => __('Primary Button Label', 'medexos'),
			'type'  => Controls_Manager::TEXT,
		));
		$this->add_control('primary_btn_link', array(
			'label' => __('Primary Button Link', 'medexos'),
			'type'  => Controls_Manager::URL,
		));
		$this->add_control('primary_btn_style', array(
			'label'   => __('Primary Button Style', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'navy',
			'options' => array(
				'navy'    => __('Navy Solid', 'medexos'),
				'crimson' => __('Crimson Accent', 'medexos'),
				'white'   => __('White Outline', 'medexos'),
			),
		));

		$this->add_control('secondary_btn_text', array(
			'label' => __('Secondary Button Label (Optional)', 'medexos'),
			'type'  => Controls_Manager::TEXT,
		));
		$this->add_control('secondary_btn_link', array(
			'label' => __('Secondary Button Link', 'medexos'),
			'type'  => Controls_Manager::URL,
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Responsive Image & Spacing', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_responsive_control('image_height', array(
			'label'      => __('Image Height', 'medexos'),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array('px'),
			'range'      => array('px' => array('min' => 240, 'max' => 640)),
			'selectors'  => array(
				'{{WRAPPER}} .audience-panel img, {{WRAPPER}} .intro-visual img' => 'height: {{SIZE}}{{UNIT}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$variant   = (string) ($s['variant'] ?? 'intro_split');
		$arrow     = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$img_url   = !empty($s['image']['url']) ? (string) $s['image']['url'] : get_template_directory_uri() . '/assets/manufacturing-precision.jpg';
		$img_alt   = !empty($s['image_alt']) ? (string) $s['image_alt'] : __('Medexos Surgical Enterprises', 'medexos');
		$checklist = isset($s['checklist']) && is_array($s['checklist']) ? $s['checklist'] : array();
		$btn_cls   = 'button';
		if (($s['primary_btn_style'] ?? 'navy') === 'crimson') {
			$btn_cls = 'button alt';
		} elseif (($s['primary_btn_style'] ?? 'navy') === 'white') {
			$btn_cls = 'button white';
		}

		if ($variant === 'audience_right' || $variant === 'audience_left') :
			$is_rev = $variant === 'audience_left';
			?>
			<section class="audience<?php echo $is_rev ? ' reverse' : ''; ?> mx-widget-image-content">
				<?php if (!empty($s['section_heading'])) : ?>
					<h2><?php echo esc_html($s['section_heading']); ?></h2>
				<?php endif; ?>
				<div class="audience-panel">
					<div class="audience-copy">
						<?php if (!empty($s['number_badge'])) : ?>
							<div class="audience-num" aria-hidden="true"><?php echo esc_html($s['number_badge']); ?></div>
						<?php elseif (!empty($s['kicker'])) : ?>
							<span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span>
						<?php endif; ?>
						<?php if (!empty($s['heading'])) : ?>
							<h3><?php echo esc_html($s['heading']); ?></h3>
						<?php endif; ?>
						<?php if (!empty($s['body_primary'])) : ?>
							<p><?php echo esc_html($s['body_primary']); ?></p>
						<?php endif; ?>
						<?php if (!empty($s['body_secondary'])) : ?>
							<p><?php echo esc_html($s['body_secondary']); ?></p>
						<?php endif; ?>
						<?php if (!empty($checklist)) : ?>
							<ul class="checks">
								<?php foreach ($checklist as $item) : ?>
									<?php if (!empty($item['text'])) : ?>
										<li><?php echo esc_html($item['text']); ?></li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if (!empty($s['primary_btn_text']) || !empty($s['secondary_btn_text'])) : ?>
							<div class="actions">
								<?php if (!empty($s['primary_btn_text']) && !empty($s['primary_btn_link']['url'])) : ?>
									<a class="<?php echo esc_attr($btn_cls); ?>" href="<?php echo esc_url($s['primary_btn_link']['url']); ?>">
										<span><?php echo esc_html($s['primary_btn_text']); ?></span>
										<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endif; ?>
								<?php if (!empty($s['secondary_btn_text']) && !empty($s['secondary_btn_link']['url'])) : ?>
									<a class="button white" href="<?php echo esc_url($s['secondary_btn_link']['url']); ?>">
										<span><?php echo esc_html($s['secondary_btn_text']); ?></span>
										<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
					<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy">
				</div>
			</section>
			<?php
		else :
			$meta_items = !empty($s['meta_strip']) ? array_filter(array_map('trim', explode('|', (string) $s['meta_strip']))) : array();
			?>
			<section class="ref-intro mx-widget-image-content">
				<div class="intro-visual">
					<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy">
				</div>
				<div>
					<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
					<?php if (!empty($s['heading'])) : ?><h2><?php echo esc_html($s['heading']); ?></h2><?php endif; ?>
					<?php if (!empty($s['body_primary'])) : ?><p><?php echo esc_html($s['body_primary']); ?></p><?php endif; ?>
					<?php if (!empty($s['body_secondary'])) : ?><p><?php echo esc_html($s['body_secondary']); ?></p><?php endif; ?>
					<?php if (!empty($checklist)) : ?>
						<ul class="checks">
							<?php foreach ($checklist as $item) : ?>
								<?php if (!empty($item['text'])) : ?>
									<li><?php echo esc_html($item['text']); ?></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if (!empty($meta_items)) : ?>
						<div class="intro-meta">
							<?php foreach ($meta_items as $idx => $meta_label) : ?>
								<?php if ($idx > 0) : ?><span class="sep" aria-hidden="true">&middot;</span><?php endif; ?>
								<span><?php echo esc_html($meta_label); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if (!empty($s['primary_btn_text']) || !empty($s['secondary_btn_text'])) : ?>
						<div class="actions">
							<?php if (!empty($s['primary_btn_text']) && !empty($s['primary_btn_link']['url'])) : ?>
								<a class="<?php echo esc_attr($btn_cls); ?>" href="<?php echo esc_url($s['primary_btn_link']['url']); ?>">
									<span><?php echo esc_html($s['primary_btn_text']); ?></span>
									<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<?php if (!empty($s['secondary_btn_text']) && !empty($s['secondary_btn_link']['url'])) : ?>
								<a class="button white" href="<?php echo esc_url($s['secondary_btn_link']['url']); ?>">
									<span><?php echo esc_html($s['secondary_btn_text']); ?></span>
									<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
			<?php
		endif;
	}
}
