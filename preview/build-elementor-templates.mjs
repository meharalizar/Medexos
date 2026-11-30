import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { BUSINESS, CATALOGUES, SUPPORTING_GUIDES } from './catalogues-data.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');
const outDir = path.join(rootDir, 'elementor-templates');

const ASSET_BASE = '/wp-content/themes/medexos-surgical/assets/';
const COVER_BASE = '/wp-content/mu-plugins/medexos-core/assets/covers/';
const WHATSAPP_URL = BUSINESS.whatsappUrl;

const COLORS = {
	navy: '#07466b',
	navyDark: '#053350',
	navyDeep: '#062c48',
	crimson: '#a3192a',
	ink: '#1e2c3a',
	muted: '#4b5c6e',
	white: '#ffffff',
	softBlue: '#dfeaf7',
	tint: '#f3f7fc',
	border: 'rgba(7, 70, 107, 0.10)',
	borderStrong: 'rgba(7, 70, 107, 0.18)',
	reviewBg: '#fdf8ee',
	reviewBorder: '#d9b66b',
	reviewInk: '#5a4212',
};

function makeIdFactory(prefix) {
	let n = 0;
	return () => {
		n += 1;
		return `${prefix}${String(n).padStart(4, '0')}`;
	};
}

function px(size) {
	return { unit: 'px', size, sizes: [] };
}

function pct(size) {
	return { unit: '%', size, sizes: [] };
}

function em(size) {
	return { unit: 'em', size, sizes: [] };
}

function box(top, right, bottom, left, unit = 'px') {
	const linked = top === right && right === bottom && bottom === left;
	return {
		unit,
		top: String(top),
		right: String(right),
		bottom: String(bottom),
		left: String(left),
		isLinked: linked,
	};
}

function gap(col, row = col) {
	return { column: String(col), row: String(row), isLinked: col === row, unit: 'px' };
}

function container(id, settings, elements = [], isInner = false) {
	return { id, elType: 'container', isInner, settings, elements };
}

function widget(id, widgetType, settings) {
	return { id, elType: 'widget', widgetType, settings, elements: [] };
}

function sectionBox(id, extraSettings, elements) {
	return container(
		id,
		{
			content_width: 'boxed',
			boxed_width: px(1370),
			padding: box(36, 16, 36, 16),
			padding_tablet: box(28, 16, 28, 16),
			padding_mobile: box(22, 12, 22, 12),
			...extraSettings,
		},
		elements,
		false
	);
}

function cardPanel(id, extraSettings, elements) {
	return container(
		id,
		{
			content_width: 'full',
			flex_direction: 'column',
			flex_gap: gap(14),
			background_background: 'classic',
			background_color: COLORS.white,
			border_border: 'solid',
			border_width: box(1, 1, 1, 1),
			border_color: COLORS.border,
			border_radius: box(6, 6, 6, 6),
			padding: box(32, 28, 32, 28),
			padding_mobile: box(22, 18, 22, 18),
			...extraSettings,
		},
		elements,
		true
	);
}

function kickerWidget(id, text, color = COLORS.navy) {
	return widget(id, 'heading', {
		title: text,
		header_size: 'p',
		title_color: color,
		typography_typography: 'custom',
		typography_font_family: 'Plus Jakarta Sans',
		typography_font_size: px(15),
		typography_font_weight: '600',
	});
}

function headingWidget(id, title, tag = 'h2', size = 44, extra = {}) {
	return widget(id, 'heading', {
		title,
		header_size: tag,
		title_color: tag === 'h1' ? COLORS.navy : COLORS.ink,
		typography_typography: 'custom',
		typography_font_family: 'Plus Jakarta Sans',
		typography_font_size: px(size),
		typography_font_size_tablet: px(Math.max(24, Math.round(size * 0.78))),
		typography_font_size_mobile: px(Math.max(20, Math.round(size * 0.66))),
		typography_font_weight: '700',
		typography_line_height: em(tag === 'h1' ? 1.12 : 1.22),
		typography_letter_spacing: px(size >= 36 ? -1.1 : -0.35),
		...extra,
	});
}

function textWidget(id, html, extra = {}) {
	return widget(id, 'text-editor', {
		editor: html,
		text_color: COLORS.muted,
		typography_typography: 'custom',
		typography_font_family: 'DM Sans',
		typography_font_size: px(16),
		typography_line_height: em(1.66),
		...extra,
	});
}

function buttonWidget(id, text, url, variant = 'primary', opts = {}) {
	const isExternal = opts.external ? 'on' : '';
	const icon =
		opts.icon === 'whatsapp'
			? { value: 'fab fa-whatsapp', library: 'fa-brands' }
			: opts.icon === 'none'
				? { value: '', library: '' }
				: { value: 'fas fa-arrow-right', library: 'fa-solid' };

	const palettes = {
		primary: {
			background_color: COLORS.navy,
			button_text_color: COLORS.white,
			button_background_hover_color: COLORS.navyDark,
			hover_color: COLORS.white,
		},
		soft: {
			background_color: COLORS.tint,
			button_text_color: COLORS.navy,
			button_background_hover_color: COLORS.softBlue,
			hover_color: COLORS.navyDark,
			border_border: 'solid',
			border_width: box(1, 1, 1, 1),
			border_color: COLORS.borderStrong,
		},
		white: {
			background_color: COLORS.white,
			button_text_color: COLORS.navy,
			button_background_hover_color: COLORS.tint,
			hover_color: COLORS.navyDark,
			border_border: 'solid',
			border_width: box(1, 1, 1, 1),
			border_color: COLORS.borderStrong,
		},
	};

	return widget(id, 'button', {
		text,
		link: { url, is_external: isExternal, nofollow: isExternal },
		selected_icon: icon,
		icon_align: 'right',
		icon_indent: px(8),
		border_radius: box(40, 40, 40, 40),
		text_padding: box(14, 24, 14, 24),
		typography_typography: 'custom',
		typography_font_family: 'Plus Jakarta Sans',
		typography_font_size: px(15),
		typography_font_weight: '600',
		...palettes[variant],
		...(opts.extra || {}),
	});
}

function buttonRow(id, buttons) {
	return container(
		id,
		{
			content_width: 'full',
			flex_direction: 'row',
			flex_wrap: 'wrap',
			flex_gap: gap(12),
			padding: box(8, 0, 0, 0),
		},
		buttons,
		true
	);
}

function imageWidget(id, urlOrFile, alt, opts = {}) {
	const url = urlOrFile.startsWith('/') ? urlOrFile : `${ASSET_BASE}${urlOrFile}`;
	const settings = {
		image: { url, id: '', alt },
		image_size: 'full',
		width: pct(100),
		height: px(opts.height || 460),
		height_tablet: px(opts.heightTablet || 340),
		height_mobile: px(opts.heightMobile || 270),
		'object-fit': opts.fit || 'cover',
		image_border_radius: box(6, 6, 6, 6),
	};

	if (opts.position) {
		settings['object-position'] = opts.position;
	}

	if (opts.portrait) {
		settings._css_classes = 'mx-portrait-media';
	}

	return widget(id, 'image', settings);
}

function iconListWidget(id, items, idPrefix, textColor = COLORS.navy, iconColor = COLORS.navy) {
	return widget(id, 'icon-list', {
		icon_list: items.map((text, idx) => ({
			_id: `${idPrefix}${idx + 1}`,
			text,
			selected_icon: { value: 'fas fa-check-circle', library: 'fa-solid' },
		})),
		space_between: px(12),
		icon_color: iconColor,
		icon_size: px(20),
		text_color: textColor,
		text_indent: px(10),
		icon_typography_typography: 'custom',
		icon_typography_font_family: 'Plus Jakarta Sans',
		icon_typography_font_size: px(15),
		icon_typography_font_weight: '600',
	});
}

function reviewNoticeBox(nextId, title, htmlBody) {
	return container(
		nextId(),
		{
			content_width: 'full',
			flex_direction: 'column',
			flex_gap: gap(8),
			background_background: 'classic',
			background_color: COLORS.reviewBg,
			border_border: 'solid',
			border_width: box(1, 1, 1, 1),
			border_color: COLORS.reviewBorder,
			border_radius: box(6, 6, 6, 6),
			padding: box(22, 26, 22, 26),
		},
		[
			headingWidget(nextId(), title, 'h3', 18, { title_color: COLORS.reviewInk }),
			textWidget(nextId(), htmlBody, { text_color: COLORS.reviewInk }),
		],
		true
	);
}

