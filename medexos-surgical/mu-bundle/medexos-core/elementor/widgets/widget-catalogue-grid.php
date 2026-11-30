<?php
/**
 * Custom Elementor Free Widget: Medexos Catalogue Grid
 * Renders all 7 (or selected subset) Medexos surgical catalogues with real covers and responsive columns.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class Medexos_Widget_Catalogue_Grid extends Widget_Base {
	public function get_name() {
		return 'medexos-catalogue-grid';
	}

	public function get_title() {
		return __('Medexos Catalogue Grid', 'medexos');
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'catalogue', 'grid', 'portfolio', 'pdf', 'covers');
	}

	protected function register_controls() {
		$cat_options = array();
		if (function_exists('medexos_catalogues')) {
			foreach (medexos_catalogues() as $slug => $item) {
				$cat_options[$slug] = $item['title'];
			}
		}

		$this->start_controls_section('section_content', array(
			'label' => __('Catalogue Grid Settings', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('kicker', array(
			'label'   => __('Section Eyebrow (Optional)', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Explore our portfolio', 'medexos'),
		));

		$this->add_control('heading', array(
			'label'   => __('Section Heading (Optional)', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Our catalogues.', 'medexos'),
		));

		$this->add_control('intro', array(
			'label'   => __('Section Intro (Optional)', 'medexos'),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 2,
			'default' => __('Open any of our seven dedicated catalogue pages to inspect verified product groupings, request the approved PDF catalogue by email, or submit a quotation request.', 'medexos'),
		));

		$this->add_control('show_hub_button', array(
			'label'        => __('Show Header Catalogue Hub Button', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('selected_catalogues', array(
			'label'       => __('Filter Catalogues (Leave empty for all 7)', 'medexos'),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'options'     => $cat_options,
			'label_block' => true,
		));

		$this->add_responsive_control('columns', array(
			'label'          => __('Columns', 'medexos'),
			'type'           => Controls_Manager::SELECT,
			'default'        => '3',
			'tablet_default' => '2',
			'mobile_default' => '1',
			'options'        => array(
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
			),
			'selectors'      => array(
				'{{WRAPPER}} .medexos-catalogue-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
			),
		));

		$this->add_control('show_edition_meta', array(
			'label'        => __('Show Edition Label on Cards', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('cta_label', array(
			'label'   => __('Card Link Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('View catalogue & request PDF', 'medexos'),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Card & Grid Style', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_responsive_control('grid_gap', array(
			'label'      => __('Grid Gap', 'medexos'),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array('px'),
			'range'      => array('px' => array('min' => 12, 'max' => 48)),
			'selectors'  => array(
				'{{WRAPPER}} .medexos-catalogue-grid' => 'gap: {{SIZE}}{{UNIT}};',
			),
		));

		$this->add_group_control(Group_Control_Typography::get_type(), array(
			'name'     => 'card_title_typography',
			'selector' => '{{WRAPPER}} .medexos-catalogue-grid .card h3',
		));

		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$arrow    = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$hub_url  = function_exists('medexos_catalogue_downloads_url') ? medexos_catalogue_downloads_url() : home_url('/portfolio/');
		$has_head = !empty($s['kicker']) || !empty($s['heading']) || !empty($s['intro']);
		?>
		<section class="portfolio mx-widget-catalogue-grid">
			<?php if ($has_head) : ?>
				<div class="portfolio-head">
					<div class="portfolio-head-copy">
						<?php if (!empty($s['kicker'])) : ?>
							<span class="ref-kicker"><?php echo esc_html($s['kicker']); ?></span>
						<?php endif; ?>
						<?php if (!empty($s['heading'])) : ?>
							<h2><?php echo esc_html($s['heading']); ?></h2>
						<?php endif; ?>
						<?php if (!empty($s['intro'])) : ?>
							<p><?php echo esc_html($s['intro']); ?></p>
						<?php endif; ?>
					</div>
					<?php if (($s['show_hub_button'] ?? 'yes') === 'yes') : ?>
						<a class="button white" href="<?php echo esc_url($hub_url); ?>">
							<span><?php esc_html_e('Catalogue downloads', 'medexos'); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php
			if (function_exists('medexos_render_catalogues_grid')) {
				echo medexos_render_catalogues_grid(array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'slugs'     => !empty($s['selected_catalogues']) && is_array($s['selected_catalogues']) ? $s['selected_catalogues'] : array(),
					'columns'   => absint($s['columns'] ?? 3),
					'cta_label' => (string) ($s['cta_label'] ?? __('View catalogue & request PDF', 'medexos')),
					'show_meta' => ($s['show_edition_meta'] ?? 'yes') === 'yes',
				));
			}
			?>
		</section>
		<?php
	}
}
