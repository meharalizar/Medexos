<?php
/**
 * Custom Elementor Free Widget: Medexos Catalogue Detail
 * Renders a commercial catalogue pillar hero, real cover, product groupings,
 * buyer procurement checklist, and separate Request Quote action.
 * Never exposes delivery PDF URLs or email config in editor controls.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Medexos_Widget_Catalogue_Detail extends Widget_Base {
	public function get_name() {
		return 'medexos-catalogue-detail';
	}

	public function get_title() {
		return __('Medexos Catalogue Detail', 'medexos');
	}

	public function get_icon() {
		return 'eicon-product-info';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'catalogue', 'detail', 'pillar', 'surgical', 'quote');
	}

	protected function register_controls() {
		$options = array('auto' => __('Auto-Detect From Current Page Slug', 'medexos'));
		if (function_exists('medexos_catalogues')) {
			foreach (medexos_catalogues() as $slug => $item) {
				$options[$slug] = $item['title'];
			}
		}

		$this->start_controls_section('section_catalogue', array(
			'label' => __('Catalogue Selection & Copy', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('catalogue_slug', array(
			'label'   => __('Catalogue Range', 'medexos'),
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => $options,
		));

		$this->add_control('eyebrow', array(
			'label'   => __('Commercial Eyebrow', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Commercial Surgical Catalogue', 'medexos'),
		));

		$this->add_control('custom_intro', array(
			'label'       => __('Commercial Intro Override (Optional)', 'medexos'),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 4,
			'placeholder' => __('Leave blank to display the verified catalogue overview automatically.', 'medexos'),
		));

		$this->add_control('show_groups', array(
			'label'        => __('Show Product Groupings Grid', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_checklist', array(
			'label'        => __('Show Buyer Procurement Checklist', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('show_related_guides', array(
			'label'        => __('Show Supporting Buying Guides Strip', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('quote_btn_label', array(
			'label'   => __('Request Quote Button Label', 'medexos'),
			'type'    => Controls_Manager::TEXT,
			'default' => __('Request Quote for This Range', 'medexos'),
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Responsive Spacing & Style', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_responsive_control('hero_padding', array(
			'label'      => __('Hero Panel Padding', 'medexos'),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array('px', 'em'),
			'selectors'  => array(
				'{{WRAPPER}} .catalogue-pillar-hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		if (!function_exists('medexos_catalogues')) {
			return;
		}

		$s    = $this->get_settings_for_display();
		$all  = medexos_catalogues();
		$slug = sanitize_key((string) ($s['catalogue_slug'] ?? 'auto'));

		if ($slug === 'auto' || !isset($all[$slug])) {
			$current = sanitize_key((string) get_post_field('post_name', get_queried_object_id()));
			$slug    = isset($all[$current]) ? $current : array_key_first($all);
		}

		if (!$slug || !isset($all[$slug])) {
			return;
		}

		$item       = $all[$slug];
		$arrow      = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$intro      = !empty($s['custom_intro']) ? (string) $s['custom_intro'] : (string) $item['description'];
		$quote_lbl  = !empty($s['quote_btn_label']) ? (string) $s['quote_btn_label'] : __('Request Quote for This Range', 'medexos');
		$contact_ep = function_exists('medexos_page_url') ? medexos_page_url('contact') : home_url('/contact/');
		$quote_url  = add_query_arg(array('enquiry' => 'quote', 'catalogue' => $slug), $contact_ep);
		$cover_url  = function_exists('medexos_asset_url') ? medexos_asset_url($item['cover']) : '';
		$seo_reg    = function_exists('medexos_core_seo_registry') ? medexos_core_seo_registry() : array('guides' => array());
		?>
		<div class="mx-widget-catalogue-detail">
			<section class="catalogue-pillar-hero">
				<div>
					<?php if (!empty($s['eyebrow'])) : ?>
						<span class="ref-kicker"><?php echo esc_html($s['eyebrow']); ?></span>
					<?php endif; ?>
					<h1><?php echo esc_html($item['title']); ?></h1>
					<p class="hero-lead"><?php echo esc_html($intro); ?></p>
					<div class="catalogue-spec-bar">
						<span><?php echo esc_html($item['pages_count']); ?></span>
						<span>&middot;</span>
						<span><?php echo esc_html(sprintf(__('Series: %s', 'medexos'), $item['code_series'])); ?></span>
						<span>&middot;</span>
						<span><?php esc_html_e('Wholesale, Bulk & Distributor Supply', 'medexos'); ?></span>
					</div>
					<div class="actions">
						<a class="button" href="#request-catalogue">
							<span><?php esc_html_e('Request Catalogue PDF', 'medexos'); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<a class="button alt" href="<?php echo esc_url($quote_url); ?>">
							<span><?php echo esc_html($quote_lbl); ?></span>
							<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</div>
				<div class="catalogue-cover-frame">
					<?php if ($cover_url !== '') : ?>
						<img src="<?php echo esc_url($cover_url); ?>" alt="<?php echo esc_attr($item['title'] . ' catalogue cover'); ?>" loading="eager">
					<?php endif; ?>
				</div>
			</section>

			<?php if (($s['show_groups'] ?? 'yes') === 'yes' && !empty($item['groups'])) : ?>
				<section class="subpage-section">
					<span class="ref-kicker"><?php esc_html_e('Verified PDF Product Scope', 'medexos'); ?></span>
					<h2><?php echo esc_html(sprintf(__('Product Groupings in %s', 'medexos'), $item['title'])); ?></h2>
					<div class="spec-group-grid">
						<?php foreach ($item['groups'] as $idx => $group_text) : ?>
							<?php
							$parts = explode(' — ', (string) $group_text, 2);
							$g_head = $parts[0];
							$g_body = isset($parts[1]) ? $parts[1] : $group_text;
							?>
							<article class="spec-group-card">
								<span class="spec-series-code"><?php echo esc_html(sprintf(__('Group 0%d', 'medexos'), $idx + 1)); ?></span>
								<h3><?php echo esc_html($g_head); ?></h3>
								<?php if ($g_body !== $g_head) : ?>
									<p><?php echo esc_html($g_body); ?></p>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if (($s['show_checklist'] ?? 'yes') === 'yes' && !empty($item['checklist'])) : ?>
				<section class="subpage-section">
					<span class="ref-kicker"><?php esc_html_e('Buyer & Distributor Checklist', 'medexos'); ?></span>
					<h2><?php esc_html_e('How to Prepare a Quotation Enquiry for This Range', 'medexos'); ?></h2>
					<ol class="procurement-flow">
						<?php foreach ($item['checklist'] as $idx => $step_text) : ?>
							<li class="procurement-step">
								<span class="procurement-step-num"><?php echo esc_html(sprintf('STEP 0%d', $idx + 1)); ?></span>
								<h3><?php echo esc_html(sprintf(__('Checkpoint %d', 'medexos'), $idx + 1)); ?></h3>
								<p><?php echo esc_html($step_text); ?></p>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>

			<?php if (($s['show_related_guides'] ?? 'yes') === 'yes' && !empty($item['related_guides'])) : ?>
				<section class="subpage-section">
					<span class="ref-kicker"><?php esc_html_e('Supporting Procurement Guides', 'medexos'); ?></span>
					<h2><?php esc_html_e('Helpful Pre-Order Reading', 'medexos'); ?></h2>
					<div class="spec-group-grid">
						<?php foreach ($item['related_guides'] as $guide_slug) : ?>
							<?php if (!isset($seo_reg['guides'][$guide_slug])) continue; ?>
							<?php $guide = $seo_reg['guides'][$guide_slug]; ?>
							<article class="spec-group-card">
								<span class="spec-series-code"><?php esc_html_e('Buying Guide', 'medexos'); ?></span>
								<h3><?php echo esc_html($guide[0]); ?></h3>
								<p><?php echo esc_html($guide[1]); ?></p>
								<a class="card-link" href="<?php echo esc_url(home_url('/' . $guide_slug . '/')); ?>">
									<?php esc_html_e('Read procurement guide', 'medexos'); ?>
									<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		</div>
		<?php
	}
}