function subpageHero(nextId, { kicker, title, lead, buttons = [], image = null }) {
	const copyCol = container(
		nextId(),
		{
			content_width: 'full',
			width: pct(image ? 58 : 100),
			width_tablet: pct(100),
			width_mobile: pct(100),
			flex_direction: 'column',
			flex_gap: gap(14),
			padding: box(0, 0, 0, 0),
		},
		[
			kickerWidget(nextId(), kicker),
			headingWidget(nextId(), title, 'h1', 48),
			textWidget(nextId(), `<p>${lead}</p>`, { typography_font_size: px(17) }),
			...(buttons.length ? [buttonRow(nextId(), buttons)] : []),
		],
		true
	);

	const children = [copyCol];
	if (image) {
		children.push(
			container(
				nextId(),
				{
					content_width: 'full',
					width: pct(42),
					width_tablet: pct(100),
					width_mobile: pct(100),
					padding: box(0, 0, 0, 0),
				},
				[
					imageWidget(nextId(), image.file, image.alt, {
						height: image.height || 360,
						heightTablet: 340,
						heightMobile: image.portrait ? 310 : 270,
						fit: image.fit || 'cover',
						position: image.position,
						portrait: Boolean(image.portrait),
					}),
				],
				true
			)
		);
	}

	return sectionBox(nextId(), { padding: box(0, 16, 28, 16), padding_mobile: box(0, 12, 20, 12) }, [
		container(
			nextId(),
			{
				content_width: 'full',
				flex_direction: 'row',
				flex_direction_tablet: 'column',
				flex_direction_mobile: 'column',
				flex_align_items: 'center',
				flex_gap: gap(48, 28),
				background_background: 'classic',
				background_color: COLORS.white,
				border_border: 'solid',
				border_width: box(1, 1, 1, 1),
				border_color: COLORS.border,
				border_radius: box(6, 6, 6, 6),
				padding: box(52, 56, 52, 56),
				padding_tablet: box(36, 28, 36, 28),
				padding_mobile: box(26, 20, 26, 20),
				css_classes: 'mx-hero-pattern',
			},
			children,
			true
		),
	]);
}

function contactCtaBand(
	nextId,
	heading = "Have a question? We're here to help.",
	copy = 'Reach our Sialkot team via WhatsApp, telephone, email, or our structured Contact & Quotation page for catalogues, specifications, and B2B pricing.'
) {
	return sectionBox(nextId(), { padding: box(16, 16, 68, 16), padding_mobile: box(12, 12, 44, 12) }, [
		container(
			nextId(),
			{
				content_width: 'full',
				flex_direction: 'row',
				flex_direction_tablet: 'column',
				flex_direction_mobile: 'column',
				flex_align_items: 'center',
				flex_gap: gap(52, 26),
				background_background: 'classic',
				background_color: COLORS.white,
				border_border: 'solid',
				border_width: box(1, 1, 1, 1),
				border_color: COLORS.border,
				border_radius: box(6, 6, 6, 6),
				padding: box(52, 56, 52, 56),
				padding_tablet: box(36, 28, 36, 28),
				padding_mobile: box(26, 20, 26, 20),
			},
			[
				container(
					nextId(),
					{
						content_width: 'full',
						width: pct(48),
						width_tablet: pct(100),
						width_mobile: pct(100),
						flex_direction: 'column',
						flex_gap: gap(12),
						padding: box(0, 0, 0, 0),
					},
					[kickerWidget(nextId(), 'Direct enquiry'), headingWidget(nextId(), heading, 'h2', 38)],
					true
				),
				container(
					nextId(),
					{
						content_width: 'full',
						width: pct(52),
						width_tablet: pct(100),
						width_mobile: pct(100),
						flex_direction: 'column',
						flex_gap: gap(14),
						padding: box(0, 0, 0, 0),
					},
					[
						textWidget(nextId(), `<p>${copy}</p>`),
						buttonRow(nextId(), [
							buttonWidget(nextId(), 'WhatsApp Enquiry', WHATSAPP_URL, 'primary', { external: true, icon: 'whatsapp' }),
							buttonWidget(nextId(), 'Contact & Quote', '/contact/', 'white'),
							buttonWidget(nextId(), BUSINESS.phone, BUSINESS.phoneHref, 'white', { icon: 'none' }),
						]),
					],
					true
				),
			],
			true
		),
	]);
}

function wrapTemplate(title, content) {
	return {
		title,
		type: 'page',
		version: '0.4',
		page_settings: {
			template: 'templates/elementor-full-width.php',
			hide_title: 'yes',
		},
		content,
	};
}

