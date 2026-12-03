<?php
/**
 * Site-wide quality and membership strip.
 *
 * Every item in assets/quality-credentials.json carries "verified": false until the
 * owner supplies supporting documentation (certificate, membership proof, permission
 * to use the mark). Unverified items are NEVER shown to the public; logged-in users
 * who can edit theme options see them with a "Pending verification" badge so the
 * layout can be reviewed. Marks (images) are opt-in files in
 * assets/approved-credential-marks/ and are only shown for verified items.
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

$mx_can_review = current_user_can('edit_theme_options');
$mx_visible    = array();
foreach ($mx_credential_items as $mx_credential) {
	if (!is_array($mx_credential) || empty($mx_credential['label'])) {
		continue;
	}
	if (!empty($mx_credential['verified']) || $mx_can_review) {
		$mx_visible[] = $mx_credential;
	}
}
if (!$mx_visible) {
	return;
}
?>
<aside class="mx-credentials" aria-labelledby="mx-credentials-heading">
	<div class="mx-credentials__inner">
		<h2 id="mx-credentials-heading"><?php esc_html_e('Quality standards and memberships', 'medexos'); ?></h2>
		<?php if ($mx_can_review) : ?>
			<p class="mx-credentials__review"><?php esc_html_e('Admin preview only: items marked "Pending verification" are hidden from visitors until "verified" is set to true in assets/quality-credentials.json.', 'medexos'); ?></p>
		<?php endif; ?>
		<ul class="mx-credentials__grid">
			<?php foreach ($mx_visible as $mx_credential) :
				$mx_verified  = !empty($mx_credential['verified']);
				$mx_mark      = isset($mx_credential['mark']) ? sanitize_file_name($mx_credential['mark']) : '';
				$mx_mark_path = 'assets/approved-credential-marks/' . $mx_mark;
				?>
				<li>
					<?php if ($mx_verified && $mx_mark && is_file(get_template_directory() . '/' . $mx_mark_path)) : ?>
						<img src="<?php echo esc_url(get_template_directory_uri() . '/' . $mx_mark_path); ?>" alt="" width="104" height="48" loading="lazy" decoding="async">
					<?php endif; ?>
					<span class="mx-credentials__label"><?php echo esc_html($mx_credential['label']); ?></span>
					<?php if (!empty($mx_credential['scope'])) : ?>
						<small><?php echo esc_html($mx_credential['scope']); ?></small>
					<?php endif; ?>
					<?php if (!$mx_verified) : ?>
						<small class="mx-credentials__pending"><?php esc_html_e('Pending verification', 'medexos'); ?></small>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</aside>
