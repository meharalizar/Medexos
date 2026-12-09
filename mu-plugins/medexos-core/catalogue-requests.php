<?php
/**
 * Medexos Surgical Core — Hardened Catalogue Request Delivery, Contact Quote Form,
 * Legacy Migration Guards, and Admin Setup / SMTP Test Screen.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Prevent duplicate handlers/shortcodes if the older standalone plugin is still active.
 */
add_action('init', function () {
	if (function_exists('medexos_handle_request')) {
		remove_action('admin_post_nopriv_medexos_request', 'medexos_handle_request');
		remove_action('admin_post_medexos_request', 'medexos_handle_request');
	}

	remove_shortcode('medexos_catalogue');
	add_shortcode('medexos_catalogue', 'medexos_core_render_catalogue_shortcode');
	add_shortcode('medexos_contact_form', 'medexos_core_render_contact_form_shortcode');
}, 20);

/**
 * Warn administrators if legacy standalone Medexos plugins remain active alongside MU core.
 */
add_action('admin_notices', function () {
	if (!current_user_can('activate_plugins')) {
		return;
	}

	$active  = (array) get_option('active_plugins', array());
	$legacy  = array();

	foreach ($active as $plugin_file) {
		if (
			strpos($plugin_file, 'medexos-catalogue-requests') !== false ||
			strpos($plugin_file, 'medexos-seo') !== false
		) {
			$legacy[] = $plugin_file;
		}
	}

	if (empty($legacy)) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__('Medexos Surgical Core is running as a Must-Use plugin. Please deactivate the older standalone plugin(s) to avoid redundant admin menus: ', 'medexos');
	echo '<code>' . esc_html(implode(', ', $legacy)) . '</code>.';
	echo '</p></div>';
});

/**
 * Returns the configured Medexos enquiry recipient email.
 *
 * @return string
 */
function medexos_core_get_recipient_email() {
	$profile = medexos_core_business_profile();
	$saved   = sanitize_email((string) get_option('medexos_recipient', ''));
	if (is_email($saved)) {
		return $saved;
	}

	if (!empty($profile['email']) && is_email($profile['email'])) {
		return $profile['email'];
	}

	$admin_email = sanitize_email((string) get_option('admin_email', ''));
	if (is_email($admin_email)) {
		return $admin_email;
	}

	return 'info@medexossurgical.com';
}

/**
 * Generates an HMAC-signed timestamp token for lightweight form spam protection.
 *
 * @param string $context Unique form context.
 * @return string
 */
function medexos_core_make_form_token($context) {
	$ts  = (string) time();
	$sig = hash_hmac('sha256', $context . '|' . $ts, wp_salt('nonce'));
	return $ts . '.' . $sig;
}

/**
 * Verifies the HMAC-signed form token and enforces minimum human submission time.
 *
 * @param string $token   Submitted token.
 * @param string $context Expected context.
 * @return bool
 */
function medexos_core_verify_form_token($token, $context) {
	$parts = explode('.', (string) $token, 2);
	if (count($parts) !== 2 || !ctype_digit($parts[0])) {
		return false;
	}

	$ts       = (int) $parts[0];
	$expected = hash_hmac('sha256', $context . '|' . $parts[0], wp_salt('nonce'));
	if (!hash_equals($expected, $parts[1])) {
		return false;
	}

	$elapsed = time() - $ts;
	// Reject instant bot posts (< 2s) and stale tokens (> 24h).
	return $elapsed >= 2 && $elapsed <= DAY_IN_SECONDS;
}

/**
 * Computes an IP-scoped rate-limit transient key.
 *
 * @param string $bucket Rate-limit bucket name.
 * @return string
 */
function medexos_core_rate_limit_key($bucket) {
	$ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
	return 'medexos_rl_' . $bucket . '_' . substr(hash_hmac('sha256', $ip, wp_salt('nonce')), 0, 24);
}

/**
 * Strips CR/LF characters from header/subject values to prevent header injection.
 *
 * @param string $value Raw string.
 * @return string
 */
function medexos_core_clean_header_value($value) {
	return trim(str_replace(array("\r", "\n"), ' ', (string) $value));
}

/**
 * Logs a mail delivery failure without exposing private visitor details (emails).
 *
 * @param string   $context Short identifier (e.g. catalogue slug or contact).
 * @param string[] $errors  Captured wp_mail_failed error messages.
 */
function medexos_core_log_mail_failure($context, $errors = array()) {
	$clean_context = sanitize_key((string) $context);
	$sanitized     = array();
	foreach ((array) $errors as $msg) {
		$msg = preg_replace('/[^\s<>@,;:"\']+@[^\s<>@,;:"\']+/', '[redacted-email]', (string) $msg);
		$msg = trim(preg_replace('/\s+/', ' ', (string) $msg));
		if ($msg !== '') {
			$sanitized[] = substr($msg, 0, 200);
		}
	}
	$detail = !empty($sanitized) ? implode(' | ', $sanitized) : 'wp_mail() returned false';
	error_log('Medexos mail failure [' . $clean_context . ']: ' . $detail);
}