// =========================================================================
// 1. HOME
// =========================================================================
function buildHomeTemplate() {
	const id = makeIdFactory('mxhm');
	return wrapTemplate('Medexos Surgical — Home', [
		// 1. Split Hero (medexos-homepage-hero-clean.png, 1672x941 landscape)
		sectionBox(
			id(),
			{
				flex_direction: 'row',
				flex_direction_tablet: 'column',
				flex_direction_mobile: 'column',
				flex_align_items: 'stretch',
				flex_gap: gap(24),
				padding: box(0, 16, 0, 16),
				padding_mobile: box(0, 12, 0, 12),
			},
			[
				container(
					id(),
					{
						content_width: 'full',
						width: pct(46),
						width_tablet: pct(100),
						width_mobile: pct(100),
						min_height: px(540),
						min_height_tablet: px(0),
						flex_direction: 'column',
						flex_justify_content: 'center',
						flex_gap: gap(16),
						background_background: 'classic',
						background_color: COLORS.white,
						border_border: 'solid',
						border_width: box(1, 1, 1, 1),
						border_color: COLORS.border,
						border_radius: box(6, 6, 6, 6),
						padding: box(60, 56, 60, 56),
						padding_tablet: box(40, 32, 40, 32),
						padding_mobile: box(28, 20, 28, 20),
						css_classes: 'mx-hero-pattern',
					},
					[
						kickerWidget(id(), 'Your partner for surgical instruments and manufacturing enquiries.'),
						headingWidget(id(), 'MEDEXOS.', 'h1', 68, {
							typography_line_height: em(1.04),
							typography_letter_spacing: px(-2),
							_margin: box(4, 0, -10, 0),
						}),
						headingWidget(id(), 'surgical instruments.', 'p', 60, {
							title_color: COLORS.ink,
							typography_font_weight: '600',
							typography_line_height: em(1.08),
							typography_letter_spacing: px(-1.8),
						}),
						textWidget(
							id(),
							'<p>Explore seven dedicated surgical instrument and veterinary orthopedic catalogues, backed by responsive specification and wholesale B2B support from Sialkot.</p>',
							{ typography_font_size: px(17) }
						),
						buttonRow(id(), [
							buttonWidget(id(), 'Who we are', '/who-we-are/', 'primary'),
							buttonWidget(id(), 'Catalogue downloads', '/portfolio/', 'soft'),
						]),
					],
					true
				),
				container(
					id(),
					{
						content_width: 'full',
						width: pct(54),
						width_tablet: pct(100),
						width_mobile: pct(100),
						min_height: px(540),
						min_height_tablet: px(0),
						flex_direction: 'column',
						flex_justify_content: 'center',
						flex_align_items: 'stretch',
						background_background: 'classic',
						background_color: COLORS.white,
						border_border: 'solid',
						border_width: box(1, 1, 1, 1),
						border_color: COLORS.border,
						border_radius: box(6, 6, 6, 6),
						overflow: 'hidden',
						padding: box(0, 0, 0, 0),
						css_classes: 'mx-hero-clean-media',
					},
					[
						imageWidget(
							id(),
							'medexos-homepage-hero-clean.png',
							'Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings',
							{
								height: 540,
								heightTablet: 420,
								heightMobile: 240,
								fit: 'cover',
								position: '56% center',
							}
						),
					],
					true
				),
			]
		),

		// 2. Manufacturing Intro
		sectionBox(
			id(),
			{
				_element_id: 'about',
				flex_direction: 'row',
				flex_direction_tablet: 'column',
				flex_direction_mobile: 'column',
				flex_align_items: 'center',
				flex_gap: gap(72, 36),
				padding: box(88, 16, 88, 16),
				padding_tablet: box(56, 16, 52, 16),
				padding_mobile: box(44, 12, 40, 12),
			},
			[
				container(
					id(),
					{
						content_width: 'full',
						width: pct(47),
						width_tablet: pct(100),
						width_mobile: pct(100),
						padding: box(0, 0, 0, 0),
					},
					[
						imageWidget(
							id(),
							'manufacturing-precision.jpg',
							'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
							{ height: 540, heightTablet: 380, heightMobile: 320, fit: 'cover', position: 'center center' }
						),
					],
					true
				),
				container(
					id(),
					{
						content_width: 'full',
						width: pct(53),
						width_tablet: pct(100),
						width_mobile: pct(100),
						flex_direction: 'column',
						flex_gap: gap(16),
						padding: box(0, 0, 0, 0),
					},
					[
						kickerWidget(id(), 'What we do'),
						headingWidget(id(), 'Our dedication is to surgical instrumentation.', 'h2', 46),
						textWidget(
							id(),
							'<p>Medexos Surgical Enterprises supplies surgical instruments and veterinary orthopedic implants across seven dedicated catalogue lines. We work closely with clinical buyers, hospital procurement teams, and international distributors to verify item codes, materials, and supply requirements.</p><p>From individual specialty catalogues to ongoing wholesale, bulk order, and private-label discussions, our team in Sialkot is ready to assist.</p>'
						),
						textWidget(
							id(),
							'<p><strong>7 Specialty Catalogues &middot; Human &amp; Veterinary Ranges &middot; Wholesale &amp; B2B Supply</strong></p>',
							{
								text_color: COLORS.navy,
								typography_font_family: 'Plus Jakarta Sans',
								typography_font_size: px(14),
								_border_border: 'solid',
								_border_width: box(1, 0, 0, 0),
								_border_color: COLORS.borderStrong,
								_padding: box(16, 0, 0, 0),
							}
						),
						buttonRow(id(), [
							buttonWidget(id(), 'For professionals', '/for-professionals/', 'primary'),
							buttonWidget(id(), 'For B2B / Sales', '/for-b2b-sales/', 'white'),
						]),
					],
					true
				),
			]
		),

		// 3. For Professionals
		sectionBox(
			id(),
			{
				_element_id: 'professionals',
				flex_direction: 'column',
				flex_gap: gap(28),
				padding: box(24, 16, 88, 16),
				padding_tablet: box(20, 16, 56, 16),
			},
			[
				headingWidget(id(), 'For Professionals', 'h2', 46, { title_color: COLORS.navy }),
				container(
					id(),
					{
						content_width: 'full',
						flex_direction: 'row',
						flex_direction_tablet: 'column',
						flex_direction_mobile: 'column',
						flex_align_items: 'center',
						flex_gap: gap(64, 32),
						background_background: 'classic',
						background_color: COLORS.white,
						border_border: 'solid',
						border_width: box(1, 1, 1, 1),
						border_color: COLORS.border,
						border_radius: box(6, 6, 6, 6),
						padding: box(56, 64, 56, 64),
						padding_tablet: box(36, 28, 36, 28),
						padding_mobile: box(26, 20, 26, 20),
					},
					[
						container(
							id(),
							{
								content_width: 'full',
								width: pct(54),
								width_tablet: pct(100),
								width_mobile: pct(100),
								flex_direction: 'column',
								flex_gap: gap(16),
								padding: box(0, 0, 0, 0),
							},
							[
								headingWidget(id(), '01', 'p', 60, { title_color: '#d4e3f4', typography_line_height: em(1) }),
								headingWidget(id(), 'Supporting the people who use our instruments.', 'h3', 25),
								textWidget(
									id(),
									'<p>Browse our instrument ranges across orthopedic spine, ophthalmic microsurgery, plastic surgery, laryngoscopes, liposuction cannulas, retractor systems, and veterinary orthopedic implants.</p>'
								),
								iconListWidget(
									id(),
									['Seven specialty product catalogues', 'Item-code and material reference sheets', 'Direct specification support'],
									'hmpl'
								),
								buttonRow(id(), [buttonWidget(id(), 'Learn more', '/for-professionals/', 'soft')]),
							],
							true
						),
						container(
							id(),
							{
								content_width: 'full',
								width: pct(44),
								width_tablet: pct(100),
								width_mobile: pct(100),
								padding: box(0, 0, 0, 0),
								css_classes: 'mx-overlap-media',
							},
							[
								imageWidget(id(), 'healthcare-professional.jpg', 'Healthcare professional in clinical coat with stethoscope', {
									height: 500,
									heightTablet: 360,
									heightMobile: 320,
									fit: 'cover',
									position: 'top center',
									portrait: true,
								}),
							],
							true
						),
					],
					true
				),
			]
		),

		// 4. For B2B / Sales
		sectionBox(
			id(),
			{
				_element_id: 'business',
				flex_direction: 'column',
				flex_gap: gap(28),
				padding: box(24, 16, 88, 16),
				padding_tablet: box(20, 16, 56, 16),
			},
			[
				headingWidget(id(), 'For B2B / Sales', 'h2', 46, {
					title_color: COLORS.navy,
					align: 'right',
					align_tablet: 'left',
					align_mobile: 'left',
				}),
				container(
					id(),
					{
						content_width: 'full',
						flex_direction: 'row',
						flex_direction_tablet: 'column-reverse',
						flex_direction_mobile: 'column-reverse',
						flex_align_items: 'center',
						flex_gap: gap(64, 32),
						background_background: 'classic',
						background_color: COLORS.softBlue,
						border_border: 'solid',
						border_width: box(1, 1, 1, 1),
						border_color: COLORS.borderStrong,
						border_radius: box(6, 6, 6, 6),
						padding: box(56, 64, 56, 64),
						padding_tablet: box(36, 28, 36, 28),
						padding_mobile: box(26, 20, 26, 20),
					},
					[
						container(
							id(),
							{
								content_width: 'full',
								width: pct(44),
								width_tablet: pct(100),
								width_mobile: pct(100),
								padding: box(0, 0, 0, 0),
								css_classes: 'mx-overlap-media',
							},
							[
								imageWidget(id(), 'b2b-consultant.jpg', 'Medical equipment B2B consultant in a surgical instruments showroom', {
									height: 500,
									heightTablet: 360,
									heightMobile: 320,
									fit: 'cover',
									position: 'top center',
									portrait: true,
								}),
							],
							true
						),
						container(
							id(),
							{
								content_width: 'full',
								width: pct(54),
								width_tablet: pct(100),
								width_mobile: pct(100),
								flex_direction: 'column',
								flex_gap: gap(16),
								padding: box(0, 0, 0, 0),
							},
							[
								headingWidget(id(), '02', 'p', 60, { title_color: COLORS.white, typography_line_height: em(1) }),
								headingWidget(id(), 'Your partner for surgical instrument enquiries.', 'h3', 25),
								textWidget(
									id(),
									'<p>Looking for a dependable surgical instrument manufacturer and wholesale supplier? Explore our commercial partnership model or request quotations for bulk and distributor supply.</p>'
								),
								iconListWidget(
									id(),
									['Wholesale and distributor quotations', 'Complete specialty catalogue PDFs', 'Structured B2B & OEM enquiries'],
									'hmbl'
								),
								buttonRow(id(), [
									buttonWidget(id(), 'B2B Partnerships', '/b2b-partnerships/', 'white'),
									buttonWidget(id(), 'For B2B / Sales', '/for-b2b-sales/', 'primary'),
								]),
							],
							true
						),
					],
					true
				),
			]
		),

		// 5. Our Catalogues
		sectionBox(
			id(),
			{
				_element_id: 'catalogues',
				flex_direction: 'column',
				flex_gap: gap(14),
				padding: box(24, 16, 88, 16),
				padding_tablet: box(20, 16, 56, 16),
			},
			[
				kickerWidget(id(), 'Explore our portfolio'),
				headingWidget(id(), 'Our catalogues.', 'h2', 46),
				textWidget(
					id(),
					'<p>Open any of our seven dedicated catalogue pages to inspect verified product groupings, request the approved PDF catalogue by email, or submit a quotation request.</p>'
				),
				buttonRow(id(), [buttonWidget(id(), 'Catalogue downloads', '/portfolio/', 'white')]),
				widget(id(), 'shortcode', { shortcode: '[medexos_catalogues]' }),
			]
		),

		// 6. Contact
		contactCtaBand(id),
	]);
}

