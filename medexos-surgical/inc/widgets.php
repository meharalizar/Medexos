<?php
/**
 * Medexos Surgical — Widget Areas (Footer Columns 1–4 & Optional Catalogue Sidebar)
 * and Native WordPress Widgets (Contact Details, Social Links, Catalogue Downloads, Quick Enquiry).
 *
 * Empty widget areas are hidden automatically on the frontend.
 *
 * @package Medexos_Surgical
 * @author  Ali Zar
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Registers Footer Columns 1–4 and optional Catalogue Sidebar under Appearance -> Widgets.
 */
add_action('widgets_init', function () {
	for ($col = 1; $col <= 4; $col++) {
		register_sidebar(array(
			'name'          => sprintf(__('Footer Column %d', 'medexos'), $col),
			'id'            => 'medexos-footer-' . $col,
			'description'   => sprintf(__('Widgets placed in Footer Column %d. Empty columns are hidden automatically.', 'medexos'), $col),
			'before_widget' => '<div id="%1$s" class="mx-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<p class="footer-heading">',
			'after_title'   => '</p>',
		));
	}

	register_sidebar(array(
		'name'          => __('Catalogue Sidebar (Optional)', 'medexos'),
		'id'            => 'medexos-catalogue-sidebar',
		'description'   => __('Optional sidebar displayed alongside catalogue pages when populated. Hidden automatically when empty.', 'medexos'),
		'before_widget' => '<div id="%1$s" class="mx-sidebar-widget panel %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="mx-sidebar-heading">',
		'after_title'   => '</h3>',
	));

	register_widget('Medexos_Theme_Widget_Contact_Details');
	register_widget('Medexos_Theme_Widget_Social_Links');
	register_widget('Medexos_Theme_Widget_Catalogue_Downloads');
	register_widget('Medexos_Theme_Widget_Quick_Enquiry');
});

/**
 * Widget 1: Medexos Contact Details (inherits Theme Options by default).
 */
class Medexos_Theme_Widget_Contact_Details extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'medexos_contact_details_widget',
			__('Medexos: Contact Details', 'medexos'),
			array('description' => __('Displays verified Medexos phone, email, address, and optional opening hours from Theme Options.', 'medexos'))
		);
	}

	public function widget($args, $instance) {
		$opts         = medexos_get_theme_options();
		$title        = !empty($instance['title']) ? $instance['title'] : __('Direct Contact', 'medexos');
		$show_address = !isset($instance['show_address']) || !empty($instance['show_address']);
		$phone_clean  = preg_replace('/[^0-9+]/', '', (string) $opts['phone']);

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ($title !== '') {
			echo $args['before_title'] . esc_html($title) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		echo '<ul class="footer-links mx-widget-contact-list">';
		if (!empty($opts['email'])) {
			echo '<li><a href="' . esc_url('mailto:' . $opts['email']) . '">' . esc_html($opts['email']) . '</a></li>';
		}
		if (!empty($opts['phone'])) {
			echo '<li><a href="' . esc_url('tel:' . $phone_clean) . '">' . esc_html($opts['phone']) . '</a></li>';
		}
		if (!empty($opts['opening_hours'])) {
			echo '<li class="mx-widget-hours">' . esc_html($opts['opening_hours']) . '</li>';
		}
		echo '</ul>';

		if ($show_address && !empty($opts['address'])) {
			echo '<address class="footer-address">' . nl2br(esc_html($opts['address'])) . '</address>';
		}

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form($instance) {
		$title        = isset($instance['title']) ? (string) $instance['title'] : __('Direct Contact', 'medexos');
		$show_address = !isset($instance['show_address']) || !empty($instance['show_address']);
		?>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'medexos'); ?></label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
		</p>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr($this->get_field_name('show_address')); ?>" value="1" <?php checked($show_address); ?>>
				<?php esc_html_e('Show verified address', 'medexos'); ?>
			</label>
		</p>
		<?php
	}

	public function update($new_instance, $old_instance) {
		return array(
			'title'        => sanitize_text_field((string) ($new_instance['title'] ?? '')),
			'show_address' => !empty($new_instance['show_address']) ? 1 : 0,
		);
	}
}

/**
 * Widget 2: Medexos Social Links (Instagram & LinkedIn from Theme Options).
 */