/**
 * Replaces the default "WordPress" sender name with Medexos Surgical Enterprises
 * while preserving any custom sender name configured by an SMTP plugin.
 *
 * @param string $name Current From name.
 * @return string
 */
function medexos_core_mail_from_name($name) {
	if (trim((string) $name) === '' || strcasecmp(trim((string) $name), 'WordPress') === 0) {
		$profile = medexos_core_business_profile();
		return !empty($profile['name']) ? $profile['name'] : 'Medexos Surgical Enterprises';
	}
	return $name;
}

/**
 * Renders the single-catalogue request form & cover layout: [medexos_catalogue id="..."]
 *
 * @param array<string, string> $atts Shortcode attributes.
 * @return string
 */
function medexos_core_render_catalogue_shortcode($atts) {
	$a   = shortcode_atts(array('id' => '', 'layout' => 'full', 'submit_label' => '', 'form_heading' => '', 'form_intro' => ''), $atts);
	$all = medexos_catalogues();
	$id  = sanitize_key((string) $a['id']);

	if (!isset($all[$id])) {
		return '';
	}

	$item        = $all[$id];
	$profile     = medexos_core_business_profile();
	$state       = isset($_GET['catalogue_status']) ? sanitize_key(wp_unslash($_GET['catalogue_status'])) : '';
	$quote_url   = add_query_arg(
		array(
			'enquiry'   => 'quote',
			'catalogue' => $id,
		),
		function_exists('medexos_page_url') ? medexos_page_url('contact') : home_url('/contact/')
	);
	$privacy_url = get_privacy_policy_url();
	$form_token  = medexos_core_make_form_token('catalogue_' . $id);

	ob_start();
	?>
	<div class="catalogue-layout" id="request-catalogue">
		<div>
			<div class="catalogue-cover-frame">
				<img src="<?php echo esc_url(medexos_asset_url($item['cover'])); ?>" alt="<?php echo esc_attr($item['title'] . ' catalogue cover'); ?>" loading="lazy">
			</div>
			<p><?php echo esc_html($item['description']); ?></p>
			<p class="catalogue-meta-note">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: edition pages, 2: item code prefixes */
						__('%1$s · Code series: %2$s', 'medexos'),
						$item['pages_count'],
						$item['code_series']
					)
				);
				?>
			</p>
			<div class="actions">
				<a class="button white" href="<?php echo esc_url($quote_url); ?>">
					<span><?php esc_html_e('Request Quote for This Range', 'medexos'); ?></span>
				</a>
			</div>
		</div>

		<div>
			<h2><?php echo esc_html($a['form_heading'] ?: __('Request the catalogue PDF', 'medexos')); ?></h2>
			<p><?php echo esc_html($a['form_intro'] ?: __('Submit your details and we will email a link to this catalogue’s viewer.', 'medexos')); ?></p>

			<?php if ($state === 'sent') : ?>
				<p class="notice notice-ok" role="status">
					<?php esc_html_e('Thank you. Your catalogue request was submitted and the catalogue viewer link has been emailed to you. Please check your inbox and spam folder.', 'medexos'); ?>
				</p>
			<?php elseif ($state === 'rate_limited') : ?>
				<p class="notice notice-err" role="alert">
					<?php esc_html_e('Please wait one minute before submitting another request, or contact our team directly via WhatsApp or email.', 'medexos'); ?>
				</p>
			<?php elseif ($state === 'mail_error') : ?>
				<p class="notice notice-err" role="alert">
					<?php
					echo esc_html(
						sprintf(
							/* translators: 1: email address, 2: phone number */
							__('We received your submission, but WordPress could not send the catalogue email right now. Please contact us directly at %1$s or %2$s and we will send the PDF immediately.', 'medexos'),
							$profile['email'],
							$profile['phone']
						)
					);
					?>
				</p>
			<?php elseif ($state === 'error') : ?>
				<p class="notice notice-err" role="alert">
					<?php esc_html_e('We could not validate your request. Please complete all required fields, confirm the privacy notice, and try again.', 'medexos'); ?>
				</p>
			<?php endif; ?>

			<form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
				<input type="hidden" name="action" value="medexos_core_catalogue_request">
				<input type="hidden" name="catalogue" value="<?php echo esc_attr($id); ?>">
				<input type="hidden" name="return_to" value="<?php echo esc_url(get_permalink()); ?>">
				<input type="hidden" name="medexos_ts" value="<?php echo esc_attr($form_token); ?>">
				<?php wp_nonce_field('medexos_request_' . $id, 'medexos_nonce'); ?>

				<div class="trap" aria-hidden="true">
					<label><?php esc_html_e('Website', 'medexos'); ?><input name="website" tabindex="-1" autocomplete="off"></label>
				</div>

				<label for="m-name-<?php echo esc_attr($id); ?>"><?php esc_html_e('Full Name *', 'medexos'); ?></label>
				<input id="m-name-<?php echo esc_attr($id); ?>" name="name" maxlength="100" required autocomplete="name">

				<label for="m-email-<?php echo esc_attr($id); ?>"><?php esc_html_e('Business Email *', 'medexos'); ?></label>
				<input id="m-email-<?php echo esc_attr($id); ?>" type="email" name="email" maxlength="254" required autocomplete="email">

				<label for="m-company-<?php echo esc_attr($id); ?>"><?php esc_html_e('Company / Hospital / Clinic', 'medexos'); ?></label>
				<input id="m-company-<?php echo esc_attr($id); ?>" name="company" maxlength="100" autocomplete="organization">

				<label for="m-country-<?php echo esc_attr($id); ?>"><?php esc_html_e('Country *', 'medexos'); ?></label>
				<input id="m-country-<?php echo esc_attr($id); ?>" name="country" maxlength="100" required autocomplete="country-name">

				<label for="m-message-<?php echo esc_attr($id); ?>"><?php esc_html_e('Item References, Volumes or Questions', 'medexos'); ?></label>
				<textarea id="m-message-<?php echo esc_attr($id); ?>" name="message" maxlength="2000"></textarea>

				<p>
					<label class="check">
						<input type="checkbox" name="privacy" value="1" required>
						<?php esc_html_e('I agree to the processing of my details for this catalogue request.', 'medexos'); ?>
						<?php if ($privacy_url) : ?>
							<a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy policy', 'medexos'); ?></a>
						<?php endif; ?>
					</label>
				</p>

				<div class="actions">
					<button type="submit"><?php echo esc_html($a['submit_label'] ?: __('Email Me the Catalogue PDF', 'medexos')); ?></button>
					<a class="button white" href="<?php echo esc_url($quote_url); ?>"><?php esc_html_e('Request Quote Instead', 'medexos'); ?></a>
				</div>
			</form>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Handles catalogue PDF request submissions.
 * Server-side lookup ONLY: ignores any browser-supplied URL and resolves the approved PDF
 * URL exclusively from the validated catalogue slug.
 */
