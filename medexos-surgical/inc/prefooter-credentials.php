<?php
/**
 * Site-wide Quality Standards & Memberships logo-card pre-footer strip.
 *
 * Adapted to Medexos Surgical's Doppkon-inspired navy, white, and red palette.
 * Displays official artwork (CE, SIMAP, SCCI) with unaltered colours and proportions,
 * and clean typographic standard notices (ISO 9001, ISO 13485, FDA / cGMP) without
 * fabricating generic ISO or FDA seals.
 *
 * Every item in assets/quality-credentials.json carries "verified": false until
 * supporting documentation and mark usage permission are confirmed. Unverified items
 * are hidden from public visitors; logged-in administrators (edit_theme_options) see
 * the full 6-card layout with a "Pending verification" indicator for staging review.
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
		<div class="mx-credentials__head">
			<span class="mx-credentials__kicker"><?php esc_html_e('Quality & Compliance', 'medexos'); ?></span>
			<h2 id="mx-credentials-heading"><?php esc_html_e('Quality Standards & Memberships', 'medexos'); ?></h2>
			<?php if ($mx_can_review) : ?>
				<p class="mx-credentials__review">
					<?php esc_html_e('Admin review preview: items marked "Pending verification" are hidden from public visitors until "verified" is set to true in assets/quality-credentials.json.', 'medexos'); ?>
				</p>
			<?php endif; ?>
		</div>
		<ul class="mx-credentials__grid">
			<?php foreach ($mx_visible as $mx_credential) :
				$mx_verified       = !empty($mx_credential['verified']);
				$mx_approved_file  = isset($mx_credential['mark']) ? sanitize_file_name($mx_credential['mark']) : '';
				$mx_review_file    = isset($mx_credential['review_mark']) ? sanitize_file_name($mx_credential['review_mark']) : '';
				$mx_approved_rel   = $mx_approved_file !== '' ? 'assets/approved-credential-marks/' . $mx_approved_file : '';
				$mx_review_rel     = $mx_review_file !== '' ? 'assets/credential-marks/' . $mx_review_file : '';
				$mx_img_url        = '';
				$mx_is_official_ce = !empty($mx_credential['official_ce']);

				if ($mx_approved_rel !== '' && is_file(get_template_directory() . '/' . $mx_approved_rel)) {
					$mx_img_url = get_template_directory_uri() . '/' . $mx_approved_rel;
				} elseif ($mx_review_rel !== '' && is_file(get_template_directory() . '/' . $mx_review_rel)) {
					$mx_img_url = get_template_directory_uri() . '/' . $mx_review_rel;
				}
				?>
				<li class="mx-credentials__card<?php echo $mx_verified ? '' : ' is-pending'; ?>">
					<div class="mx-credentials__logo-stage">
						<?php if ($mx_img_url !== '') : ?>
							<img
								src="<?php echo esc_url($mx_img_url); ?>"
								alt="<?php echo esc_attr($mx_credential['label']); ?>"
								class="<?php echo $mx_is_official_ce ? 'mx-credentials__img mx-credentials__img--ce' : 'mx-credentials__img'; ?>"
								loading="lazy"
								decoding="async"
							>
						<?php else : ?>
							<div class="mx-credentials__monogram" aria-hidden="true">
								<span class="mx-credentials__monogram-main"><?php echo esc_html($mx_credential['monogram'] ?? $mx_credential['label']); ?></span>
								<?php if (!empty($mx_credential['monogram_sub'])) : ?>
									<span class="mx-credentials__monogram-sub"><?php echo esc_html($mx_credential['monogram_sub']); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
					<span class="mx-credentials__label"><?php echo esc_html($mx_credential['label']); ?></span>
					<?php if (!empty($mx_credential['scope'])) : ?>
						<small class="mx-credentials__scope"><?php echo esc_html($mx_credential['scope']); ?></small>
					<?php endif; ?>
					<?php if (!$mx_verified) : ?>
						<small class="mx-credentials__pending"><?php esc_html_e('Pending verification', 'medexos'); ?></small>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</aside>