// =========================================================================
// 2. ABOUT MEDEXOS (DOPPKON /en/who-we-are/ structure)
// =========================================================================
function buildAboutTemplate() {
	const id = makeIdFactory('mxab');
	return wrapTemplate('Medexos Surgical — About Medexos', [
		subpageHero(id, {
			kicker: 'Who we are',
			title: 'Medexos Surgical Enterprises.',
			lead: 'Based in Sialkot, Pakistan, Medexos Surgical Enterprises supplies precision surgical instruments and veterinary orthopedic implants across seven specialized product catalogues — built around transparent communication, item-level documentation, and reliable B2B collaboration.',
			buttons: [
				buttonWidget(id(), 'Catalogue downloads', '/portfolio/', 'primary'),
				buttonWidget(id(), 'Quality practices', '/quality/', 'white'),
			],
			image: {
				file: 'manufacturing-precision.jpg',
				alt: 'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
				fit: 'cover',
				position: 'center center',
			},
		}),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(20), padding: box(44, 16, 40, 16) }, [
			kickerWidget(id(), 'Three core principles'),
			headingWidget(id(), 'How we approach surgical instrumentation and buyer support.', 'h2', 38),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(22),
					padding: box(10, 0, 0, 0),
				},
				[
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '01', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Seven Focused Specialties', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Dedicated product catalogues spanning Orthopedic Spinal, Titanium Ophthalmic, Laryngoscopes, Liposuction Cannulas, Plastic Surgery, Retractor Systems, and Veterinary Orthopedic Implants.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '02', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Specification-First Quoting', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Every enquiry is reviewed against verified item codes, material grades (such as AISI 304 stainless steel, titanium, and Tungsten Carbide inserts), and buyer documentation needs.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '03', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Direct Sialkot Access', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Direct communication with our office at Head Marala Road, Kotli Loharan, Sialkot via email, telephone, and WhatsApp — no intermediary delays.</p>'
						),
					]),
				],
				true
			),
		]),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(16, 16, 44, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_align_items: 'center',
					flex_gap: gap(48, 28),
					background_background: 'classic',
					background_color: COLORS.softBlue,
					border_border: 'solid',
					border_width: box(1, 1, 1, 1),
					border_color: COLORS.borderStrong,
					border_radius: box(6, 6, 6, 6),
					padding: box(48, 52, 48, 52),
					padding_mobile: box(26, 20, 26, 20),
				},
				[
					container(
						id(),
						{
							content_width: 'full',
							width: pct(55),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_gap: gap(14),
							padding: box(0, 0, 0, 0),
						},
						[
							kickerWidget(id(), 'Capabilities & commercial scope'),
							headingWidget(id(), 'Built for both clinical teams and international distributors.', 'h2', 34),
							iconListWidget(
								id(),
								[
									'Seven structured PDF catalogues with exact item-code reference tables',
									'Bulk wholesale, distributor onboarding, and private-label enquiries',
									'Item-specific product documentation and compatibility verification',
									'Human healthcare and small-animal veterinary orthopedic ranges',
								],
								'abcl'
							),
							buttonRow(id(), [
								buttonWidget(id(), 'For Professionals', '/for-professionals/', 'primary'),
								buttonWidget(id(), 'For B2B / Sales', '/for-b2b-sales/', 'white'),
							]),
						],
						true
					),
					container(
						id(),
						{
							content_width: 'full',
							width: pct(45),
							width_tablet: pct(100),
							width_mobile: pct(100),
							padding: box(0, 0, 0, 0),
						},
						[
							imageWidget(id(), 'surgical-instruments-blueprint.jpg', 'Technical engineering blueprint of Medexos surgical instruments', {
								height: 380,
								fit: 'contain',
							}),
						],
						true
					),
				],
				true
			),
		]),
		contactCtaBand(
			id,
			'Want to discuss our capabilities or request catalogues?',
			'Reach Medexos Surgical Enterprises in Sialkot directly to review our instrument ranges or initiate a trade discussion.'
		),
	]);
}

// =========================================================================
// 3. FOR PROFESSIONALS (DOPPKON /en/for-professionals/ structure)
// =========================================================================
function buildProfessionalsTemplate() {
	const id = makeIdFactory('mxpr');
	return wrapTemplate('Medexos Surgical — For Professionals', [
		subpageHero(id, {
			kicker: 'For Healthcare & Veterinary Professionals',
			title: 'Instruments built around clinical requirements.',
			lead: 'Explore seven specialty surgical catalogues covering human healthcare and veterinary orthopedic procedures, review exact item dimensions and edge grades, and request specification details directly from Medexos.',
			buttons: [
				buttonWidget(id(), 'Catalogue downloads', '/portfolio/', 'primary'),
				buttonWidget(id(), 'Request product info', '/contact/?enquiry=specification', 'white'),
			],
			image: {
				file: 'healthcare-professional.jpg',
				alt: 'Healthcare professional in clinical coat with stethoscope',
				fit: 'cover',
				position: 'top center',
				portrait: true,
			},
		}),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(44, 16, 40, 16) }, [
			kickerWidget(id(), 'Clinical enquiry workflow'),
			headingWidget(id(), 'Four clear steps from specialty selection to instrument delivery.', 'h2', 38),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(20),
					padding: box(10, 0, 0, 0),
				},
				[
					cardPanel(id(), { width: pct(25), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '01', 'p', 26, { title_color: COLORS.crimson }),
						headingWidget(id(), 'Select Specialty', 'h3', 19, { title_color: COLORS.navy }),
						textWidget(id(), '<p>Open the matching catalogue page for orthopedic spine, ophthalmic, airway, aesthetic, retractor, or veterinary sets.</p>'),
					]),
					cardPanel(id(), { width: pct(25), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '02', 'p', 26, { title_color: COLORS.crimson }),
						headingWidget(id(), 'Inspect Codes', 'h3', 19, { title_color: COLORS.navy }),
						textWidget(id(), '<p>Request the approved PDF catalogue by email and verify bite sizes, tip widths, hub fittings, or blade profiles.</p>'),
					]),
					cardPanel(id(), { width: pct(25), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '03', 'p', 26, { title_color: COLORS.crimson }),
						headingWidget(id(), 'Confirm Variants', 'h3', 19, { title_color: COLORS.navy }),
						textWidget(id(), '<p>Check straight vs. curved tips, edge tiers (Supercut / TC), locking options, and compatibility in writing.</p>'),
					]),
					cardPanel(id(), { width: pct(25), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '04', 'p', 26, { title_color: COLORS.crimson }),
						headingWidget(id(), 'Request Quotation', 'h3', 19, { title_color: COLORS.navy }),
						textWidget(id(), '<p>Submit your itemized reference list via our Contact page or WhatsApp for a written quotation and documentation pack.</p>'),
					]),
				],
				true
			),
		]),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(16, 16, 44, 16) }, [
			cardPanel(id(), { padding: box(44, 48, 44, 48), padding_mobile: box(26, 20, 26, 20) }, [
				kickerWidget(id(), 'Specialty catalogue directory'),
				headingWidget(id(), 'Explore all seven clinical & veterinary ranges', 'h2', 34),
				textWidget(
					id(),
					'<p>Each Medexos catalogue page summarizes verified product families from the PDF, outlines what to specify before ordering, and provides direct PDF catalogue delivery plus quotation links.</p>'
				),
				iconListWidget(
					id(),
					CATALOGUES.map((c) => `${c.title} (${c.editionMeta} · ${c.codeSeries})`),
					'prdr'
				),
				buttonRow(id(), [
					buttonWidget(id(), 'Open Catalogue Hub', '/portfolio/', 'primary'),
					buttonWidget(id(), 'Read Buying Guide', '/surgical-instrument-buying-guide/', 'soft'),
					buttonWidget(id(), 'Contact Our Team', '/contact/', 'white'),
				]),
			]),
		]),
		contactCtaBand(
			id,
			'Need details on a specific instrument pattern?',
			'Send us the catalogue reference code or clinical description via WhatsApp, phone, or our Contact page.'
		),
	]);
}

