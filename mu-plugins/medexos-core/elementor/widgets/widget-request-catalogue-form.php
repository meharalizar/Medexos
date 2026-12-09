<?php
/**
 * Custom Elementor Free Widget: Medexos Request Catalogue Form
 * Selects or inherits the current page's catalogue slug and invokes the hardened
 * server-side delivery handler. Never exposes PDF delivery URLs or SMTP/recipient
 * email settings inside the Elementor editor.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Medexos_Widget_Request_Catalogue_Form extends Widget_Base {
	public function get_name() {
		return 'medexos-request-catalogue-form';
	}

	public function get_title() {
		return __('Medexos Request Catalogue Form', 'medexos');
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_keywords() {
		return array('medexos', 'catalogue', 'request', 'form', 'pdf', 'email');
	}

	protected function register_controls() {
		$options = array('auto' => __('Auto-Inherit From Current Catalogue Page', 'medexos'));
		if (function_exists('medexos_catalogues')) {
			foreach (medexos_catalogues() as $slug => $item) {
				$options[$slug] = $item['title'];
			}
		}

		$this->start_controls_section('section_form', array(
			'label' => __('Catalogue Delivery Form', 'medexos'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		));

		$this->add_control('catalogue_slug', array(
			'label'       => __('Target Catalogue', 'medexos'),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'auto',
			'options'     => $options,
			'description' => __('Approved PDF delivery URLs and Medexos inbox addresses are managed strictly on the server under Tools -> Medexos Catalogue & SEO.', 'medexos'),
		));

		$this->add_control('show_quote_panel', array(
			'label'        => __('Show Accompanying Request Quote Card', 'medexos'),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		));

		$this->add_control('quote_panel_heading', array(
			'label'     => __('Quote Card Heading', 'medexos'),
			'type'      => Controls_Manager::TEXT,
			'default'   => __('Ready for Bulk or Distributor Pricing?', 'medexos'),
			'condition' => array('show_quote_panel' => 'yes'),
		));

		$this->add_control('quote_panel_body', array(
			'label'     => __('Quote Card Summary', 'medexos'),
			'type'      => Controls_Manager::TEXTAREA,
			'rows'      => 3,
			'default'   => __('Already have your catalogue reference codes and quantities? Skip straight to a written wholesale quotation or message our Sialkot export desk on WhatsApp.', 'medexos'),
			'condition' => array('show_quote_panel' => 'yes'),
		));

		$this->add_control('submit_label', array(
			'label' => __('Submit button', 'medexos'),
			'type' => Controls_Manager::TEXT,
			'default' => __('Email Me the Catalogue PDF', 'medexos'),
		));

		$this->add_control('form_heading', array(
			'label' => __('Form heading', 'medexos'),
			'type' => Controls_Manager::TEXT,
		));
		$this->add_control('form_intro', array(
			'label' => __('Form introduction', 'medexos'),
			'type' => Controls_Manager::TEXTAREA,
		));

		$this->end_controls_section();

		$this->start_controls_section('section_style', array(
			'label' => __('Spacing & Layout', 'medexos'),
			'tab'   => Controls_Manager::TAB_STYLE,
		));

		$this->add_responsive_control('section_margin', array(
			'label'      => __('Section Margin', 'medexos'),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array('px', 'em'),
			'selectors'  => array(
				'{{WRAPPER}} .mx-widget-catalogue-form' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		));

		$this->end_controls_section();
	}

	protected function render() {
		if (!function_exists('medexos_catalogues') || !function_exists('medexos_core_render_catalogue_shortcode')) {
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

		$show_quote = ($s['show_quote_panel'] ?? 'yes') === 'yes';
		$contact_ep = function_exists('medexos_page_url') ? medexos_page_url('contact') : home_url('/contact/');
		$quote_url  = add_query_arg(array('enquiry' => 'quote', 'catalogue' => $slug), $contact_ep);
		$wa_url     = function_exists('medexos_whatsapp_url') ? medexos_whatsapp_url() : '';
		$wa_label   = function_exists('medexos_get_option') ? (string) medexos_get_option('whatsapp_label', __('WhatsApp Enquiry', 'medexos')) : __('WhatsApp Enquiry', 'medexos');
		$arrow      = function_exists('medexos_arrow_icon_svg') ? medexos_arrow_icon_svg() : '';
		$wa_icon    = function_exists('medexos_whatsapp_icon_svg') ? medexos_whatsapp_icon_svg() : '';
		?>
		<section class="subpage-section mx-widget-catalogue-form">
			<?php if ($show_quote) : ?>
				<div class="catalogue-action-grid">
					<div class="panel content">
						<?php echo medexos_core_render_catalogue_shortcode(array('id' => $slug, 'submit_label' => $s['submit_label'] ?? '', 'form_heading' => $s['form_heading'] ?? '', 'form_intro' => $s['form_intro'] ?? '')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<aside class="quote-action-card">
						<span class="ref-kicker"><?php esc_html_e('Commercial & Wholesale Desk', 'medexos'); ?></span>
						<h3><?php echo esc_html($s['quote_panel_heading'] ?? __('Ready for Bulk or Distributor Pricing?', 'medexos')); ?></h3>
						<p><?php echo esc_html($s['quote_panel_body'] ?? ''); ?></p>
						<div class="actions">
							<a class="button alt" href="<?php echo esc_url($quote_url); ?>">
								<span><?php esc_html_e('Request a Written Quote', 'medexos'); ?></span>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php if ($wa_url !== '') : ?>
								<a class="button medexos-whatsapp" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer">
									<span><?php echo esc_html($wa_label); ?></span>
									<?php echo $wa_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					</aside>
				</div>
			<?php else : ?>
				<div class="panel content">
					<?php echo medexos_core_render_catalogue_shortcode(array('id' => $slug, 'submit_label' => $s['submit_label'] ?? '', 'form_heading' => $s['form_heading'] ?? '', 'form_intro' => $s['form_intro'] ?? '')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
