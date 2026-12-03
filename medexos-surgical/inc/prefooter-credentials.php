<?php
/**
 * Site-wide Quality Standards & Memberships pre-footer strip.
 *
 * Renders ONLY items explicitly marked "verified": true in
 * assets/quality-credentials.json. Unverified items are omitted cleanly
 * without displaying warning banners or pending badges on the page.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}

$mx_credential_file  = get_template_directory() . '/assets/quality-credentials.json';
$mx_credential_items = is_readable($mx_credential_file)
	? json_decode((string) file_get_contents($mx_credential_file), true)
	: null;
if (!is_array($mx_credential_items) || !$mx_credential_items) {
	return;
}

$mx_visible = array();
foreach ($mx_credential_items as $mx_credential) {
	if (is_array($mx_credential) && !empty($mx_credential['label']) && !empty($mx_credential['verified'])) {
		$mx_visible[] = $mx_credential;
	}
}
if (!$mx_visible) {
	return;
}
?>
<aside class="mx-credentials" aria-labelledby="mx-credentials-heading">
	<div class="mx-credentials__inner">
		<div class="mx-credentials__head">
			<span class="mx-credentials__kicker"><?php esc_html_e('Quality & Compliance', 'medexos'); ?></span>
			<h2 id="mx-credentials-heading"><?php esc_html_e('Quality Standards & Memberships', 'medexos'); ?></h2>
		</div>
		<ul class="mx-credentials__grid">
			<?php foreach ($mx_visible as $mx_credential) :
				$mx_approved_file  = isset($mx_credential['mark']) ? sanitize_file_name($mx_credential['mark']) : '';
				$mx_official_file  = isset($mx_credential['official_mark']) ? sanitize_file_name($mx_credential['official_mark']) : '';
				$mx_approved_rel   = $mx_approved_file !== '' ? 'assets/approved-credential-marks/' . $mx_approved_file : '';
				$mx_official_rel   = $mx_official_file !== '' ? 'assets/credential-marks/' . $mx_official_file : '';
				$mx_img_url        = '';
				$mx_is_official_ce = !empty($mx_credential['official_ce']);

				if ($mx_approved_rel !== '' && is_file(get_template_directory() . '/' . $mx_approved_rel)) {
					$mx_img_url = get_template_directory_uri() . '/' . $mx_approved_rel;
				} elseif ($mx_official_rel !== '' && is_file(get_template_directory() . '/' . $mx_official_rel)) {
					$mx_img_url = get_template_directory_uri() . '/' . $mx_official_rel;
				}
				?>
				<li class="mx-credentials__card">
					<?php if ($mx_img_url !== '') : ?>
						<div class="mx-credentials__logo-stage">
							<img
								src="<?php echo esc_url($mx_img_url); ?>"
								alt="<?php echo esc_attr($mx_credential['label']); ?>"
								class="<?php echo $mx_is_official_ce ? 'mx-credentials__img mx-credentials__img--ce' : 'mx-credentials__img'; ?>"
								loading="lazy"
								decoding="async"
							>
						</div>
					<?php endif; ?>
					<span class="mx-credentials__label"><?php echo esc_html($mx_credential['label']); ?></span>
					<?php if (!empty($mx_credential['scope'])) : ?>
						<small class="mx-credentials__scope"><?php echo esc_html($mx_credential['scope']); ?></small>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</aside>