// =========================================================================
// 4. FOR B2B / SALES (DOPPKON /en/for-b2b-sales/ structure)
// =========================================================================
function buildB2bSalesTemplate() {
	const id = makeIdFactory('mxb2');
	return wrapTemplate('Medexos Surgical — For B2B / Sales', [
		subpageHero(id, {
			kicker: 'For Distributors, Procurement & Wholesale Buyers',
			title: 'B2B surgical instrument wholesale & commercial supply.',
			lead: 'Medexos Surgical Enterprises supports regional distributors, hospital tenders, and OEM buyers with direct factory communication from Sialkot, complete PDF catalogues, and structured item-level quotations.',
			buttons: [
				buttonWidget(id(), 'Start a B2B partnership', '/b2b-partnerships/', 'primary'),
				buttonWidget(id(), 'Request wholesale quote', '/contact/?enquiry=quote', 'white'),
			],
			image: {
				file: 'b2b-consultant.jpg',
				alt: 'Medical equipment B2B consultant in a surgical instruments showroom',
				fit: 'cover',
				position: 'top center',
				portrait: true,
			},
		}),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(44, 16, 40, 16) }, [
			kickerWidget(id(), 'What we offer trade buyers'),
			headingWidget(id(), 'Structured commercial support for distributors and institutional procurement.', 'h2', 38),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(22),
					padding: box(10, 0, 0, 0),
				},
				[
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '01', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Wholesale & Bulk Orders', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Line-item quotations across individual reference codes, complete surgical trays, and recurring regional distributor restock orders.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '02', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Private-Label & OEM Enquiries', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Share your target specification, packaging, and marking preferences so our team can confirm feasible configurations in writing.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '03', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Tender & Documentation Coordination', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Request available product specifications, labelling information, and supporting documentation matched to your exact quoted item list.</p>'
						),
					]),
				],
				true
			),
		]),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(16, 16, 44, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'column',
					flex_gap: gap(16),
					background_background: 'classic',
					background_color: COLORS.softBlue,
					border_border: 'solid',
					border_width: box(1, 1, 1, 1),
					border_color: COLORS.borderStrong,
					border_radius: box(6, 6, 6, 6),
					padding: box(44, 48, 44, 48),
					padding_mobile: box(26, 20, 26, 20),
				},
				[
					kickerWidget(id(), 'How a B2B enquiry moves forward'),
					headingWidget(id(), 'From catalogue shortlist to written commercial offer', 'h2', 34),
					iconListWidget(
						id(),
						[
							'1. Shortlist your priority specialty catalogues in the Medexos Product Portfolio',
							'2. Share destination market, customer channel, and itemized reference codes',
							'3. Confirm material grades, packaging, and documentation requirements',
							'4. Receive a written quotation and evaluation schedule directly from Sialkot',
						],
						'b2sl'
					),
					buttonRow(id(), [
						buttonWidget(id(), 'Explore B2B Partnerships', '/b2b-partnerships/', 'primary'),
						buttonWidget(id(), 'Read Distributor Guide', '/surgical-instrument-distributor-guide/', 'white'),
						buttonWidget(id(), 'Catalogue Downloads', '/portfolio/', 'white'),
					]),
				],
				true
			),
		]),
		contactCtaBand(
			id,
			'Planning a wholesale or distributor order?',
			'Send your itemized requirements through our Contact page or message us directly on WhatsApp.'
		),
	]);
}

// =========================================================================
// 5. B2B PARTNERSHIPS (DOPPKON /en/b2b-2/ concise landing page)
// =========================================================================
function buildB2bPartnershipsTemplate() {
	const id = makeIdFactory('mxbp');
	return wrapTemplate('Medexos Surgical — B2B Partnerships', [
		subpageHero(id, {
			kicker: 'B2B Partnerships',
			title: 'Start a commercial distribution partnership with Medexos.',
			lead: 'A direct, focused entry point for regional surgical distributors, importers, and procurement partners evaluating Medexos Surgical Enterprises for recurring instrument and veterinary implant supply.',
			buttons: [
				buttonWidget(id(), 'Request partnership review', '/contact/?enquiry=partnership', 'primary'),
				buttonWidget(id(), 'WhatsApp Enquiry', WHATSAPP_URL, 'white', { external: true, icon: 'whatsapp' }),
			],
			image: {
				file: 'b2b-consultant.jpg',
				alt: 'Medical equipment B2B consultant in a surgical instruments showroom',
				fit: 'cover',
				position: 'top center',
				portrait: true,
			},
		}),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(40, 16, 44, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(24),
					padding: box(0, 0, 0, 0),
				},
				[
					cardPanel(id(), { width: pct(50), width_tablet: pct(100), width_mobile: pct(100) }, [
						kickerWidget(id(), 'Why partner with Medexos'),
						headingWidget(id(), 'Direct manufacturer access across seven product lines.', 'h2', 28),
						iconListWidget(
							id(),
							[
								'Single point of contact in Sialkot for quotes, catalogues, and documentation',
								'Seven complete specialty PDFs spanning human surgical & veterinary orthopedic ranges',
								'Transparent item-code quoting for repeat distributor stock orders',
								'Direct WhatsApp, telephone, and email follow-up',
							],
							'bpwl'
						),
					]),
					cardPanel(
						id(),
						{
							width: pct(50),
							width_tablet: pct(100),
							width_mobile: pct(100),
							background_color: COLORS.softBlue,
							border_color: COLORS.borderStrong,
						},
						[
							kickerWidget(id(), 'What to share first'),
							headingWidget(id(), 'Introduce your market and priority ranges.', 'h2', 28),
							textWidget(
								id(),
								'<p>Include your company name, country/region, priority Medexos catalogues, and estimated initial order scope. Our commercial team will respond directly with catalogue access and next steps.</p>'
							),
							buttonRow(id(), [
								buttonWidget(id(), 'Open Contact Form', '/contact/?enquiry=partnership', 'primary'),
								buttonWidget(id(), 'For B2B / Sales', '/for-b2b-sales/', 'white'),
								buttonWidget(id(), 'Product Portfolio', '/portfolio/', 'white'),
							]),
						]
					),
				],
				true
			),
		]),
		contactCtaBand(
			id,
			'Ready to evaluate a Medexos distribution partnership?',
			'Message our team on WhatsApp or send a structured partnership enquiry on the Contact page.'
		),
	]);
}

// =========================================================================
// 6. QUALITY (DOPPKON /en/quality/ quote-led structure, strictly verified claims)
// =========================================================================
function buildQualityTemplate() {
	const id = makeIdFactory('mxql');
	return wrapTemplate('Medexos Surgical — Quality', [
		subpageHero(id, {
			kicker: 'Quality & Documentation',
			title: 'Built on specification accuracy and transparent product records.',
			lead: 'Medexos Surgical Enterprises supports clinical and B2B procurement teams with clearly coded catalogues, verified material callouts across our product lines, and direct documentation follow-up against quoted item references.',
			buttons: [
				buttonWidget(id(), 'Request documentation', '/contact/?enquiry=documentation', 'primary'),
				buttonWidget(id(), 'Documentation guide', '/surgical-instrument-documentation-guide/', 'white'),
			],
			image: {
				file: 'manufacturing-precision.jpg',
				alt: 'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
				fit: 'cover',
				position: 'center center',
			},
		}),
		sectionBox(id(), { padding: box(16, 16, 28, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'column',
					flex_gap: gap(14),
					background_background: 'classic',
					background_color: COLORS.navyDeep,
					border_radius: box(6, 6, 6, 6),
					padding: box(44, 52, 44, 52),
					padding_mobile: box(28, 22, 28, 22),
				},
				[
					kickerWidget(id(), 'Our quality principle', '#9dc5ea'),
					headingWidget(
						id(),
						'“Reliable surgical procurement begins when every item code, material grade, and documentation requirement is confirmed clearly in writing before an order is placed.”',
						'h2',
						30,
						{ title_color: COLORS.white }
					),
				],
				true
			),
		]),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(20), padding: box(32, 16, 44, 16) }, [
			kickerWidget(id(), 'Verified catalogue practices'),
			headingWidget(id(), 'Material specifications and documentation transparency across our ranges.', 'h2', 36),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(22),
					padding: box(8, 0, 0, 0),
				},
				[
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '01', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Documented Catalogue Specs', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Our catalogues specify concrete technical details where published — including titanium ophthalmic micro-forceps, AISI 304 ISO 7376 compatible laryngoscopes, Tungsten Carbide and Supercut scissors, and sharpness-tested Kerrison bone punches.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '02', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Item-Level Documentation', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>Procurement and quality teams can request product specifications, labelling details, and available compliance records tied directly to the item codes and destination market on their quotation.</p>'
						),
					]),
					cardPanel(id(), { width: pct(33.33), width_tablet: pct(100), width_mobile: pct(100) }, [
						headingWidget(id(), '03', 'p', 28, { title_color: COLORS.navy }),
						headingWidget(id(), 'Written Compatibility Checks', 'h3', 20, { title_color: COLORS.navy }),
						textWidget(
							id(),
							'<p>For modular assemblies such as retractor frames/blades, cannula hub connectors, and veterinary TTA implant sets, our team confirms fitting and sizing compatibility in writing prior to dispatch.</p>'
						),
					]),
				],
				true
			),
		]),
		contactCtaBand(
			id,
			'Need product specifications or compliance documentation?',
			'Send your shortlisted item codes and destination market to receive direct documentation guidance from Medexos.'
		),
	]);
}