class Medexos_Theme_Widget_Social_Links extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'medexos_social_links_widget',
			__('Medexos: Social Links', 'medexos'),
			array('description' => __('Displays the verified Medexos Instagram and LinkedIn profile icons.', 'medexos'))
		);
	}

	public function widget($args, $instance) {
		$ig    = medexos_instagram_url();
		$li    = medexos_linkedin_url();
		$title = isset($instance['title']) ? (string) $instance['title'] : __('Connect With Medexos', 'medexos');

		if ($ig === '' && $li === '') {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ($title !== '') {
			echo $args['before_title'] . esc_html($title) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		echo '<div class="footer-social">';
		if ($ig !== '') {
			echo '<a class="top-social-link" href="' . esc_url($ig) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr__('Medexos Surgical on Instagram', 'medexos') . '">';
			echo medexos_instagram_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
		}
		if ($li !== '') {
			echo '<a class="top-social-link" href="' . esc_url($li) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr__('Medexos Surgical Enterprises on LinkedIn', 'medexos') . '">';
			echo medexos_linkedin_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
		}
		echo '</div>';

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form($instance) {
		$title = isset($instance['title']) ? (string) $instance['title'] : __('Connect With Medexos', 'medexos');
		?>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'medexos'); ?></label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
		</p>
		<?php
	}

	public function update($new_instance, $old_instance) {
		return array(
			'title' => sanitize_text_field((string) ($new_instance['title'] ?? '')),
		);
	}
}

/**
 * Widget 3: Medexos Catalogue Downloads (Hub CTA + optional 7-catalogue list).
 */
class Medexos_Theme_Widget_Catalogue_Downloads extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'medexos_catalogue_downloads_widget',
			__('Medexos: Catalogue Downloads', 'medexos'),
			array('description' => __('Links buyers to the Medexos Catalogue Downloads hub and seven specialty catalogue pages.', 'medexos'))
		);
	}

	public function widget($args, $instance) {
		$title     = !empty($instance['title']) ? $instance['title'] : __('Catalogue Downloads', 'medexos');
		$show_list = !isset($instance['show_list']) || !empty($instance['show_list']);
		$hub_url   = medexos_catalogue_downloads_url();
		$hub_label = medexos_get_option('catalogue_btn_label', __('Catalogue Downloads', 'medexos'));
		$items     = medexos_items();

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ($title !== '') {
			echo $args['before_title'] . esc_html($title) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ($show_list && !empty($items)) {
			echo '<ul class="footer-links">';
			foreach ($items as $slug => $item) {
				echo '<li><a href="' . esc_url(medexos_page_url($slug)) . '">' . esc_html($item['title']) . '</a></li>';
			}
			echo '</ul>';
		}

		echo '<p style="margin-top:14px;"><a class="top-downloads-btn" href="' . esc_url($hub_url) . '">';
		echo medexos_download_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<span>' . esc_html($hub_label) . '</span></a></p>';

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form($instance) {
		$title     = isset($instance['title']) ? (string) $instance['title'] : __('Catalogue Downloads', 'medexos');
		$show_list = !isset($instance['show_list']) || !empty($instance['show_list']);
		?>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'medexos'); ?></label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
		</p>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr($this->get_field_name('show_list')); ?>" value="1" <?php checked($show_list); ?>>
				<?php esc_html_e('List all 7 specialty catalogue pages', 'medexos'); ?>
			</label>
		</p>
		<?php
	}

	public function update($new_instance, $old_instance) {
		return array(
			'title'     => sanitize_text_field((string) ($new_instance['title'] ?? '')),
			'show_list' => !empty($new_instance['show_list']) ? 1 : 0,
		);
	}
}

/**
 * Widget 4: Medexos Quick Enquiry (WhatsApp + Request Quote CTA).
 */
class Medexos_Theme_Widget_Quick_Enquiry extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'medexos_quick_enquiry_widget',
			__('Medexos: Quick Enquiry', 'medexos'),
			array('description' => __('Displays direct Request Quotation and WhatsApp Enquiry actions from Theme Options.', 'medexos'))
		);
	}

	public function widget($args, $instance) {
		$title        = !empty($instance['title']) ? $instance['title'] : __('Quick Enquiry', 'medexos');
		$summary      = !empty($instance['summary']) ? $instance['summary'] : __('Need wholesale pricing, item specifications, or bulk delivery lead times?', 'medexos');
		$whatsapp_url = medexos_whatsapp_url();
		$wa_label     = medexos_get_option('whatsapp_label', __('WhatsApp Enquiry', 'medexos'));
		$quote_url    = add_query_arg('enquiry', 'quote', medexos_page_url('contact'));

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ($title !== '') {
			echo $args['before_title'] . esc_html($title) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ($summary !== '') {
			echo '<p class="mx-widget-summary">' . esc_html($summary) . '</p>';
		}

		echo '<div class="mx-widget-actions">';
		if ($whatsapp_url !== '') {
			echo '<a class="button medexos-whatsapp" href="' . esc_url($whatsapp_url) . '" target="_blank" rel="noopener noreferrer"><span>' . esc_html($wa_label) . '</span>' . medexos_whatsapp_icon_svg() . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '<a class="button alt" href="' . esc_url($quote_url) . '"><span>' . esc_html__('Request a Quote', 'medexos') . '</span>' . medexos_arrow_icon_svg() . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form($instance) {
		$title   = isset($instance['title']) ? (string) $instance['title'] : __('Quick Enquiry', 'medexos');
		$summary = isset($instance['summary']) ? (string) $instance['summary'] : __('Need wholesale pricing, item specifications, or bulk delivery lead times?', 'medexos');
		?>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'medexos'); ?></label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('summary')); ?>"><?php esc_html_e('Short Note:', 'medexos'); ?></label>
			<textarea class="widefat" rows="3" id="<?php echo esc_attr($this->get_field_id('summary')); ?>" name="<?php echo esc_attr($this->get_field_name('summary')); ?>"><?php echo esc_textarea($summary); ?></textarea>
		</p>
		<?php
	}

	public function update($new_instance, $old_instance) {
		return array(
			'title'   => sanitize_text_field((string) ($new_instance['title'] ?? '')),
			'summary' => sanitize_textarea_field((string) ($new_instance['summary'] ?? '')),
		);
	}
}