function medexos_core_handle_catalogue_request() {
	$all      = medexos_catalogues();
	$id       = sanitize_key(wp_unslash($_POST['catalogue'] ?? ''));
	$fallback = home_url('/portfolio/');
	$return   = wp_validate_redirect(esc_url_raw(wp_unslash($_POST['return_to'] ?? '')), $fallback);

	$redirect_with = function ($status) use ($return) {
		$target = add_query_arg('catalogue_status', $status, $return) . '#request-catalogue';
		wp_safe_redirect($target);
		exit;
	};

	if (
		!isset($all[$id]) ||
		empty($_POST['medexos_nonce']) ||
		!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['medexos_nonce'])), 'medexos_request_' . $id) ||
		!empty($_POST['website']) ||
		empty($_POST['privacy']) ||
		!medexos_core_verify_form_token(sanitize_text_field(wp_unslash($_POST['medexos_ts'] ?? '')), 'catalogue_' . $id)
	) {
		$redirect_with('error');
	}

	$name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
	$email   = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$company = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
	$country = sanitize_text_field(wp_unslash($_POST['country'] ?? ''));
	$message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

	if ($name === '' || !is_email($email) || $country === '' || strlen($name) > 100 || strlen($message) > 2000) {
		$redirect_with('error');
	}

	$rl_key = medexos_core_rate_limit_key('cat_' . $id);
	if (get_transient($rl_key)) {
		$redirect_with('rate_limited');
	}
	set_transient($rl_key, 1, 60);

	// Resolve both destinations from the approved catalogue key.
	$viewer_url = medexos_core_catalogue_viewer_url($id);
	$pdf_url    = medexos_core_get_approved_pdf_url($id);
	$recipient = medexos_core_get_recipient_email();

	if ($viewer_url === '' || $pdf_url === '' || !is_email($recipient)) {
		delete_transient($rl_key);
		medexos_core_log_mail_failure('catalogue_' . $id, array('Missing public viewer page, approved PDF URL or valid recipient email.'));
		$redirect_with('mail_error');
	}

	$item         = $all[$id];
	$profile      = medexos_core_business_profile();
	$mail_errors  = array();
	$capture_fail = function ($wp_error) use (&$mail_errors) {
		if (is_wp_error($wp_error)) {
			$mail_errors[] = $wp_error->get_error_message();
		}
	};

	add_action('wp_mail_failed', $capture_fail);
	add_filter('wp_mail_from_name', 'medexos_core_mail_from_name');

	$clean_title = medexos_core_clean_header_value($item['title']);
	$clean_email = medexos_core_clean_header_value($email);

	// Administrator wording is plain text. The only hyperlink is generated here.
	$requester_subject = medexos_core_clean_header_value(get_option('medexos_catalogue_subject') ?: __('Your Medexos Surgical Catalogue', 'medexos')) . ': ' . $clean_title;
	$intro = get_option('medexos_catalogue_intro') ?: __('Thank you for requesting a Medexos catalogue. Use the link below to view the catalogue and open its PDF.', 'medexos');
	$link_label = get_option('medexos_catalogue_link_label') ?: __('Open catalogue viewer', 'medexos');
	$requester_body = '<p>' . sprintf(esc_html__('Hello %s,', 'medexos'), esc_html($name)) . '</p>'
		. '<p>' . nl2br(esc_html($intro)) . '</p>'
		. '<p><a href="' . esc_url($viewer_url) . '">' . esc_html($link_label . ' — ' . $item['title']) . '</a></p>'
		. '<p>' . esc_html__('For pricing or product documentation, reply to this email.', 'medexos') . '</p>';

	$requester_headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . medexos_core_clean_header_value($profile['name'] . ' <' . $recipient . '>'),
	);
	$ok_requester = wp_mail($email, $requester_subject, $requester_body, $requester_headers);

	// 2. Send separate enquiry notification to Medexos inbox.
	$admin_subject = 'Catalogue Request [' . $id . ']: ' . $clean_title;
	$admin_body    = sprintf(
		"New Medexos catalogue request received:\n\nCatalogue: %s (%s)\nCatalogue Viewer Sent: %s\n\nName: %s\nEmail: %s\nCompany: %s\nCountry: %s\n\nMessage:\n%s\n",
		$item['title'],
		$id,
		$viewer_url,
		$name,
		$email,
		$company !== '' ? $company : '(not provided)',
		$country,
		$message !== '' ? $message : '(none)'
	);
	$admin_headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . medexos_core_clean_header_value($name . ' <' . $clean_email . '>'),
	);
	$ok_admin = wp_mail($recipient, $admin_subject, $admin_body, $admin_headers);

	remove_filter('wp_mail_from_name', 'medexos_core_mail_from_name');
	remove_action('wp_mail_failed', $capture_fail);

	if (!$ok_requester || !$ok_admin || !empty($mail_errors)) {
		delete_transient($rl_key);
		$status_flags = array();
		if (!$ok_requester) {
			$status_flags[] = 'requester_failed';
		}
		if (!$ok_admin) {
			$status_flags[] = 'admin_failed';
		}
		medexos_core_log_mail_failure('catalogue_' . $id, array_merge($status_flags, $mail_errors));
		$redirect_with('mail_error');
	}

	$redirect_with('sent');
}
add_action('admin_post_nopriv_medexos_core_catalogue_request', 'medexos_core_handle_catalogue_request');
add_action('admin_post_medexos_core_catalogue_request', 'medexos_core_handle_catalogue_request');