// =========================================================================
// 7. PORTFOLIO / CATALOGUE DOWNLOADS HUB (DOPPKON /en/portfolio/)
// =========================================================================
function buildPortfolioTemplate() {
	const id = makeIdFactory('mxpf');
	return wrapTemplate('Medexos Surgical — Product Portfolio / Catalogues', [
		subpageHero(id, {
			kicker: 'Catalogue Downloads Hub',
			title: 'Seven surgical instrument catalogues.',
			lead: 'Browse our complete portfolio covering human surgical specialties and veterinary orthopedic implants. Select any catalogue below to inspect verified product groupings, request the approved PDF link by email, or submit a quotation enquiry.',
			buttons: [
				buttonWidget(id(), 'Request wholesale quote', '/contact/?enquiry=quote', 'primary'),
				buttonWidget(id(), 'WhatsApp Enquiry', WHATSAPP_URL, 'white', { external: true, icon: 'whatsapp' }),
			],
			image: {
				file: 'surgical-instruments-blueprint.jpg',
				alt: 'Technical engineering blueprint of Medexos surgical instruments',
				fit: 'contain',
			},
		}),
		sectionBox(id(), { _element_id: 'catalogues', flex_direction: 'column', flex_gap: gap(14), padding: box(36, 16, 48, 16) }, [
			kickerWidget(id(), 'Available editions'),
			headingWidget(id(), 'Request any Medexos PDF catalogue.', 'h2', 40),
			textWidget(
				id(),
				'<p>Every Medexos catalogue has its own dedicated page with item-code families, procurement checklists, direct PDF email delivery, and quotation links.</p>'
			),
			widget(id(), 'shortcode', { shortcode: '[medexos_catalogues]' }),
		]),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(12, 16, 44, 16) }, [
			cardPanel(id(), { background_color: COLORS.softBlue, border_color: COLORS.borderStrong, padding: box(40, 44, 40, 44) }, [
				kickerWidget(id(), 'Supporting procurement resources'),
				headingWidget(id(), 'Practical buying & documentation guides', 'h2', 32),
				textWidget(
					id(),
					'<p>Use our four buyer preparation guides to organize reference codes, verify component compatibility, and prepare distributor or documentation requests.</p>'
				),
				buttonRow(id(), [
					buttonWidget(id(), 'Surgical Buying Guide', '/surgical-instrument-buying-guide/', 'white'),
					buttonWidget(id(), 'Spinal & Retractor Guide', '/orthopedic-spinal-and-retractor-buying-guide/', 'white'),
					buttonWidget(id(), 'Documentation Guide', '/surgical-instrument-documentation-guide/', 'white'),
					buttonWidget(id(), 'Distributor Guide', '/surgical-instrument-distributor-guide/', 'white'),
				]),
			]),
		]),
		contactCtaBand(
			id,
			'Looking for a specific instrument or bulk pricing?',
			'Contact Medexos Surgical Enterprises with your catalogue codes or target specialty requirements.'
		),
	]);
}

// =========================================================================
// 8. CONTACT (DOPPKON /en/contact/ hierarchy & verified Medexos details)
// =========================================================================
function buildContactTemplate() {
	const id = makeIdFactory('mxct');
	return wrapTemplate('Medexos Surgical — Contact', [
		// Split Contact Hero with dark quick-info card (DOPPKON /en/contact/ pattern)
		sectionBox(id(), { padding: box(0, 16, 28, 16), padding_mobile: box(0, 12, 20, 12) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_align_items: 'stretch',
					flex_gap: gap(28),
					background_background: 'classic',
					background_color: COLORS.white,
					border_border: 'solid',
					border_width: box(1, 1, 1, 1),
					border_color: COLORS.border,
					border_radius: box(6, 6, 6, 6),
					padding: box(48, 52, 48, 52),
					padding_tablet: box(32, 24, 32, 24),
					padding_mobile: box(24, 18, 24, 18),
					css_classes: 'mx-hero-pattern',
				},
				[
					container(
						id(),
						{
							content_width: 'full',
							width: pct(56),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_justify_content: 'center',
							flex_gap: gap(14),
							padding: box(0, 0, 0, 0),
						},
						[
							kickerWidget(id(), 'Direct communication'),
							headingWidget(id(), 'Contact.', 'h1', 54),
							textWidget(
								id(),
								'<p>Whether you need an approved specialty catalogue PDF, an itemized wholesale quotation, or a commercial distribution discussion, reach Medexos Surgical Enterprises directly using the form or verified channels alongside.</p>',
								{ typography_font_size: px(17) }
							),
							buttonRow(id(), [
								buttonWidget(id(), 'WhatsApp Enquiry', WHATSAPP_URL, 'primary', { external: true, icon: 'whatsapp' }),
								buttonWidget(id(), 'Catalogue Downloads', '/portfolio/', 'soft'),
							]),
						],
						true
					),
					container(
						id(),
						{
							content_width: 'full',
							width: pct(44),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_justify_content: 'space-between',
							flex_gap: gap(14),
							background_background: 'classic',
							background_color: COLORS.navyDeep,
							border_radius: box(6, 6, 6, 6),
							padding: box(32, 32, 32, 32),
							padding_mobile: box(24, 20, 24, 20),
						},
						[
							kickerWidget(id(), 'Medexos Surgical Enterprises', '#9dc5ea'),
							headingWidget(id(), 'Direct office & trade channels', 'h2', 24, { title_color: COLORS.white }),
							textWidget(
								id(),
								`<p><strong>Telephone &amp; WhatsApp</strong><br><a href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a></p><p><strong>Email</strong><br><a href="mailto:${BUSINESS.email}">${BUSINESS.email}</a></p><p><strong>Address</strong><br>${BUSINESS.addressLine}<br>${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}</p>`,
								{ text_color: COLORS.white }
							),
							buttonRow(id(), [
								buttonWidget(id(), 'Instagram', BUSINESS.social.instagram, 'white', { external: true, icon: 'none' }),
								buttonWidget(id(), 'LinkedIn', BUSINESS.social.linkedin, 'white', { external: true, icon: 'none' }),
							]),
						],
						true
					),
				],
				true
			),
		]),

		// Main Enquiry / Quotation Form + Office Address & Routing Card
		sectionBox(id(), { _element_id: 'enquiry-form', padding: box(20, 16, 48, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_align_items: 'flex-start',
					flex_gap: gap(28),
					padding: box(0, 0, 0, 0),
				},
				[
					cardPanel(
						id(),
						{
							width: pct(60),
							width_tablet: pct(100),
							width_mobile: pct(100),
							padding: box(40, 40, 40, 40),
							padding_mobile: box(24, 20, 24, 20),
						},
						[
							kickerWidget(id(), 'Write to us'),
							headingWidget(id(), 'Send a quotation or product enquiry', 'h2', 32),
							textWidget(
								id(),
								'<p>Select your enquiry type and relevant catalogue range below. Include reference codes, quantities, and destination market if you are requesting a written commercial quotation.</p>'
							),
							widget(id(), 'shortcode', { shortcode: '[medexos_contact_form]' }),
						]
					),
					container(
						id(),
						{
							content_width: 'full',
							width: pct(40),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_gap: gap(22),
							padding: box(0, 0, 0, 0),
						},
						[
							cardPanel(id(), {}, [
								kickerWidget(id(), 'Manufacturing & export location'),
								headingWidget(id(), 'Sialkot Office Address', 'h3', 22, { title_color: COLORS.navy }),
								textWidget(
									id(),
									`<p><strong>${BUSINESS.name}</strong><br>${BUSINESS.addressLine}<br>${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}</p>`
								),
								buttonRow(id(), [
									buttonWidget(id(), 'Open in Google Maps', BUSINESS.mapsSearchUrl, 'soft', { external: true }),
								]),
							]),
							cardPanel(id(), { background_color: COLORS.softBlue, border_color: COLORS.borderStrong }, [
								kickerWidget(id(), 'Faster routing'),
								headingWidget(id(), 'What helps us quote faster', 'h3', 22, { title_color: COLORS.navy }),
								iconListWidget(
									id(),
									[
										'Catalogue name and exact item codes (e.g., MRP, MTA, MLY, MLC, MPC, MI)',
										'Required quantities per code or complete procedure tray count',
										'Destination country and any required product documentation',
									],
									'cthl'
								),
								buttonRow(id(), [
									buttonWidget(id(), 'Browse Catalogues', '/portfolio/', 'primary'),
									buttonWidget(id(), 'Buying Guide', '/surgical-instrument-buying-guide/', 'white'),
								]),
							]),
						],
						true
					),
				],
				true
			),
		]),
	]);
}

