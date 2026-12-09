<?php
/** Displays the PDF selected by the registered catalogue-viewer page slug. */
if (!defined('ABSPATH')) {
	exit;
}

class Medexos_Widget_Catalogue_Viewer extends \Elementor\Widget_Base {
	public function get_name() {
		return 'medexos-catalogue-viewer';
	}

	public function get_title() {
		return __('Medexos Catalogue Viewer', 'medexos');
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	public function get_categories() {
		return array('medexos');
	}

	public function get_script_depends() {
		return array('medexos-catalogue-viewer');
	}

	protected function register_controls() {
		$this->start_controls_section('viewer_content', array('label' => __('PDF viewer', 'medexos')));
		$this->add_control('open_label', array(
			'label' => __('Open PDF link text', 'medexos'),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __('Open or download PDF', 'medexos'),
		));
		$this->add_responsive_control('viewer_height', array(
			'label' => __('Viewer height', 'medexos'),
			'type' => \Elementor\Controls_Manager::SLIDER,
			'size_units' => array('vh', 'px'),
			'selectors' => array('{{WRAPPER}} .mx-catalogue-pdf-pages' => 'max-height: {{SIZE}}{{UNIT}};'),
		));
		$this->end_controls_section();
	}

	protected function render() {
		$page = get_post(get_the_ID());
		$suffix = '-catalogue-viewer';
		$slug = $page && substr($page->post_name, -strlen($suffix)) === $suffix
			? substr($page->post_name, 0, -strlen($suffix)) : '';
		$catalogue = medexos_catalogues()[$slug] ?? null;
		$url = $catalogue ? medexos_core_get_approved_pdf_url($slug) : '';
		if (!$url) {
			echo '<p>' . esc_html__('This catalogue PDF is unavailable. Please contact Medexos for assistance.', 'medexos') . '</p>';
			return;
		}

		$label = $this->get_settings_for_display('open_label') ?: __('Open or download PDF', 'medexos');
		?>
		<p><a class="button" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><?php echo esc_html($label); ?></a></p>
		<section class="mx-catalogue-pdf" aria-label="<?php echo esc_attr($catalogue['title'] . ' PDF'); ?>"
			data-pdf="<?php echo esc_url($url); ?>"
			data-page-label="<?php esc_attr_e('Page', 'medexos'); ?>"
			data-error="<?php esc_attr_e('The inline preview could not load. Use the PDF link above.', 'medexos'); ?>">
			<div class="mx-catalogue-pdf-toolbar">
				<button type="button" class="button white" data-previous disabled><?php esc_html_e('Previous', 'medexos'); ?></button>
				<span role="status"><?php esc_html_e('Loading catalogue…', 'medexos'); ?></span>
				<button type="button" class="button white" data-next disabled><?php esc_html_e('Next', 'medexos'); ?></button>
			</div>
			<div class="mx-catalogue-pdf-pages" tabindex="0" aria-label="<?php esc_attr_e('PDF page preview', 'medexos'); ?>">
				<canvas hidden><?php esc_html_e('Use the PDF link above to read the catalogue.', 'medexos'); ?></canvas>
			</div>
		</section>
		<?php
	}
}