/**
 * Renders the direct Contact & Request Quote form shortcode: [medexos_contact_form]
 * Supports pre-selection via ?enquiry=quote&catalogue=<slug>.
 *
 * @return string
 */
function medexos_core_render_contact_form_shortcode($settings = array()) {
	$settings = is_array($settings) ? $settings : array();
	$all          = medexos_catalogues();
	$profile      = medexos_core_business_profile();
	$state        = isset($_GET['contact_status']) ? sanitize_key(wp_unslash($_GET['contact_status'])) : '';
	$pre_enquiry  = isset($_GET['enquiry']) ? sanitize_key(wp_unslash($_GET['enquiry'])) : 'general';
	$pre_cat      = isset($_GET['catalogue']) ? sanitize_key(wp_unslash($_GET['catalogue'])) : '';
	$privacy_url  = get_privacy_policy_url();
	$form_token   = medexos_core_make_form_token('contact_form');

	if (!in_array($pre_enquiry, array('general', 'quote', 'distributor', 'documentation'), true)) {
		$pre_enquiry = 'general';
	}
	if (!isset($all[$pre_cat])) {
		$pre_cat = '';
	}

	ob_start();
	?>
	<div id="contact-form">
		<?php if ($state === 'sent') : ?>
			<p class="notice notice-ok" role="status">
				<?php esc_html_e('Thank you. Your enquiry has been sent to Medexos Surgical Enterprises. Our team will respond directly.', 'medexos'); ?>
			</p>
		<?php elseif ($state === 'rate_limited') : ?>
			<p class="notice notice-err" role="alert">
				<?php esc_html_e('Please wait one minute before sending another message, or reach us immediately on WhatsApp.', 'medexos'); ?>
			</p>
		<?php elseif ($state === 'mail_error') : ?>
			<p class="notice notice-err" role="alert">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: email address, 2: phone number */
						__('WordPress could not send your enquiry email right now. Please email %1$s or call/WhatsApp %2$s directly.', 'medexos'),
						$profile['email'],
						$profile['phone']
					)
				);
				?>
			</p>
		<?php elseif ($state === 'error') : ?>
			<p class="notice notice-err" role="alert">
				<?php esc_html_e('Please complete all required fields, confirm the privacy notice, and try again.', 'medexos'); ?>
			</p>
		<?php endif; ?>

		<form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
			<input type="hidden" name="action" value="medexos_core_contact_submit">
			<input type="hidden" name="return_to" value="<?php echo esc_url(get_permalink()); ?>">
			<input type="hidden" name="medexos_ts" value="<?php echo esc_attr($form_token); ?>">
			<?php wp_nonce_field('medexos_contact_submit', 'medexos_contact_nonce'); ?>

			<div class="trap" aria-hidden="true">
				<label><?php esc_html_e('Website', 'medexos'); ?><input name="website" tabindex="-1" autocomplete="off"></label>
			</div>

			<div class="form-row-two">
				<div>
					<label for="c-enquiry-type"><?php esc_html_e('Enquiry Type *', 'medexos'); ?></label>
					<select id="c-enquiry-type" name="enquiry_type" required>
						<option value="quote" <?php selected($pre_enquiry, 'quote'); ?>><?php esc_html_e('Request Quote / Bulk Order', 'medexos'); ?></option>
						<option value="distributor" <?php selected($pre_enquiry, 'distributor'); ?>><?php esc_html_e('B2B / Distributor Partnership', 'medexos'); ?></option>
						<option value="documentation" <?php selected($pre_enquiry, 'documentation'); ?>><?php esc_html_e('Quality & Product Documentation', 'medexos'); ?></option>
						<option value="general" <?php selected($pre_enquiry, 'general'); ?>><?php esc_html_e('General Product Enquiry', 'medexos'); ?></option>
					</select>
				</div>
				<div>
					<label for="c-catalogue"><?php esc_html_e('Instrument Range (Optional)', 'medexos'); ?></label>
					<select id="c-catalogue" name="catalogue">
						<option value=""><?php esc_html_e('Multiple / General Surgical Ranges', 'medexos'); ?></option>
						<?php foreach ($all as $slug => $item) : ?>
							<option value="<?php echo esc_attr($slug); ?>" <?php selected($pre_cat, $slug); ?>><?php echo esc_html($item['title']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="form-row-two">
				<div>
					<label for="c-name"><?php esc_html_e('Full Name *', 'medexos'); ?></label>
					<input id="c-name" name="name" maxlength="100" required autocomplete="name">
				</div>
				<div>
					<label for="c-email"><?php esc_html_e('Business Email *', 'medexos'); ?></label>
					<input id="c-email" type="email" name="email" maxlength="254" required autocomplete="email">
				</div>
			</div>

			<div class="form-row-two">
				<div>
					<label for="c-company"><?php esc_html_e('Company / Hospital / Clinic', 'medexos'); ?></label>
					<input id="c-company" name="company" maxlength="100" autocomplete="organization">
				</div>
				<div>
					<label for="c-country"><?php esc_html_e('Country *', 'medexos'); ?></label>
					<input id="c-country" name="country" maxlength="100" required autocomplete="country-name">
				</div>
			</div>

			<label for="c-message"><?php echo esc_html($settings['message_label'] ?? __('Catalogue References, Quantities & Requirements *', 'medexos')); ?></label>
			<textarea id="c-message" name="message" maxlength="3000" required placeholder="<?php echo esc_attr($settings['message_placeholder'] ?? __('Share item codes, quantities, target destination, or documentation needed...', 'medexos')); ?>"></textarea>

			<p>
				<label class="check">
					<input type="checkbox" name="privacy" value="1" required>
					<?php esc_html_e('I agree to the processing of my details so Medexos Surgical Enterprises can respond to this enquiry.', 'medexos'); ?>
					<?php if ($privacy_url) : ?>
						<a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy policy', 'medexos'); ?></a>
					<?php endif; ?>
				</label>
			</p>

			<button type="submit"><?php echo esc_html($settings['submit_label'] ?? __('Send Enquiry', 'medexos')); ?></button>
		</form>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Handles Contact & Request Quote form submissions.
 */
function medexos_core_handle_contact_submit() {
	$all      = medexos_catalogues();
	$fallback = home_url('/contact/');
	$return   = wp_validate_redirect(esc_url_raw(wp_unslash($_POST['return_to'] ?? '')), $fallback);

	$redirect_with = function ($status) use ($return) {
		wp_safe_redirect(add_query_arg('contact_status', $status, $return) . '#contact-form');
		exit;
	};

	if (
		empty($_POST['medexos_contact_nonce']) ||
		!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['medexos_contact_nonce'])), 'medexos_contact_submit') ||
		!empty($_POST['website']) ||
		empty($_POST['privacy']) ||
		!medexos_core_verify_form_token(sanitize_text_field(wp_unslash($_POST['medexos_ts'] ?? '')), 'contact_form')
	) {
		$redirect_with('error');
	}

	$enquiry_type = sanitize_key(wp_unslash($_POST['enquiry_type'] ?? 'general'));
	if (!in_array($enquiry_type, array('general', 'quote', 'distributor', 'documentation'), true)) {
		$enquiry_type = 'general';
	}
	$cat_slug = sanitize_key(wp_unslash($_POST['catalogue'] ?? ''));
	$name     = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
	$email    = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$company  = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
	$country  = sanitize_text_field(wp_unslash($_POST['country'] ?? ''));
	$message  = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

	if ($name === '' || strlen($name) > 100 || !is_email($email) || $country === '' || $message === '' || strlen($message) > 3000) {
		$redirect_with('error');
	}

	$rl_key = medexos_core_rate_limit_key('contact');
	if (get_transient($rl_key)) {
		$redirect_with('rate_limited');
	}
	set_transient($rl_key, 1, 60);

	$recipient = medexos_core_get_recipient_email();
	if (!is_email($recipient)) {
		delete_transient($rl_key);
		medexos_core_log_mail_failure('contact_' . $enquiry_type, array('Missing valid recipient email.'));
		$redirect_with('mail_error');
	}

	$range_label = isset($all[$cat_slug]) ? $all[$cat_slug]['title'] : 'General / Multiple Ranges';
	$subject     = 'Medexos Website Enquiry (' . strtoupper($enquiry_type) . '): ' . medexos_core_clean_header_value($range_label);
	$body        = sprintf(
		"New Medexos website enquiry:\n\nType: %s\nInstrument Range: %s\nName: %s\nEmail: %s\nCompany: %s\nCountry: %s\n\nMessage:\n%s\n",
		$enquiry_type,
		$range_label,
		$name,
		$email,
		$company !== '' ? $company : '(not provided)',
		$country,
		$message
	);
	$headers     = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . medexos_core_clean_header_value($name . ' <' . $email . '>'),
	);

	$mail_errors  = array();
	$capture_fail = function ($wp_error) use (&$mail_errors) {
		if (is_wp_error($wp_error)) {
			$mail_errors[] = $wp_error->get_error_message();
		}
	};
	add_action('wp_mail_failed', $capture_fail);
	add_filter('wp_mail_from_name', 'medexos_core_mail_from_name');

	$ok = wp_mail($recipient, $subject, $body, $headers);

	remove_filter('wp_mail_from_name', 'medexos_core_mail_from_name');
	remove_action('wp_mail_failed', $capture_fail);

	if (!$ok || !empty($mail_errors)) {
		delete_transient($rl_key);
		medexos_core_log_mail_failure('contact_' . $enquiry_type, $mail_errors);
		$redirect_with('mail_error');
	}

	$redirect_with('sent');
}
add_action('admin_post_nopriv_medexos_core_contact_submit', 'medexos_core_handle_contact_submit');
add_action('admin_post_medexos_core_contact_submit', 'medexos_core_handle_contact_submit');