// =========================================================================
// 9–11. LEGAL PAGES (Kept as Drafts with review notices)
// =========================================================================
function buildLegalTemplate(slug, prefix, title, subtitle, reviewItems, sections) {
	const id = makeIdFactory(prefix);
	return wrapTemplate(`Medexos Surgical — ${title} (Draft)`, [
		subpageHero(id, {
			kicker: 'Draft legal page — review before publishing',
			title,
			lead: subtitle,
		}),
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(20), padding: box(24, 16, 68, 16) }, [
			reviewNoticeBox(
				id,
				'REVIEW REQUIRED — Keep as Draft Until Legal Approval',
				`<p>Confirm the following Medexos Surgical Enterprises details with legal counsel before publishing <code>/${slug}/</code>:</p><ul>${reviewItems.map((item) => `<li>${item}</li>`).join('')}</ul>`
			),
			cardPanel(id(), { padding: box(44, 48, 44, 48), padding_mobile: box(24, 20, 24, 20) }, [
				...sections.flatMap((sec) => [
					headingWidget(id(), sec.heading, 'h2', 24, { title_color: COLORS.navy }),
					textWidget(id(), sec.body),
				]),
			]),
		]),
	]);
}

// =========================================================================
// 12–18. SEVEN DEDICATED COMMERCIAL CATALOGUE PILLAR PAGES
// =========================================================================
function buildCataloguePillarTemplate(cat, index) {
	const id = makeIdFactory(`mxc${index + 1}`);
	const quoteUrl = `/contact/?enquiry=quote&catalogue=${cat.slug}`;
	const coverUrl = `${COVER_BASE}${cat.coverFile}`;

	const relatedCatButtons = cat.relatedCatalogues.map((relSlug) => {
		const target = CATALOGUES.find((c) => c.slug === relSlug);
		return buttonWidget(id(), target ? target.title : relSlug, `/${relSlug}/`, 'white');
	});

	const relatedGuideButtons = cat.relatedGuides.map((gSlug) => {
		const guide = SUPPORTING_GUIDES.find((g) => g.slug === gSlug);
		return buttonWidget(id(), guide ? guide.title : gSlug, `/${gSlug}/`, 'soft');
	});

	return wrapTemplate(`Medexos Surgical — ${cat.title} Catalogue`, [
		// 1. Commercial Hero with real cover image & dual CTAs
		sectionBox(id(), { padding: box(0, 16, 28, 16), padding_mobile: box(0, 12, 20, 12) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_align_items: 'center',
					flex_gap: gap(48, 28),
					background_background: 'classic',
					background_color: COLORS.white,
					border_border: 'solid',
					border_width: box(1, 1, 1, 1),
					border_color: COLORS.border,
					border_radius: box(6, 6, 6, 6),
					padding: box(48, 52, 48, 52),
					padding_tablet: box(32, 24, 32, 24),
					padding_mobile: box(24, 18, 24, 18),
					css_classes: 'mx-hero-pattern',
				},
				[
					container(
						id(),
						{
							content_width: 'full',
							width: pct(58),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_gap: gap(14),
							padding: box(0, 0, 0, 0),
						},
						[
							kickerWidget(id(), `Commercial Product Catalogue · ${cat.editionMeta}`),
							headingWidget(id(), `${cat.title}.`, 'h1', 46),
							textWidget(id(), `<p>${cat.commercialIntro}</p>`, { typography_font_size: px(16) }),
							textWidget(
								id(),
								`<p><strong>Code Series:</strong> ${cat.codeSeries} &middot; <strong>Edition:</strong> ${cat.editionMeta} &middot; <strong>Supply:</strong> Wholesale, Distributor &amp; Clinic Enquiries</p>`,
								{
									text_color: COLORS.navy,
									typography_font_family: 'Plus Jakarta Sans',
									typography_font_size: px(14),
									_border_border: 'solid',
									_border_width: box(1, 0, 0, 0),
									_border_color: COLORS.borderStrong,
									_padding: box(14, 0, 0, 0),
								}
							),
							buttonRow(id(), [
								buttonWidget(id(), 'Request Catalogue PDF', '#request-catalogue', 'primary'),
								buttonWidget(id(), 'Request Quote', quoteUrl, 'soft'),
								buttonWidget(id(), 'WhatsApp Enquiry', WHATSAPP_URL, 'white', { external: true, icon: 'whatsapp' }),
							]),
						],
						true
					),
					container(
						id(),
						{
							content_width: 'full',
							width: pct(42),
							width_tablet: pct(100),
							width_mobile: pct(100),
							background_background: 'classic',
							background_color: COLORS.tint,
							border_border: 'solid',
							border_width: box(1, 1, 1, 1),
							border_color: COLORS.border,
							border_radius: box(6, 6, 6, 6),
							padding: box(20, 20, 20, 20),
						},
						[
							imageWidget(id(), coverUrl, `${cat.title} Medexos PDF catalogue cover`, {
								height: 440,
								heightTablet: 360,
								heightMobile: 300,
								fit: 'contain',
							}),
						],
						true
					),
				],
				true
			),
		]),

		// 2. Verified Product Groupings from the Medexos PDF
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(36, 16, 36, 16) }, [
			kickerWidget(id(), 'Verified inside this catalogue'),
			headingWidget(id(), `Product groupings covered in ${cat.title}`, 'h2', 36),
			textWidget(
				id(),
				'<p>Every grouping below reflects the actual instrument families and reference series documented in the approved Medexos PDF catalogue.</p>'
			),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_wrap: 'wrap',
					flex_gap: gap(22),
					padding: box(8, 0, 0, 0),
				},
				cat.groups.map((grp) =>
					cardPanel(id(), { width: pct(48.5), width_tablet: pct(100), width_mobile: pct(100) }, [
						kickerWidget(id(), grp.code, COLORS.crimson),
						headingWidget(id(), grp.title, 'h3', 20, { title_color: COLORS.navy }),
						textWidget(id(), `<p>${grp.detail}</p>`),
					])
				),
				true
			),
		]),

		// 3. Practical Procurement Checklist Infographic
		sectionBox(id(), { flex_direction: 'column', flex_gap: gap(18), padding: box(16, 16, 36, 16) }, [
			kickerWidget(id(), 'Buyer preparation checklist'),
			headingWidget(id(), `How to specify ${cat.shortTitle} orders without quotation delays`, 'h2', 34),
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_gap: gap(18),
					padding: box(8, 0, 0, 0),
				},
				cat.checklist.map((item) =>
					cardPanel(
						id(),
						{
							width: pct(25),
							width_tablet: pct(100),
							width_mobile: pct(100),
							border_width: box(4, 1, 1, 1),
							border_color: COLORS.navy,
						},
						[
							headingWidget(id(), `STEP ${item.step}`, 'p', 14, { title_color: COLORS.crimson }),
							headingWidget(id(), item.title, 'h3', 18, { title_color: COLORS.navy }),
							textWidget(id(), `<p>${item.detail}</p>`),
						]
					)
				),
				true
			),
		]),

		// 4. Dual Action: Request Catalogue Form Shortcode + Separate Request Quote Commercial Card
		sectionBox(id(), { _element_id: 'request-catalogue', padding: box(20, 16, 44, 16) }, [
			container(
				id(),
				{
					content_width: 'full',
					flex_direction: 'row',
					flex_direction_tablet: 'column',
					flex_direction_mobile: 'column',
					flex_align_items: 'flex-start',
					flex_gap: gap(26),
					padding: box(0, 0, 0, 0),
				},
				[
					cardPanel(
						id(),
						{
							width: pct(58),
							width_tablet: pct(100),
							width_mobile: pct(100),
							padding: box(36, 36, 36, 36),
							padding_mobile: box(24, 20, 24, 20),
						},
						[
							kickerWidget(id(), 'Instant catalogue request'),
							headingWidget(id(), `Request the ${cat.title} PDF Catalogue`, 'h2', 30),
							textWidget(
								id(),
								'<p>Complete the form below to receive the approved Medexos PDF download link directly by email. Your request is also routed to our Sialkot sales team if you include notes.</p>'
							),
							widget(id(), 'shortcode', { shortcode: `[medexos_catalogue id="${cat.slug}"]` }),
						]
					),
					container(
						id(),
						{
							content_width: 'full',
							width: pct(42),
							width_tablet: pct(100),
							width_mobile: pct(100),
							flex_direction: 'column',
							flex_gap: gap(16),
							background_background: 'classic',
							background_color: COLORS.navyDeep,
							border_radius: box(6, 6, 6, 6),
							padding: box(36, 32, 36, 32),
							padding_mobile: box(24, 20, 24, 20),
						},
						[
							kickerWidget(id(), 'Wholesale & bulk pricing', '#9dc5ea'),
							headingWidget(id(), `Request a Written ${cat.shortTitle} Quotation`, 'h3', 26, {
								title_color: COLORS.white,
							}),
							textWidget(
								id(),
								'<p>Already have your target item codes or tender schedule? Request a written distributor, hospital, or OEM quotation directly from Medexos Surgical Enterprises.</p>',
								{ text_color: COLORS.white }
							),
							iconListWidget(
								id(),
								[
									'Itemized wholesale & bulk order pricing',
									'Distributor stock & private-label enquiries',
									'Written product specification & compatibility checks',
								],
								`c${index + 1}ql`,
								COLORS.white,
								'#9dc5ea'
							),
							buttonRow(id(), [
								buttonWidget(id(), 'Request Quote', quoteUrl, 'white'),
								buttonWidget(id(), 'WhatsApp Enquiry', WHATSAPP_URL, 'primary', {
									external: true,
									icon: 'whatsapp',
								}),
							]),
						],
						true
					),
				],
				true
			),
		]),

		// 5. Internal Cross-Links (Related Catalogues, Supporting Buying Guides & B2B Pages)
		sectionBox(id(), { padding: box(0, 16, 64, 16) }, [
			cardPanel(id(), { background_color: COLORS.softBlue, border_color: COLORS.borderStrong, padding: box(36, 40, 36, 40) }, [
				kickerWidget(id(), 'Continue exploring'),
				headingWidget(id(), 'Related catalogues & procurement guides', 'h2', 28),
				buttonRow(id(), [
					...relatedCatButtons,
					...relatedGuideButtons,
					buttonWidget(id(), 'All 7 Catalogues', '/portfolio/', 'primary'),
					buttonWidget(id(), 'For B2B / Sales', '/for-b2b-sales/', 'white'),
				]),
			]),
		]),
	]);
}

