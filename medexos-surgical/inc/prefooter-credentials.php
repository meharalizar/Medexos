<?php
/**
 * Site-wide quality and membership strip; images are opt-in approved assets.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}

$mx_credential_file = get_template_directory() . '/assets/quality-credentials.json';
$mx_credential_items = is_readable($mx_credential_file)
	? json_decode((string) file_get_contents($mx_credential_file), true)
	: null;
if (!is_array($mx_credential_items) || !$mx_credential_items) {
	return;
}
?>
<aside class="mx-credentials" aria-labelledby="mx-credentials-heading">
	<div class="mx-credentials__inner">
		<h2 id="mx-credentials-heading"><?php esc_html_e('Quality standards and memberships', 'medexos'); ?></h2>
		<ul class="mx-credentials__grid">
			<?php foreach ($mx_credential_items as $mx_credential) :
				$mx_mark = isset($mx_credential['mark']) ? sanitize_file_name($mx_credential['mark']) : '';
				$mx_mark_path = 'assets/approved-credential-marks/' . $mx_mark;
				?>
				<li>
					<?php if ($mx_mark && is_file(get_template_directory() . '/' . $mx_mark_path)) : ?>
						<img src="<?php echo esc_url(get_template_directory_uri() . '/' . $mx_mark_path); ?>" alt="" width="104" height="48" loading="lazy" decoding="async">
					<?php endif; ?>
					<span class="mx-credentials__label"><?php echo esc_html($mx_credential['label']); ?></span>
					<?php if (!empty($mx_credential['scope'])) : ?>
						<small><?php echo esc_html($mx_credential['scope']); ?></small>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</aside>