/**
 * Registers the unified Medexos Catalogue & SEO Setup screen under Tools.
 */
add_action('admin_menu', function () {
	add_management_page(
		__('Medexos Catalogue & SEO', 'medexos'),
		__('Medexos Catalogue & SEO', 'medexos'),
		'manage_options',
		'medexos-setup',
		'medexos_core_render_admin_screen'
	);
});

/**
 * Renders the unified administrator screen for catalogue drafts, server-side PDF URLs,
 * SMTP self-testing, and Rank Math metadata sync.
 */
function medexos_core_render_admin_screen() {
	if (!current_user_can('manage_options')) {
		return;
	}

	$catalogues = medexos_catalogues();
	$rank_math  = defined('RANK_MATH_VERSION');

	if (isset($_POST['medexos_create_catalogue_drafts'])) {
		check_admin_referer('medexos_create_catalogue_drafts');
		$created = 0;
		$skipped = 0;
		foreach ($catalogues as $slug => $item) {
			if (get_page_by_path($slug, OBJECT, 'page')) {
				$skipped++;
				continue;
			}
			$post_id = wp_insert_post(array(
				'post_title'   => $item['title'],
				'post_name'    => $slug,
				'post_status'  => 'draft',
				'post_type'    => 'page',
				'post_content' => '[medexos_catalogue id="' . $slug . '"]',
			));
			if ($post_id && !is_wp_error($post_id)) {
				update_post_meta($post_id, '_wp_page_template', 'templates/elementor-full-width.php');
				$created++;
			}
		}
		echo '<div class="notice notice-success"><p>' . esc_html(sprintf('Catalogue page setup complete: %d created as drafts, %d existing pages preserved untouched.', $created, $skipped)) . '</p></div>';
	}

	if (isset($_POST['medexos_save_catalogue_settings'])) {
		check_admin_referer('medexos_save_catalogue_settings');
		$email = sanitize_email(wp_unslash($_POST['recipient'] ?? ''));
		if (is_email($email)) {
			update_option('medexos_recipient', $email);
		}
		foreach (array('subject', 'intro', 'link_label') as $field) {
			$value = wp_unslash($_POST['catalogue_copy'][$field] ?? '');
			update_option('medexos_catalogue_' . $field, $field === 'intro' ? sanitize_textarea_field($value) : sanitize_text_field($value));
		}
		foreach ($catalogues as $slug => $item) {
			$raw_url = trim((string) wp_unslash($_POST['url'][$slug] ?? ''));
			if ($raw_url === '') {
				delete_option('medexos_pdf_' . $slug);
			} elseif (filter_var($raw_url, FILTER_VALIDATE_URL) && in_array(wp_parse_url($raw_url, PHP_URL_SCHEME), array('https', 'http'), true) && !wp_parse_url($raw_url, PHP_URL_USER)) {
				update_option('medexos_pdf_' . $slug, esc_url_raw($raw_url));
			}
		}
		echo '<div class="notice notice-success"><p>' . esc_html__('Catalogue recipient and server-side PDF URL settings saved.', 'medexos') . '</p></div>';
	}

	if (isset($_POST['medexos_smtp_test'])) {
		check_admin_referer('medexos_smtp_test');
		$test_to  = sanitize_email(wp_unslash($_POST['smtp_test_email'] ?? medexos_core_get_recipient_email()));
		$err_msg  = '';
		$capture  = function ($wp_error) use (&$err_msg) {
			if (is_wp_error($wp_error)) {
				$err_msg = $wp_error->get_error_message();
			}
		};
		add_action('wp_mail_failed', $capture);
		$sent = is_email($test_to) && wp_mail(
			$test_to,
			'Medexos Surgical SMTP Delivery Test',
			"This is a staging SMTP verification email from Medexos Surgical Core (MU).\nSite: " . home_url('/') . "\nTimestamp (UTC): " . gmdate('Y-m-d H:i:s')
		);
		remove_action('wp_mail_failed', $capture);

		if ($sent && $err_msg === '') {
			echo '<div class="notice notice-success"><p>' . esc_html(sprintf('SMTP test email accepted by mailer for %s. Confirm receipt in inbox/spam.', $test_to)) . '</p></div>';
		} else {
			echo '<div class="notice notice-error"><p>' . esc_html('SMTP test failed: ' . ($err_msg !== '' ? $err_msg : 'wp_mail() returned false. Configure an SMTP plugin such as WP Mail SMTP or FluentSMTP.')) . '</p></div>';
		}
	}

	if (isset($_POST['medexos_seo_apply']) && function_exists('medexos_core_apply_rank_math_metadata')) {
		check_admin_referer('medexos_seo_apply');
		$overwrite = !empty($_POST['medexos_seo_overwrite']);
		$messages  = medexos_core_apply_rank_math_metadata($overwrite);
		echo '<div class="notice notice-success"><p><strong>' . esc_html__('Rank Math Metadata & Buying Guides Sync:', 'medexos') . '</strong></p><ul>';
		foreach ($messages as $msg) {
			echo '<li>' . esc_html($msg) . '</li>';
		}
		echo '</ul></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Medexos Catalogue & SEO Setup (MU Core)', 'medexos'); ?></h1>
		<p><?php esc_html_e('Manage the seven commercial catalogue pages, server-side approved PDF links, SMTP verification, and Rank Math Free metadata from one screen.', 'medexos'); ?></p>

		<hr>
		<h2><?php esc_html_e('1. Commercial Catalogue Pages', 'medexos'); ?></h2>
		<p><?php esc_html_e('Creates missing catalogue pages as Drafts with the Medexos Full Width template and [medexos_catalogue] shortcode. Existing pages are never modified.', 'medexos'); ?></p>
		<form method="post">
			<?php wp_nonce_field('medexos_create_catalogue_drafts'); ?>
			<p><button class="button button-primary" name="medexos_create_catalogue_drafts" value="1"><?php esc_html_e('Create Missing Catalogue Page Drafts', 'medexos'); ?></button></p>
		</form>

		<hr>
		<h2><?php esc_html_e('2. Server-Side Approved PDF URLs & Enquiry Recipient', 'medexos'); ?></h2>
		<p><?php esc_html_e('Catalogue requests resolve the catalogue viewer link exclusively on the server using the page catalogue slug. Browser-supplied URLs are never accepted. Leave a URL field blank to use the built-in approved Medexos PDF URL shown below.', 'medexos'); ?></p>
		<form method="post">
			<?php wp_nonce_field('medexos_save_catalogue_settings'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="medexos_recipient"><?php esc_html_e('Enquiry Recipient Email', 'medexos'); ?></label></th>
					<td><input id="medexos_recipient" class="regular-text" type="email" name="recipient" required value="<?php echo esc_attr(medexos_core_get_recipient_email()); ?>"></td>
				</tr>
				<?php foreach (array('subject' => 'Email subject prefix', 'intro' => 'Email introduction', 'link_label' => 'Viewer link label') as $field => $label) : ?>
					<tr>
						<th scope="row"><label for="mx_email_<?php echo esc_attr($field); ?>"><?php echo esc_html($label); ?></label></th>
						<td><textarea class="large-text" rows="2" id="mx_email_<?php echo esc_attr($field); ?>" name="catalogue_copy[<?php echo esc_attr($field); ?>]"><?php echo esc_textarea(get_option('medexos_catalogue_' . $field, '')); ?></textarea></td>
					</tr>
				<?php endforeach; ?>
				<?php foreach ($catalogues as $slug => $item) : ?>
					<?php $current = (string) get_option('medexos_pdf_' . $slug, ''); ?>
					<tr>
						<th scope="row"><label for="pdf_<?php echo esc_attr($slug); ?>"><?php echo esc_html($item['title']); ?></label></th>
						<td>
							<input id="pdf_<?php echo esc_attr($slug); ?>" class="large-text code" type="url" name="url[<?php echo esc_attr($slug); ?>]" value="<?php echo esc_attr($current); ?>">
							<p class="description"><?php echo esc_html(sprintf('Current PDF: %s', medexos_core_get_approved_pdf_url($slug))); ?></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<p><button class="button button-primary" name="medexos_save_catalogue_settings" value="1"><?php esc_html_e('Save Delivery Settings', 'medexos'); ?></button></p>
		</form>

		<hr>
		<h2><?php esc_html_e('3. Staging SMTP Delivery Test', 'medexos'); ?></h2>
		<p><?php esc_html_e('Verify that WordPress wp_mail() is configured with SMTP before publishing catalogue pages.', 'medexos'); ?></p>
		<form method="post">
			<?php wp_nonce_field('medexos_smtp_test'); ?>
			<p>
				<label for="smtp_test_email"><?php esc_html_e('Send test email to:', 'medexos'); ?></label>
				<input id="smtp_test_email" class="regular-text" type="email" name="smtp_test_email" required value="<?php echo esc_attr(medexos_core_get_recipient_email()); ?>">
				<button class="button" name="medexos_smtp_test" value="1"><?php esc_html_e('Send SMTP Test Email', 'medexos'); ?></button>
			</p>
		</form>

		<hr>
		<h2><?php esc_html_e('4. Rank Math Free Metadata & Supporting Buying Guides', 'medexos'); ?></h2>
		<p>
			<?php
			echo $rank_math
				? esc_html__('Rank Math SEO is active. Automatic Organization, ContactPage, and Catalogue Collection schema enrichment is enabled through Rank Math without duplicate JSON-LD output.', 'medexos')
				: esc_html__('Install and activate Rank Math SEO (Free) as your sole SEO plugin to enable metadata sync and automatic schema.', 'medexos');
			?>
		</p>
		<form method="post">
			<?php wp_nonce_field('medexos_seo_apply'); ?>
			<p>
				<label>
					<input type="checkbox" name="medexos_seo_overwrite" value="1">
					<?php esc_html_e('Overwrite existing Rank Math titles, descriptions, and focus keywords on Medexos pages', 'medexos'); ?>
				</label>
			</p>
			<p><button class="button button-primary" name="medexos_seo_apply" value="1" <?php disabled(!$rank_math); ?>><?php esc_html_e('Apply Rank Math Metadata & Sync Buying Guides', 'medexos'); ?></button></p>
		</form>
	</div>
	<?php
}