async function run() {
	await fs.mkdir(outDir, { recursive: true });

	const templates = {
		'home.json': buildHomeTemplate(),
		'who-we-are.json': buildAboutTemplate(),
		'for-professionals.json': buildProfessionalsTemplate(),
		'for-b2b-sales.json': buildB2bSalesTemplate(),
		'b2b-partnerships.json': buildB2bPartnershipsTemplate(),
		'quality.json': buildQualityTemplate(),
		'portfolio.json': buildPortfolioTemplate(),
		'contact.json': buildContactTemplate(),
		'legal-notice.json': buildLegalTemplate(
			'legal-notice',
			'mxln',
			'Legal Notice',
			'Website publisher identification and legal information for Medexos Surgical Enterprises.',
			[
				'Legal entity registration form and registration number',
				'Authorized representative / managing director name(s)',
				'Tax / VAT / export registration identifier (if applicable)',
				'Applicable jurisdiction and dispute notice wording',
			],
			[
				{
					heading: '1. Publisher Information',
					body: `<p><strong>Medexos Surgical Enterprises</strong><br>${BUSINESS.addressLine}, ${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}<br>Telephone: ${BUSINESS.phone}<br>Email: ${BUSINESS.email}<br><em>[REVIEW REQUIRED: Add company registration number and authorized representative before publishing.]</em></p>`,
				},
				{
					heading: '2. Liability for Content & External Links',
					body: '<p>Website content is prepared with care for informational and B2B enquiry purposes. External links (such as WhatsApp, Instagram, LinkedIn, or map services) lead to third-party platforms outside the control of Medexos Surgical Enterprises.</p>',
				},
				{
					heading: '3. Intellectual Property',
					body: '<p>Texts, catalogue layouts, technical graphics, and brand marks published on this website belong to Medexos Surgical Enterprises or their respective licensors and may not be reproduced commercially without written permission.</p>',
				},
			]
		),
		'privacy-policy.json': buildLegalTemplate(
			'privacy-policy',
			'mxpp',
			'Privacy Policy',
			'Information on how Medexos Surgical Enterprises processes enquiry and website contact data.',
			[
				'Applicable data protection law(s) for Medexos operating and target markets',
				'Data controller contact details and retention periods for catalogue and quote enquiries',
				'Third-party processors (web hosting, SMTP mail relay, WhatsApp, Google Fonts)',
				'Cookie consent configuration if analytics or marketing tags are enabled later',
			],
			[
				{
					heading: '1. Controller Contact',
					body: `<p><strong>Medexos Surgical Enterprises</strong>, ${BUSINESS.fullAddress}. Email: ${BUSINESS.email}, Telephone: ${BUSINESS.phone}. <em>[REVIEW REQUIRED: Confirm designated privacy contact before publishing.]</em></p>`,
				},
				{
					heading: '2. Data Collected Through Catalogue & Contact Forms',
					body: '<p>When you submit a catalogue download request or commercial quotation form, we process your name, email address, company name (if supplied), and enquiry notes solely to deliver the requested catalogue link and respond to your enquiry.</p>',
				},
				{
					heading: '3. External Messaging & Social Links',
					body: '<p>Clicking WhatsApp Enquiry, Instagram, or LinkedIn opens those external services under their respective privacy policies. No personal data is transferred to those platforms until you choose to follow the link.</p>',
				},
			]
		),
		'terms-and-conditions.json': buildLegalTemplate(
			'terms-and-conditions',
			'mxtc',
			'Terms and Conditions',
			'General commercial terms and conditions for Medexos Surgical Enterprises B2B enquiries and supply.',
			[
				'Governing law, Incoterms, and place of jurisdiction',
				'Quotation validity, payment terms, shipping, and inspection/claims periods',
				'Warranty, reprocessing, and limitation of liability wording for surgical instruments',
				'Approval by legal counsel before publishing live',
			],
			[
				{
					heading: '1. Scope of Commercial Enquiries',
					body: '<p>Product catalogues and website descriptions provided by Medexos Surgical Enterprises are non-binding invitations for commercial and institutional enquiries. Binding supply agreements take effect only upon written order confirmation.</p>',
				},
				{
					heading: '2. Quotations, Pricing & Delivery',
					body: '<p><em>[REVIEW REQUIRED: Insert approved payment terms, shipping Incoterms, lead-time wording, and export documentation responsibilities before publishing.]</em></p>',
				},
				{
					heading: '3. Inspection, Claims & Governing Law',
					body: '<p><em>[REVIEW REQUIRED: Insert incoming inspection notice period, defect remedy procedure, and governing law / jurisdiction clause before publishing.]</em></p>',
				},
			]
		),
	};

	CATALOGUES.forEach((cat, idx) => {
		templates[cat.templateFile] = buildCataloguePillarTemplate(cat, idx);
	});

	for (const [fileName, data] of Object.entries(templates)) {
		await fs.writeFile(path.join(outDir, fileName), `${JSON.stringify(data, null, 2)}\n`, 'utf-8');
	}

	console.log(`Generated ${Object.keys(templates).length} Elementor Free JSON templates in elementor-templates/.`);
}

run().catch((err) => {
	console.error(err);
	process.exit(1);
});
