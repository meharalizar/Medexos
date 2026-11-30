<?php
/**
 * Medexos Surgical Front Page Fallback Template.
 * Uses Elementor canvas when the static homepage is built with Elementor,
 * or renders the complete Theme Options-powered homepage fallback immediately on activation.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}

if (is_page() && medexos_uses_page_builder()) {
	require get_template_directory() . '/templates/elementor-full-width.php';
	return;
}

get_header();

$asset        = get_template_directory_uri() . '/assets/';
$arrow        = medexos_arrow_icon_svg();
$whatsapp_url = medexos_whatsapp_url();
$opts         = medexos_get_theme_options();
$hero_media   = medexos_hero_image_data();
$phone_clean  = preg_replace('/[^0-9+]/', '', (string) $opts['phone']);
?>

<section class="hero" aria-label="<?php esc_attr_e('Introduction', 'medexos'); ?>">
	<div class="panel hero-copy">
		<p class="hero-kicker"><?php esc_html_e('Your partner for surgical instruments and manufacturing enquiries.', 'medexos'); ?></p>
		<h1>MEDEXOS.<span>surgical<br>instruments.</span></h1>
		<p class="hero-lead"><?php esc_html_e('Explore seven dedicated surgical instrument and veterinary orthopedic catalogues, backed by responsive specification and wholesale B2B support from Sialkot.', 'medexos'); ?></p>
		<div class="actions">
			<a class="button" href="<?php echo esc_url(medexos_page_url('who-we-are')); ?>">
				<span><?php esc_html_e('Who we are', 'medexos'); ?></span>
				<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a class="button alt" href="<?php echo esc_url(medexos_catalogue_downloads_url()); ?>">
				<span><?php echo esc_html($opts['catalogue_btn_label']); ?></span>
				<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
	<div class="panel hero-art">
		<img src="<?php echo esc_url($hero_media['url']); ?>" alt="<?php echo esc_attr($hero_media['alt']); ?>" width="1672" height="941">
	</div>
</section>

<section class="ref-intro" id="about">
	<div class="intro-visual">
		<img src="<?php echo esc_url($asset . 'manufacturing-precision.jpg'); ?>" alt="<?php esc_attr_e('Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments', 'medexos'); ?>">
	</div>
	<div>
		<span class="ref-kicker"><?php esc_html_e('What we do', 'medexos'); ?></span>
		<h2><?php esc_html_e('Our dedication is to surgical instrumentation.', 'medexos'); ?></h2>
		<p><?php esc_html_e('Medexos Surgical Enterprises supplies surgical instruments and veterinary orthopedic implants across seven dedicated catalogue lines. We work directly with clinical buyers, hospital procurement teams, and international distributors to review item codes, materials, and supply requirements.', 'medexos'); ?></p>
		<p><?php esc_html_e('From individual specialty catalogues to ongoing wholesale, bulk order, and private-label discussions, our team in Sialkot is ready to assist.', 'medexos'); ?></p>
		<div class="intro-meta" aria-label="<?php esc_attr_e('Key focus areas', 'medexos'); ?>">
			<span><?php esc_html_e('7 Specialty Catalogues', 'medexos'); ?></span>
			<span class="sep" aria-hidden="true">&middot;</span>
			<span><?php esc_html_e('Human & Veterinary Ranges', 'medexos'); ?></span>
			<span class="sep" aria-hidden="true">&middot;</span>
			<span><?php esc_html_e('Wholesale & B2B Supply', 'medexos'); ?></span>
		</div>
		<div class="actions">
			<a class="button" href="<?php echo esc_url(medexos_page_url('for-professionals')); ?>">
				<span><?php esc_html_e('For professionals', 'medexos'); ?></span>
				<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a class="button white" href="<?php echo esc_url(medexos_page_url('for-b2b-sales')); ?>">
				<span><?php esc_html_e('For B2B / Sales', 'medexos'); ?></span>
				<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>

<section class="audience" id="professionals">
	<h2><?php esc_html_e('For Professionals', 'medexos'); ?></h2>
	<div class="audience-panel">
		<div class="audience-copy">
			<div class="audience-num" aria-hidden="true">01</div>
			<h3><?php esc_html_e('Supporting the people who use our instruments.', 'medexos'); ?></h3>
			<p><?php esc_html_e('Browse our instrument ranges across orthopedic spine, ophthalmic microsurgery, plastic surgery, laryngoscopes, liposuction cannulas, retractor systems, and veterinary implants.', 'medexos'); ?></p>
			<ul class="checks">
				<li><?php esc_html_e('Seven specialty product catalogues', 'medexos'); ?></li>
				<li><?php esc_html_e('Item-code and material reference sheets', 'medexos'); ?></li>
				<li><?php esc_html_e('Direct specification support', 'medexos'); ?></li>
			</ul>
			<a class="button alt" href="<?php echo esc_url(medexos_page_url('for-professionals')); ?>">
				<span><?php esc_html_e('Learn more', 'medexos'); ?></span>
				<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
		<img src="<?php echo esc_url($asset . 'healthcare-professional.jpg'); ?>" alt="<?php esc_attr_e('Healthcare professional in clinical coat with stethoscope', 'medexos'); ?>" loading="lazy">
	</div>
</section>

<section class="audience reverse" id="business">
	<h2><?php esc_html_e('For B2B / Sales', 'medexos'); ?></h2>
	<div class="audience-panel">
		<div class="audience-copy">
			<div class="audience-num" aria-hidden="true">02</div>
			<h3><?php esc_html_e('Your partner for surgical instrument enquiries.', 'medexos'); ?></h3>
			<p><?php esc_html_e('Looking for a dependable surgical instrument manufacturer and wholesale supplier? Explore our commercial partnership model or request quotations for bulk and distributor supply.', 'medexos'); ?></p>
			<ul class="checks">
				<li><?php esc_html_e('Wholesale and distributor quotations', 'medexos'); ?></li>
				<li><?php esc_html_e('Complete specialty catalogue PDFs', 'medexos'); ?></li>
				<li><?php esc_html_e('Structured B2B & OEM enquiries', 'medexos'); ?></li>
			</ul>
			<div class="actions">
				<a class="button white" href="<?php echo esc_url(medexos_page_url('b2b-partnerships')); ?>">
					<span><?php esc_html_e('B2B Partnerships', 'medexos'); ?></span>
					<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a class="button" href="<?php echo esc_url(medexos_page_url('for-b2b-sales')); ?>">
					<span><?php esc_html_e('For B2B / Sales', 'medexos'); ?></span>
					<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
		<img src="<?php echo esc_url($asset . 'b2b-consultant.jpg'); ?>" alt="<?php esc_attr_e('Medical equipment B2B consultant in a surgical instruments showroom', 'medexos'); ?>" loading="lazy">
	</div>
</section>

<section class="portfolio" id="catalogues">
	<div class="portfolio-head">
		<div class="portfolio-head-copy">
			<span class="ref-kicker"><?php esc_html_e('Explore our portfolio', 'medexos'); ?></span>
			<h2><?php esc_html_e('Our catalogues.', 'medexos'); ?></h2>
			<p><?php esc_html_e('Open any of our seven dedicated catalogue pages to inspect verified product groupings, request the approved PDF catalogue by email, or submit a quotation request.', 'medexos'); ?></p>
		</div>
		<a class="button white" href="<?php echo esc_url(medexos_catalogue_downloads_url()); ?>">
			<span><?php echo esc_html($opts['catalogue_btn_label']); ?></span>
			<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
	<?php echo medexos_render_catalogues_grid(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</section>

<section class="ref-contact" id="contact">
	<div class="ref-contact-panel">
		<div>
			<span class="ref-kicker"><?php esc_html_e('Feel free to send us a request', 'medexos'); ?></span>
			<h2><?php esc_html_e('Have a question?', 'medexos'); ?><br><?php esc_html_e("We're here to help.", 'medexos'); ?></h2>
			<p><?php esc_html_e('Reach our team in Sialkot via WhatsApp, telephone, email, or our structured Contact & Quotation page.', 'medexos'); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e("Let's talk about your requirements.", 'medexos'); ?></h3>
			<p><?php esc_html_e('Our team assists with product specifications, approved catalogue PDF requests, and wholesale or distributor quotations.', 'medexos'); ?></p>
			<div class="actions">
				<?php if ($whatsapp_url !== '') : ?>
					<a class="button medexos-whatsapp" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer">
						<span><?php echo esc_html($opts['whatsapp_label']); ?></span>
						<?php echo medexos_whatsapp_icon_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
				<a class="button white" href="<?php echo esc_url(medexos_page_url('contact')); ?>">
					<span><?php esc_html_e('Contact & Quote', 'medexos'); ?></span>
					<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<?php if (!empty($opts['phone'])) : ?>
					<a class="button white" href="<?php echo esc_url('tel:' . $phone_clean); ?>"><?php echo esc_html($opts['phone']); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
