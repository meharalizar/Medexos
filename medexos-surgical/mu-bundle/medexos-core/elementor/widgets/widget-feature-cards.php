<?php
/**
 * Custom Elementor Free Widget: Medexos Feature Cards
 * Repeater-driven capability, discipline, quality, and B2B feature cards with responsive column controls.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Medexos_Widget_Feature_Cards extends Widget_Base {
	public function get_name() {
		return 'medexos-feature-cards';
	}

	public function get_title() {
		return __('Medexos Feature Cards', 'medexos');
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'cards', 'features', 'pillars', 'disciplines', 'quality');
	}

	protected function register_controls() {
		$this->start_controls_section('section_header', array(
			'label' => __('Section Header', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('kicker', array(
			'label'   => __('Eyebrow / Kicker', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Core Capabilities', 'medexos'),
		));

		$this->add_control('heading', array(
			'label'   => __('Section Heading', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Structured Support for Surgical Buyers', 'medexos'),
		));

		$this->add_control('intro', array(
			'label' => __('Section Intro (Optional)', 'medexos'),
			'type'  => Controls_Manager::TEXTAREA,
			'rows'  => 2,
		));

		$this->add_responsive_control('columns', array(
			'label'          => __('Columns', 'medexos'),
			'type'           => Controls_Manager::SELECT,
			'default'        => '3',
			'tablet_default' => '2',
			'mobile_default' => '1',
			'options'        => array(
				'2' => '2',
				'3' => '3',
				'4' => '4',
			),
			'selectors'      => array(
				'{{WRAPPER}} .mx-feature-cards-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
			),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_cards', array(
			'label' => __('Cards', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$repeater = new Repeater();
		$repeater->add_control('tag', array(
			'label'   => __('Series / Eyebrow Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => '01',
		));
		$repeater->add_control('title', array(
			'label'   => __('Card Title', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Precision Surgical Craftsmanship', 'medexos'),
		));
		$repeater->add_control('description', array(
			'label'   => __('Card Description', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => __('Item-level specifications verified against Medexos catalogue reference codes.', 'medexos'),
		));
		$repeater->add_control('link_label', array(
			'label' => __('Optional Link Label', 'medexos'),
			'type'  => Controls_Manager::TEXT,
		));
		$repeater->add_control('link_url', array(
			'label' => __('Optional Link URL', 'medexos'),
			'type'  => Controls_Manager::URL,
		));

		$this->add_control('cards', array(
			'label'       => __('Feature Cards', 'medexos'),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array(
					'tag'         => '01',
					'title'       => __('Seven Specialty Catalogues', 'medexos'),
					'description' => __('Dedicated ranges covering orthopedic spine, ophthalmic titanium, laryngoscopes, liposuction cannulas, plastic surgery, retractors, and veterinary implants.', 'medexos'),
				),
				array(
					'tag'         => '02',
					'title'       => __('Item-Level Quotation Clarity', 'medexos'),
					'description' => __('Submit exact catalogue codes and quantities to receive clear written quotations with variant and compatibility confirmation.', 'medexos'),
				),
				array(
					'tag'         => '03',
					'title'       => __('Direct Sialkot B2B Support', 'medexos'),
					'description' => __('Responsive communication for international distributors, clinics, and hospital procurement desks via email or WhatsApp.', 'medexos'),
				),
			),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Card Style', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('card_bg', array(
			'label'     => __('Card Background', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .spec-group-card' => 'background-color: {{VALUE}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$cards = isset($s['cards']) && is_array($s['cards']) ? $s['cards'] : array();
		$arrow = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$cols  = absint($s['columns'] ?? 3);
		?>
		<section class="subpage-section mx-widget-feature-cards">
			<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
			<?php if (!empty($s['heading'])) : ?><h2><?php echo esc_html($s['heading']); ?></h2><?php endif; ?>
			<?php if (!empty($s['intro'])) : ?><p><?php echo esc_html($s['intro']); ?></p><?php endif; ?>

			<div class="spec-group-grid mx-feature-cards-grid mx-cols-<?php echo esc_attr((string) max(2, min(4, $cols))); ?>">
				<?php foreach ($cards as $card) : ?>
					<article class="spec-group-card">
						<?php if (!empty($card['tag'])) : ?>
							<span class="spec-series-code"><?php echo esc_html($card['tag']); ?></span>
						<?php endif; ?>
						<?php if (!empty($card['title'])) : ?>
							<h3><?php echo esc_html($card['title']); ?></h3>
						<?php endif; ?>
						<?php if (!empty($card['description'])) : ?>
							<p><?php echo esc_html($card['description']); ?></p>
						<?php endif; ?>
						<?php if (!empty($card['link_label']) && !empty($card['link_url']['url'])) : ?>
							<a class="card-link" href="<?php echo esc_url($card['link_url']['url']); ?>">
								<?php echo esc_html($card['link_label']); ?>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
