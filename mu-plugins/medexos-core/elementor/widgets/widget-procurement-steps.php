<?php
/**
 * Custom Elementor Free Widget: Medexos Procurement Steps
 * Repeater-driven numbered procurement, onboarding, quality, or ordering step flow.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Medexos_Widget_Procurement_Steps extends Widget_Base {
	public function get_name() {
		return 'medexos-procurement-steps';
	}

	public function get_title() {
		return __('Medexos Procurement Steps', 'medexos');
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'steps', 'procurement', 'process', 'checklist', 'b2b');
	}

	protected function register_controls() {
		$this->start_controls_section('section_header', array(
			'label' => __('Process Header', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('kicker', array(
			'label'   => __('Eyebrow / Kicker', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('How Ordering Works', 'medexos'),
		));

		$this->add_control('heading', array(
			'label'   => __('Heading', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('From Catalogue Selection to Written Quotation', 'medexos'),
		));

		$this->add_control('intro', array(
			'label' => __('Intro Paragraph (Optional)', 'medexos'),
			'type'  => Controls_Manager::TEXTAREA,
			'rows'  => 2,
		));

		$this->add_responsive_control('columns', array(
			'label'          => __('Columns', 'medexos'),
			'type'           => Controls_Manager::SELECT,
			'default'        => '4',
			'tablet_default' => '2',
			'mobile_default' => '1',
			'options'        => array(
				'2' => '2',
				'3' => '3',
				'4' => '4',
			),
			'selectors'      => array(
				'{{WRAPPER}} .procurement-flow' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
			),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_steps', array(
			'label' => __('Steps', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$repeater = new Repeater();
		$repeater->add_control('step_code', array(
			'label'   => __('Step Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => 'STEP 01',
		));
		$repeater->add_control('title', array(
			'label'   => __('Step Title', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Select Specialty Catalogue', 'medexos'),
		));
		$repeater->add_control('description', array(
			'label'   => __('Step Description', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => __('Review the relevant Medexos PDF edition and shortlist exact reference codes.', 'medexos'),
		));

		$this->add_control('steps', array(
			'label'       => __('Procurement Steps', 'medexos'),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'title_field' => '{{{ step_code }}} — {{{ title }}}',
			'default'     => array(
				array(
					'step_code'   => 'STEP 01',
					'title'       => __('Select Specialty Catalogue', 'medexos'),
					'description' => __('Open the matching Medexos catalogue and request the approved PDF link by email.', 'medexos'),
				),
				array(
					'step_code'   => 'STEP 02',
					'title'       => __('Confirm Codes & Variants', 'medexos'),
					'description' => __('Record item codes, dimensions, material grades, and order quantities.', 'medexos'),
				),
				array(
					'step_code'   => 'STEP 03',
					'title'       => __('Review Written Quote', 'medexos'),
					'description' => __('Receive itemized wholesale or distributor pricing and requested documentation scope.', 'medexos'),
				),
				array(
					'step_code'   => 'STEP 04',
					'title'       => __('Approve & Schedule Dispatch', 'medexos'),
					'description' => __('Confirm packaging, markings, and export dispatch schedule with our Sialkot desk.', 'medexos'),
				),
			),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Accent Colors', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_control('accent_border', array(
			'label'     => __('Top Border Accent', 'medexos'),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .procurement-step' => 'border-top-color: {{VALUE}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$steps = isset($s['steps']) && is_array($s['steps']) ? $s['steps'] : array();
		?>
		<section class="subpage-section mx-widget-procurement-steps">
			<?php if (!empty($s['kicker'])) : ?><span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span><?php endif; ?>
			<?php if (!empty($s['heading'])) : ?><h2><?php echo esc_html($s['heading']); ?></h2><?php endif; ?>
			<?php if (!empty($s['intro'])) : ?><p><?php echo esc_html($s['intro']); ?></p><?php endif; ?>

			<ol class="procurement-flow">
				<?php foreach ($steps as $idx => $step) : ?>
					<li class="procurement-step">
						<span class="procurement-step-num"><?php echo esc_html(!empty($step['step_code']) ? $step['step_code'] : sprintf('STEP 0%d', $idx + 1)); ?></span>
						<?php if (!empty($step['title'])) : ?><h3><?php echo esc_html($step['title']); ?></h3><?php endif; ?>
						<?php if (!empty($step['description'])) : ?><p><?php echo esc_html($step['description']); ?></p><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
		<?php
	}
}
