import fs from 'node:fs/promises';
import { execFileSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { BUSINESS, CATALOGUES, SUPPORTING_GUIDES } from './catalogues-data.mjs';

import { PROCUREMENT_CONTENT, renderProcurementContent } from './procurement-content.mjs';
const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');
const themeAssets = '/wp-content/themes/medexos-surgical/assets';
const muCovers = '/wp-content/mu-plugins/medexos-core/assets/covers';
const RELEASE_VERSION = '2.0.10';
const RELEASE_DATE = '2026-11-30 12:00:00';

let idCounter = 1;
function nextId(prefix = 'mx') {
	const hex = (idCounter++).toString(16).padStart(5, '0');
	return `${prefix}${hex}`;
}

function resetIds() {
	idCounter = 1;
}

function section(elements, extraSettings = {}) {
	return {
		id: nextId('sec'),
		elType: 'container',
		isInner: false,
		settings: {
			content_width: 'full',
			flex_direction: 'column',
			padding: { unit: 'px', top: '0', right: '0', bottom: '0', left: '0', isLinked: true },
			...extraSettings,
		},
		elements,
	};
}

function mxWidget(widgetType, settings = {}) {
	return {
		id: nextId('w'),
		elType: 'widget',
		widgetType,
		settings,
		elements: [],
	};
}

function repItem(fields) {
	return { _id: nextId('r'), ...fields };
}

function escapeXml(str) {
	return String(str ?? '')
		.replace(/&/g, '&amp;')
		.replace(/</g, '&lt;')
		.replace(/>/g, '&gt;');
}

function cdata(str) {
	const safe = String(str ?? '').replace(/]]>/g, ']]]]><![CDATA[>');
	return `<![CDATA[${safe}]]>`;
}

function nativeContainer(cssClasses, elements, settings = {}) {
	return section(elements.filter(Boolean), { css_classes: cssClasses, flex_gap: { unit: 'px', size: 0, column: '0', row: '0', isLinked: true }, ...settings });
}

function heading(title, tag = 'h2', cssClasses = '') {
	return title && mxWidget('heading', { title, header_size: tag, _css_classes: cssClasses });
}

function textWidget(text, cssClasses = '') {
	return text && mxWidget('text-editor', { editor: text, _css_classes: cssClasses });
}

function paragraph(text, cssClasses = '') {
	return textWidget(text && `<p>${escapeXml(text)}</p>`, cssClasses);
}

function imageWidget(image, cssClasses = '') {
	return mxWidget('image', { image, image_size: 'full', _css_classes: cssClasses });
}

function button(text, link, style = 'navy', extraClass = '') {
	const extra = extraClass ? ` ${extraClass}` : '';
	return text && link?.url && mxWidget('button', { text, link, _css_classes: `mx-native-button mx-button-${style}${extra}` });
}

function actions(...buttons) {
	return buttons.some(Boolean) && nativeContainer('actions mx-native-actions', buttons);
}

function actionsBottom(...buttons) {
	return buttons.some(Boolean) && nativeContainer('actions mx-native-actions actions-bottom', buttons);
}

function breadcrumb(items) {
	const parts = items
		.map((item, idx) => {
			const isLast = idx === items.length - 1;
			if (isLast) {
				return `<span aria-current="page">${escapeXml(item.label)}</span>`;
			}
			return `<a href="${escapeXml(item.href)}">${escapeXml(item.label)}</a><span aria-hidden="true">/</span>`;
		})
		.join('');
	return textWidget(`<nav class="breadcrumb" aria-label="Breadcrumb">${parts}</nav>`, 'mx-native-breadcrumb');
}

function sectionIntro(s) {
	return [heading(s.kicker, 'span', 'ref-kicker'), heading(s.heading), paragraph(s.intro)];
}

function featureCards(s) {
	return nativeContainer('subpage-section mx-native', [
		...sectionIntro(s),
		nativeContainer(`spec-group-grid mx-cols-${s.columns || 3}`, s.cards.map((card) =>
			nativeContainer('spec-group-card', [
				heading(card.tag, 'span', 'spec-series-code'),
				heading(card.title, 'h3'),
				paragraph(card.description),
				button(card.link_label, card.link_url, 'link'),
			], { html_tag: 'article' })
		)),
	], { html_tag: 'section' });
}

function procurementSteps(s) {
	return nativeContainer('subpage-section mx-native', [
		...sectionIntro(s),
		nativeContainer('procurement-flow', s.steps.map((step, index) =>
			nativeContainer('procurement-step', [
				heading(step.step_code || `STEP 0${index + 1}`, 'span', 'procurement-step-num'),
				heading(step.title, 'h3'),
				paragraph(step.description),
			])
		)),
	], { html_tag: 'section' });
}

function imageContent(s) {
	const audience = s.variant === 'audience_left' || s.variant === 'audience_right';
	const copy = [
		heading(s.number_badge || s.kicker, 'span', s.number_badge ? 'audience-num' : 'ref-kicker'),
		heading(s.heading, audience ? 'h3' : 'h2'),
		paragraph(s.body_primary),
		paragraph(s.body_secondary),
		s.checklist?.length && textWidget(`<ul class="checks">${s.checklist.map(({ text }) => `<li>${escapeXml(text)}</li>`).join('')}</ul>`),
		paragraph(s.meta_strip?.split('|').map((item) => item.trim()).join(' · '), 'intro-meta'),
		actions(button(s.primary_btn_text, s.primary_btn_link, s.primary_btn_style || 'navy'), button(s.secondary_btn_text, s.secondary_btn_link, 'white')),
	];
	const imageClass = audience
		? `mx-audience-image${s.image_contain === 'yes' ? ' audience-img-contain' : ''}`
		: 'intro-visual';
	const image = imageWidget({ ...(s.image || { id: '', url: `${themeAssets}/manufacturing-precision.jpg` }), alt: s.image_alt }, imageClass);
	if (audience) {
		const panelClass = `audience-panel${s.panel_soft === 'yes' ? ' audience-panel-soft' : ''}`;
		const panelNode = nativeContainer(panelClass, [nativeContainer('audience-copy', copy), image]);
		if (s.in_subpage === 'yes') {
			return nativeContainer('subpage-section compact mx-native', [panelNode], { html_tag: 'section' });
		}
		return nativeContainer(`audience mx-native${s.variant === 'audience_left' ? ' reverse' : ''}`, [
			heading(s.section_heading),
			panelNode,
		], { html_tag: 'section' });
	}
	return nativeContainer('ref-intro mx-native', [image, nativeContainer('mx-intro-copy', copy)], { html_tag: 'section' });
}

function pageHero({ crumbs, kicker, title, lead, mediaUrl, mediaAlt, mediaClass = 'center-crop', singleCol = false, buttons = [] }) {
	const copy = nativeContainer('page-hero-copy', [
		crumbs?.length && breadcrumb(crumbs),
		heading(kicker, 'span', 'ref-kicker'),
		heading(title, 'h1'),
		paragraph(lead, 'page-hero-lead'),
		buttons.length ? actions(...buttons) : null,
	]);
	const media = !singleCol && mediaUrl
		? imageWidget({ id: '', url: mediaUrl, alt: mediaAlt || '' }, `page-hero-media${mediaClass ? ` ${mediaClass}` : ''}`)
		: null;
	return nativeContainer(`page-hero mx-native${singleCol ? ' single-col' : ''}`, [copy, media], { html_tag: 'section' });
}

function cardsGridSection({ kicker, headingText, gridClass = 'pillars-grid', cards = [], compact = false, kind = 'surface', afterActions = [] }) {
	const cardNodes = cards.map((card) => {
		if (kind === 'discipline') {
			return nativeContainer('discipline-item', [
				heading(card.tag, 'span', 'spec-series-code'),
				heading(card.title, 'h3'),
				paragraph(card.description),
				button(card.link_label || 'Open catalogue page', card.link_url, 'link'),
			], { html_tag: 'article' });
		}
		if (kind === 'guide') {
			return nativeContainer('guide-card', [
				heading(card.tag || 'Buying Guide', 'span', 'ref-kicker'),
				heading(card.title, 'h3'),
				paragraph(card.description),
				button(card.link_label || 'Read guide', card.link_url, 'link'),
			], { html_tag: 'article' });
		}
		return nativeContainer('surface-card', [
			heading(card.num, 'div', 'surface-card-num'),
			heading(card.title, 'h3'),
			paragraph(card.description),
		], { html_tag: 'article' });
	});

	return nativeContainer(`subpage-section${compact ? ' compact' : ''} mx-native`, [
		heading(kicker, 'span', 'ref-kicker'),
		heading(headingText),
		nativeContainer(gridClass, cardNodes),
		afterActions.length ? actions(...afterActions) : null,
	], { html_tag: 'section' });
}

function hero(s) {
	return nativeContainer('hero mx-native mx-native-hero', [
		nativeContainer('panel hero-copy', [
			heading(s.kicker, 'p', 'hero-kicker'),
			heading(`${escapeXml(s.headline_primary)}<span>${escapeXml(s.headline_secondary).replace(/\n/g, '<br>')}</span>`, 'h1'),
			paragraph(s.lead_text, 'hero-lead'),
			actions(button(s.primary_btn_text, s.primary_btn_link), button(s.secondary_btn_text, s.secondary_btn_link, 'alt')),
		]),
		imageWidget({ id: '', url: `${themeAssets}/medexos-homepage-hero-clean.png`, alt: 'Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings' }, 'panel hero-art mx-hero-clean-media mx-native-hero-image'),
	], { html_tag: 'section' });
}

function catalogueGrid(s) {
	const colsClass = s.columns && String(s.columns) !== '4' ? ` mx-cols-${s.columns}` : '';
	const cards = nativeContainer(`cards medexos-catalogue-grid${colsClass}`, CATALOGUES.map((cat) =>
		nativeContainer('card', [
			imageWidget({ id: '', url: `${muCovers}/${cat.coverFile}`, alt: `${cat.title} catalogue cover` }, 'mx-native-catalogue-cover'),
			nativeContainer('card-body', [
				s.show_edition_meta === 'yes' && heading(cat.editionMeta, 'span', 'spec-series-code'),
				heading(cat.title, 'h3'),
				paragraph(cat.summary),
				button(s.cta_label, { url: `/${cat.slug}/` }, 'link'),
			]),
		], { html_tag: 'article' })
	));

	if (s.subpage === 'yes') {
		return nativeContainer('portfolio portfolio-subpage mx-native', [
			...sectionIntro(s),
			cards,
		], { html_tag: 'section', _element_id: 'catalogues' });
	}

	return nativeContainer('portfolio mx-native', [
		nativeContainer('portfolio-head', [
			nativeContainer('portfolio-head-copy', sectionIntro(s)),
			s.show_hub_button === 'yes' && button('Catalogue downloads', { url: '/portfolio/' }, 'white'),
		]),
		cards,
	], { html_tag: 'section', _element_id: 'catalogues' });
}

function catalogueDetail(s) {
	const cat = CATALOGUES.find(({ slug }) => slug === s.catalogue_slug);
	return nativeContainer('mx-native mx-native-catalogue', [
		nativeContainer('catalogue-pillar-hero', [
			nativeContainer('mx-catalogue-intro', [
				breadcrumb([
					{ href: '/', label: 'Home' },
					{ href: '/portfolio/', label: 'Catalogues' },
					{ label: cat.title },
				]),
				heading(s.eyebrow, 'span', 'ref-kicker'),
				heading(`${cat.title}.`, 'h1'),
				paragraph(s.custom_intro, 'page-hero-lead'),
				paragraph(`Series: ${cat.codeSeries} · Edition: ${cat.editionMeta} · Supply: Wholesale, Distributor & Clinic Enquiries`, 'catalogue-spec-bar'),
				actions(
					button('Request Catalogue PDF', { url: '#request-catalogue' }),
					button('Request Quote', { url: `/contact/?enquiry=quote&catalogue=${cat.slug}` }, 'alt'),
					button('WhatsApp Enquiry', { url: BUSINESS.whatsappUrl, is_external: 'on' }, 'white', 'mx-button-no-arrow'),
				),
			]),
			imageWidget({ id: '', url: `${muCovers}/${cat.coverFile}`, alt: `${cat.title} catalogue cover` }, 'catalogue-cover-frame'),
		], { html_tag: 'section' }),
		featureCards({
			kicker: 'Verified inside this catalogue',
			heading: `Product groupings covered in ${cat.title}`,
			intro: 'Every grouping below reflects the actual instrument families and reference series documented in the approved Medexos PDF catalogue.',
			columns: 2,
			cards: cat.groups.map(({ code, title, detail }) => ({ tag: code, title, description: detail })),
		}),
		procurementSteps({
			kicker: 'Buyer preparation checklist',
			heading: `How to specify ${cat.shortTitle} orders without quotation delays`,
			steps: cat.checklist.map(({ step, title, detail }) => ({ step_code: `STEP ${step}`, title, description: detail })),
		}),
		featureCards({
			kicker: 'Supporting Procurement Guides',
			heading: 'Helpful Pre-Order Reading',
			columns: 2,
			cards: cat.relatedGuides.map((slug) => {
				const guide = SUPPORTING_GUIDES.find((item) => item.slug === slug);
				return { tag: 'Buying Guide', title: guide.title, description: guide.intro, link_label: 'Read procurement guide', link_url: { url: `/${slug}/` } };
			}),
		}),
	]);
}

function contactDetails(s) {
	const catalogueButton = button('Catalogue Downloads', { url: '/portfolio/' }, 'alt');
	const whatsappButton = button('WhatsApp Enquiry', { url: BUSINESS.whatsappUrl, is_external: 'on' }, 'navy', 'mx-button-no-arrow');
	const email = `<a href="mailto:${BUSINESS.email}">${BUSINESS.email}</a>`;
	const phone = `<a href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a>`;
	const addressHtml = `<address class="address-meta"><strong>${escapeXml(BUSINESS.name)}</strong><br>${escapeXml(BUSINESS.addressLine)}<br>${escapeXml(BUSINESS.city)} &ndash; ${escapeXml(BUSINESS.postalCode)}, ${escapeXml(BUSINESS.country)}<br>${phone} &middot; ${email}</address>`;
	const contactRows = [
		['fas fa-phone', 'Telephone & WhatsApp', phone],
		['fas fa-envelope', 'Email', email],
		['fas fa-map-marker-alt', 'Office & Manufacturing Location', escapeXml(BUSINESS.fullAddress)],
	].map(([icon, label, value]) => nativeContainer('mx-contact-icon-row', [
		mxWidget('icon', {
			selected_icon: { value: icon, library: 'fa-solid' },
			_css_classes: 'mx-native-contact-icon',
		}),
		nativeContainer('mx-native-contact-detail', [
			heading(label, 'span', 'mx-contact-icon-label'),
			textWidget(`<p>${value}</p>`, 'mx-contact-icon-val'),
		]),
	]));

	const media = (image, caption, className) => nativeContainer(className, [
		imageWidget(image),
		paragraph(caption, 'mx-contact-media-caption'),
	], { html_tag: 'figure' });
	const form = mxWidget('medexos-enquiry-form');

	switch (s.layout) {
		case 'contact_hero_card':
			return nativeContainer('mx-contact-split-hero mx-native', [
				nativeContainer('mx-contact-white-card', [
					breadcrumb([{ href: '/', label: 'Home' }, { label: 'Contact' }]),
					heading(s.kicker, 'span', 'ref-kicker'), heading(s.heading, 'h1'), paragraph(s.intro, 'page-hero-lead'),
					...contactRows, actions(whatsappButton, catalogueButton),
				]),
				media({ ...s.facility_image, alt: s.facility_alt }, s.facility_caption, 'mx-contact-media-card'),
			], { html_tag: 'section' });
		case 'owner_intro':
			return nativeContainer('subpage-section compact mx-native', [
				nativeContainer('mx-contact-owner-panel', [
					media({ ...s.owner_portrait, alt: s.owner_portrait_alt }, s.owner_portrait_caption, 'mx-owner-portrait-frame'),
					nativeContainer('mx-owner-intro-copy', [
						imageWidget({ ...s.brand_logo, alt: BUSINESS.shortName }, 'mx-owner-brand-logo'), heading(s.kicker, 'span', 'ref-kicker'),
						heading(s.owner_name), paragraph(s.owner_role, 'mx-owner-role'), paragraph(s.intro), paragraph(s.sub_body),
						actions(button('Send a Direct Enquiry', { url: '#enquiry-form' }), whatsappButton),
					]),
				]),
			], { html_tag: 'section' });
		case 'map_address':
			return nativeContainer('subpage-section compact mx-native', [
				nativeContainer('mx-contact-map-grid', [
					media({ ...s.map_image, alt: s.map_alt }, s.map_disclaimer, 'mx-contact-map-frame'),
					nativeContainer('mx-contact-address-card', [
						...sectionIntro(s),
						textWidget(addressHtml),
						paragraph(s.placeholder_note, 'mx-map-placeholder-note'),
						actions(
							button('Instagram', { url: BUSINESS.social.instagram, is_external: 'on' }, 'white', 'mx-button-no-arrow'),
							button('LinkedIn', { url: BUSINESS.social.linkedin, is_external: 'on' }, 'white', 'mx-button-no-arrow'),
						),
					]),
				]),
			], { html_tag: 'section' });
		case 'contact_form':
			return nativeContainer('subpage-section compact mx-native', [
				nativeContainer('contact-main-grid', [
					nativeContainer('panel content', [...sectionIntro(s), form]),
					nativeContainer('quote-action-card', [
						heading('Faster routing', 'span', 'ref-kicker'),
						heading('What helps us quote faster', 'h3'),
						paragraph('Share the details below so our Sialkot desk can respond with a complete, itemized commercial offer.'),
						textWidget('<ul class="quote-action-list"><li>Catalogue name and exact item codes (MRP, MTA, MLY, MLC, MPC, MI)</li><li>Required quantities per code or complete procedure tray count</li><li>Destination country and any required product documentation</li></ul>'),
						actions(button('Browse Catalogues', { url: '/portfolio/' }, 'white'), whatsappButton),
					]),
				]),
			], { html_tag: 'section', _element_id: 'enquiry-form' });
		case 'cta_band':
			return nativeContainer('ref-contact mx-native', [
				nativeContainer('ref-contact-panel', [
					nativeContainer('mx-contact-cta-intro', sectionIntro(s)),
					nativeContainer('mx-contact-cta-actions', [
						heading(s.sub_heading, 'h3'), paragraph(s.sub_body),
						actions(whatsappButton, button('Contact & Quote', { url: '/contact/' }, 'white'), button(BUSINESS.phone, { url: BUSINESS.phoneHref }, 'white', 'mx-button-no-arrow')),
					]),
				]),
			], { html_tag: 'section', _element_id: 'contact' });
	}
}

function nativeEditorialContent(nodes) {
	const builders = {
		'medexos-hero': hero,
		'medexos-image-content': imageContent,
		'medexos-feature-cards': featureCards,
		'medexos-procurement-steps': procurementSteps,
		'medexos-catalogue-grid': catalogueGrid,
		'medexos-catalogue-detail': catalogueDetail,
		'medexos-contact-details': contactDetails,
	};
	return nodes.map((node) => {
		const build = builders[node.widgetType];
		if (build) return build(node.settings) || node;
		if (node.elements.length) node.elements = nativeEditorialContent(node.elements);
		return node;
	});
}

/* ---------- Reusable Block Builders (9 Editable Copy Blocks) ---------- */

function buildBlockHero() {
	return [
		section([
			mxWidget('medexos-hero', {
				kicker: 'Your partner for surgical instruments and manufacturing enquiries.',
				headline_primary: 'MEDEXOS.',
				headline_secondary: 'surgical\ninstruments.',
				lead_text:
					'Explore seven dedicated surgical instrument and veterinary orthopedic catalogues, backed by responsive specification and wholesale B2B support from Sialkot.',
				primary_btn_text: 'Who we are',
				primary_btn_link: { url: '/who-we-are/' },
				secondary_btn_text: 'Catalogue downloads',
				secondary_btn_link: { url: '/portfolio/' },
				use_global_hero: 'yes',
				focal_desktop_override: 'inherit',
				focal_mobile_override: 'inherit',
			}),
		]),
	];
}

function buildBlockAbout() {
	return [
		section([
			mxWidget('medexos-image-content', {
				variant: 'intro_split',
				kicker: 'What we do',
				heading: 'Our dedication is to surgical instrumentation.',
				body_primary:
					'Medexos Surgical Enterprises supplies surgical instruments and veterinary orthopedic implants across seven dedicated catalogue lines. We work directly with clinical buyers, hospital procurement teams, and international distributors to review item codes, materials, and supply requirements.',
				body_secondary:
					'From individual specialty catalogues to ongoing wholesale, bulk order, and private-label discussions, our team in Sialkot is ready to assist.',
				meta_strip: '7 Specialty Catalogues | Human & Veterinary Ranges | Wholesale & B2B Supply',
				image: { id: '', url: `${themeAssets}/manufacturing-precision.jpg` },
				image_alt: 'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
				primary_btn_text: 'For professionals',
				primary_btn_link: { url: '/for-professionals/' },
				primary_btn_style: 'navy',
				secondary_btn_text: 'For B2B / Sales',
				secondary_btn_link: { url: '/for-b2b-sales/' },
			}),
		]),
	];
}

function buildBlockProfessionals() {
	return [
		section([
			mxWidget('medexos-image-content', {
				variant: 'audience_right',
				section_heading: 'For Professionals',
				number_badge: '01',
				heading: 'Supporting the people who use our instruments.',
				body_primary:
					'Browse our instrument ranges across orthopedic spine, ophthalmic microsurgery, plastic surgery, laryngoscopes, liposuction cannulas, retractor systems, and veterinary orthopedic implants.',
				checklist: [
					repItem({ text: 'Seven specialty product catalogues' }),
					repItem({ text: 'Item-code and material reference sheets' }),
					repItem({ text: 'Direct specification support' }),
				],
				image: { id: '', url: `${themeAssets}/healthcare-professional.jpg` },
				image_alt: 'Healthcare professional in clinical coat with stethoscope',
				primary_btn_text: 'Learn more',
				primary_btn_link: { url: '/for-professionals/' },
				primary_btn_style: 'alt',
			}),
		]),
	];
}

function buildBlockB2b() {
	return [
		section([
			mxWidget('medexos-image-content', {
				variant: 'audience_left',
				section_heading: 'For B2B / Sales',
				number_badge: '02',
				heading: 'Your partner for surgical instrument enquiries.',
				body_primary:
					'Looking for a dependable surgical instrument manufacturer and wholesale supplier? Explore our commercial partnership model or request quotations for bulk and distributor supply.',
				checklist: [
					repItem({ text: 'Wholesale and distributor quotations' }),
					repItem({ text: 'Complete specialty catalogue PDFs' }),
					repItem({ text: 'Structured B2B & OEM enquiries' }),
				],
				image: { id: '', url: `${themeAssets}/b2b-consultant.jpg` },
				image_alt: 'Medical equipment B2B consultant in a surgical instruments showroom',
				primary_btn_text: 'B2B Partnerships',
				primary_btn_link: { url: '/b2b-partnerships/' },
				primary_btn_style: 'white',
				secondary_btn_text: 'For B2B / Sales',
				secondary_btn_link: { url: '/for-b2b-sales/' },
			}),
		]),
	];
}

function buildBlockCatalogueGrid(overrides = {}) {
	return [
		section([
			mxWidget('medexos-catalogue-grid', {
				kicker: 'Explore our portfolio',
				heading: 'Our catalogues.',
				intro:
					'Open any of our seven dedicated catalogue pages to inspect verified product groupings, request the approved PDF catalogue by email, or submit a quotation request.',
				show_hub_button: 'yes',
				columns: '4',
				columns_tablet: '2',
				columns_mobile: '1',
				show_edition_meta: 'no',
				cta_label: 'View catalogue & request PDF',
				...overrides,
			}),
		]),
	];
}

function buildBlockCatalogueRequest(slug = 'auto') {
	return [
		section([
			mxWidget('medexos-request-catalogue-form', {
				catalogue_slug: slug,
				show_quote_panel: 'yes',
				quote_panel_heading: 'Ready for Bulk or Distributor Pricing?',
				quote_panel_body:
					'Already have your catalogue reference codes and quantities? Skip straight to a written wholesale quotation or message our Sialkot export desk on WhatsApp.',
			}),
		]),
	];
}

function buildBlockContactCta(copy = {}) {
	return [
		section([
			mxWidget('medexos-contact-details', {
				layout: 'cta_band',
				kicker: 'Feel free to send us a request',
				heading: "Have a question?\nWe're here to help.",
				intro:
					'Reach our Sialkot team via WhatsApp, telephone, email, or our structured Contact & Quotation page for approved catalogues, product specifications, and B2B pricing.',
				sub_heading: "Let's talk about your requirements.",
				sub_body:
					'Share your catalogue item codes, target quantities, or destination market and our team will respond directly.',
				...copy,
				show_whatsapp: 'yes',
				show_address: 'yes',
			}),
		]),
	];
}

function buildBlockHeader() {
	return [
		section([
			mxWidget('medexos-header', {
				menu_slug: '',
				show_top_bar: 'yes',
				show_social_icons: 'yes',
				show_catalogue_btn: 'yes',
				show_whatsapp_btn: 'yes',
				sticky_header: 'yes',
			}),
		]),
	];
}

function buildBlockFooter() {
	return [
		section([
			mxWidget('medexos-footer', {
				use_widget_areas: 'yes',
				columns: '4',
				show_contact: 'yes',
			}),
		]),
	];
}

/* ---------- Full Page Builders (29 Pages) ---------- */

function buildHomePage() {
	return [
		...buildBlockHero(),
		...buildBlockAbout(),
		...buildBlockProfessionals(),
		...buildBlockB2b(),
		...buildBlockCatalogueGrid(),
		...buildBlockContactCta(),
	];
}

function buildWhoWeArePage() {
	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: 'About Medexos' }],
			kicker: 'Who we are',
			title: 'Medexos Surgical Enterprises.',
			lead: 'Based in Sialkot, Pakistan, Medexos Surgical Enterprises supplies precision surgical instruments and veterinary orthopedic implants across seven specialized product catalogues — built around transparent communication, item-level documentation, and reliable B2B collaboration.',
			mediaUrl: `${themeAssets}/manufacturing-precision.jpg`,
			mediaAlt: 'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
			mediaClass: 'center-crop',
			buttons: [
				button('Catalogue downloads', { url: '/portfolio/' }),
				button('Quality practices', { url: '/quality/' }, 'white'),
			],
		}),
		cardsGridSection({
			kicker: 'Three core principles',
			headingText: 'How we approach surgical instrumentation and buyer support.',
			gridClass: 'pillars-grid',
			cards: [
				{
					num: '01',
					title: 'Seven Focused Specialties',
					description:
						'Dedicated product catalogues spanning Orthopedic Spinal, Titanium Ophthalmic, Laryngoscopes, Liposuction Cannulas, Plastic Surgery, Retractor Systems, and Veterinary Orthopedic Implants.',
				},
				{
					num: '02',
					title: 'Specification-First Quoting',
					description:
						'Every enquiry is reviewed against verified item codes, material grades (such as AISI 304 stainless steel, titanium, and Tungsten Carbide inserts), and buyer documentation needs.',
				},
				{
					num: '03',
					title: 'Direct Sialkot Access',
					description:
						`Direct communication with our office at ${BUSINESS.fullAddress} via email, telephone, and WhatsApp — no intermediary delays.`,
				},
			],
		}),
		section([
			mxWidget('medexos-image-content', {
				variant: 'audience_right',
				in_subpage: 'yes',
				panel_soft: 'yes',
				image_contain: 'yes',
				number_badge: '',
				section_heading: '',
				kicker: 'Capabilities & commercial scope',
				heading: 'Built for both clinical teams and international distributors.',
				checklist: [
					repItem({ text: 'Seven structured PDF catalogues with exact item-code reference tables' }),
					repItem({ text: 'Bulk wholesale, distributor onboarding, and private-label enquiries' }),
					repItem({ text: 'Item-specific product documentation and compatibility verification' }),
					repItem({ text: 'Human healthcare and small-animal veterinary orthopedic ranges' }),
				],
				image: { id: '', url: `${themeAssets}/surgical-instruments-blueprint.jpg` },
				image_alt: 'Technical engineering blueprint of Medexos surgical instruments',
				primary_btn_text: 'For Professionals',
				primary_btn_link: { url: '/for-professionals/' },
				primary_btn_style: 'navy',
				secondary_btn_text: 'For B2B / Sales',
				secondary_btn_link: { url: '/for-b2b-sales/' },
			}),
		]),
		...buildBlockContactCta({
			heading: 'Want to discuss our capabilities?',
			intro: 'Reach Medexos Surgical Enterprises in Sialkot directly to review our instrument ranges or initiate a trade discussion.',
		}),
	];
}

function buildForProfessionalsPage() {
	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: 'For Professionals' }],
			kicker: 'For Healthcare & Veterinary Professionals',
			title: 'Instruments built around clinical requirements.',
			lead: 'Explore seven specialty surgical catalogues covering human healthcare and veterinary orthopedic procedures, review exact item dimensions and edge grades, and request specification details directly from Medexos.',
			mediaUrl: `${themeAssets}/healthcare-professional.jpg`,
			mediaAlt: 'Healthcare professional in clinical coat with stethoscope',
			mediaClass: '',
			buttons: [
				button('Catalogue downloads', { url: '/portfolio/' }),
				button('Request product info', { url: '/contact/?enquiry=specification' }, 'white'),
			],
		}),
		cardsGridSection({
			kicker: 'Clinical enquiry workflow',
			headingText: 'Four clear steps from specialty selection to instrument delivery.',
			gridClass: 'steps-grid',
			cards: [
				{
					num: '01',
					title: 'Select Specialty',
					description: 'Open the matching catalogue page for orthopedic spine, ophthalmic, airway, aesthetic, retractor, or veterinary sets.',
				},
				{
					num: '02',
					title: 'Inspect Codes',
					description: 'Request the approved PDF catalogue by email and verify bite sizes, tip widths, hub fittings, or blade profiles.',
				},
				{
					num: '03',
					title: 'Confirm Variants',
					description: 'Check straight vs. curved tips, edge tiers (Supercut / TC), locking options, and compatibility in writing.',
				},
				{
					num: '04',
					title: 'Request Quotation',
					description: 'Submit your itemized reference list via our Contact page or WhatsApp for a written quotation and documentation pack.',
				},
			],
		}),
		cardsGridSection({
			kicker: 'Specialty catalogue directory',
			headingText: 'Explore all seven clinical & veterinary ranges.',
			gridClass: 'disciplines-grid',
			compact: true,
			kind: 'discipline',
			cards: CATALOGUES.map((c) => ({
				tag: c.codeSeries,
				title: c.title,
				description: c.summary,
				link_label: 'Open catalogue page',
				link_url: { url: `/${c.slug}/` },
			})),
			afterActions: [
				button('Open Catalogue Hub', { url: '/portfolio/' }),
				button('Read Surgical Buying Guide', { url: '/surgical-instrument-buying-guide/' }, 'white'),
			],
		}),
		...buildBlockContactCta({
			heading: 'Need details on a specific instrument pattern?',
			intro: 'Send us the catalogue reference code or clinical description via WhatsApp, phone, or our Contact page.',
		}),
	];
}

function buildForB2bSalesPage() {
	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: 'For B2B / Sales' }],
			kicker: 'For Distributors, Procurement & Wholesale Buyers',
			title: 'B2B surgical instrument wholesale & commercial supply.',
			lead: 'Medexos Surgical Enterprises supports regional distributors, hospital tenders, and OEM buyers with direct factory communication from Sialkot, complete PDF catalogues, and structured item-level quotations.',
			mediaUrl: `${themeAssets}/b2b-consultant.jpg`,
			mediaAlt: 'Medical equipment B2B consultant in a surgical instruments showroom',
			mediaClass: '',
			buttons: [
				button('Start a B2B partnership', { url: '/b2b-partnerships/' }),
				button('Request wholesale quote', { url: '/contact/?enquiry=quote' }, 'white'),
			],
		}),
		cardsGridSection({
			kicker: 'What we offer trade buyers',
			headingText: 'Structured commercial support for distributors and institutional procurement.',
			gridClass: 'pillars-grid',
			cards: [
				{
					num: '01',
					title: 'Wholesale & Bulk Orders',
					description: 'Line-item quotations across individual reference codes, complete surgical trays, and recurring regional distributor restock orders.',
				},
				{
					num: '02',
					title: 'Private-Label & OEM Enquiries',
					description: 'Share your target specification, packaging, and marking preferences so our team can confirm feasible configurations in writing.',
				},
				{
					num: '03',
					title: 'Tender & Documentation Coordination',
					description: 'Request available product specifications, labelling information, and supporting documentation matched to your exact quoted item list.',
				},
			],
		}),
		nativeContainer('subpage-section compact mx-native', [
			nativeContainer('surface-card soft surface-card-lg', [
				heading('How a B2B enquiry moves forward', 'span', 'ref-kicker'),
				heading('From catalogue shortlist to written commercial offer.'),
				textWidget(
					`<ul class="checks">${[
						'Shortlist your priority specialty catalogues in the Medexos Product Portfolio',
						'Share destination market, customer channel, and itemized reference codes',
						'Confirm material grades, packaging, and documentation requirements',
						'Receive a written quotation and evaluation schedule directly from Sialkot',
					]
						.map((t) => `<li>${escapeXml(t)}</li>`)
						.join('')}</ul>`
				),
				actions(
					button('Explore B2B Partnerships', { url: '/b2b-partnerships/' }),
					button('Read Distributor Guide', { url: '/surgical-instrument-distributor-guide/' }, 'white'),
					button('Catalogue Downloads', { url: '/portfolio/' }, 'white'),
				),
			]),
		], { html_tag: 'section' }),
		...buildBlockContactCta({
			heading: 'Planning a wholesale or distributor order?',
			intro: 'Send your itemized requirements through our Contact page or message us directly on WhatsApp.',
		}),
	];
}

function buildB2bPartnershipsPage() {
	return [
		pageHero({
			crumbs: [
				{ href: '/', label: 'Home' },
				{ href: '/for-b2b-sales/', label: 'For B2B / Sales' },
				{ label: 'B2B Partnerships' },
			],
			kicker: 'B2B Partnerships',
			title: 'Start a commercial distribution partnership with Medexos.',
			lead: 'A direct, focused entry point for regional surgical distributors, importers, and procurement partners evaluating Medexos Surgical Enterprises for recurring instrument and veterinary implant supply.',
			mediaUrl: `${themeAssets}/b2b-consultant.jpg`,
			mediaAlt: 'Medical equipment B2B consultant in a surgical instruments showroom',
			mediaClass: '',
			buttons: [
				button('Request partnership review', { url: '/contact/?enquiry=partnership' }),
				button('WhatsApp Enquiry', { url: BUSINESS.whatsappUrl, is_external: 'on' }, 'white', 'mx-button-no-arrow'),
			],
		}),
		nativeContainer('subpage-section mx-native', [
			nativeContainer('two-col-grid', [
				nativeContainer('surface-card', [
					heading('Why partner with Medexos', 'span', 'ref-kicker'),
					heading('Direct manufacturer access across seven product lines.', 'h3'),
					textWidget(
						`<ul class="checks">${[
							'Single point of contact in Sialkot for quotes, catalogues, and documentation',
							'Seven complete specialty PDFs spanning human surgical & veterinary orthopedic ranges',
							'Transparent item-code quoting for repeat distributor stock orders',
							'Direct WhatsApp, telephone, and email follow-up',
						]
							.map((t) => `<li>${escapeXml(t)}</li>`)
							.join('')}</ul>`
					),
				], { html_tag: 'article' }),
				nativeContainer('surface-card soft', [
					heading('What to share first', 'span', 'ref-kicker'),
					heading('Introduce your market and priority ranges.', 'h3'),
					paragraph(
						'Include your company name, country/region, priority Medexos catalogues, and estimated initial order scope. Our commercial team will respond directly with catalogue access and next steps.'
					),
					actionsBottom(
						button('Open Contact Form', { url: '/contact/?enquiry=partnership' }),
						button('For B2B / Sales', { url: '/for-b2b-sales/' }, 'white'),
						button('Product Portfolio', { url: '/portfolio/' }, 'white'),
					),
				], { html_tag: 'article' }),
			]),
		], { html_tag: 'section' }),
		...buildBlockContactCta({
			heading: 'Ready to evaluate a Medexos distribution partnership?',
			intro: 'Message our team on WhatsApp or send a structured partnership enquiry on the Contact page.',
		}),
	];
}

function buildQualityCertificatesSection() {
	const certPlaceholder = `${themeAssets}/certificates/certificate-placeholder.svg`;
	const slots = [
		{
			title: 'ISO 9001 Certificate',
			desc: 'Quality management system certificate',
		},
		{
			title: 'ISO 13485 Certificate',
			desc: 'Medical devices quality management system certificate',
		},
		{
			title: 'CE Declaration of Conformity',
			desc: 'Product conformity documentation',
		},
		{
			title: 'SIMAP Membership',
			desc: 'Association membership document',
		},
		{
			title: 'SCCI Membership',
			desc: 'Chamber membership document',
		},
		{
			title: 'FDA / cGMP',
			desc: 'Supporting manufacturing documentation',
		},
	];

	return nativeContainer('subpage-section compact mx-native', [
		nativeContainer('mx-cert-library', [
			nativeContainer('mx-cert-library-head', [
				heading('Documentation Library', 'span', 'ref-kicker'),
				heading('Certificates & Supporting Documents', 'h2'),
				paragraph('Certificate scans and supporting documents.'),
			]),
			nativeContainer('mx-cert-grid', slots.map((slot) =>
				nativeContainer('mx-cert-card', [
					imageWidget({ id: '', url: certPlaceholder, alt: `${slot.title} document placeholder` }),
					heading(slot.title, 'h3'),
					paragraph(slot.desc),
				], { html_tag: 'article' })
			)),
		]),
	], { html_tag: 'section' });
}

function buildQualityPage() {
	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: 'Quality' }],
			kicker: 'Quality & Documentation',
			title: 'Built on specification accuracy and transparent product records.',
			lead: 'Medexos Surgical Enterprises supports clinical and B2B procurement teams with clearly coded catalogues, verified material callouts across our product lines, and direct documentation follow-up against quoted item references.',
			mediaUrl: `${themeAssets}/manufacturing-precision.jpg`,
			mediaAlt: 'Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments',
			mediaClass: 'center-crop',
			buttons: [
				button('Request documentation', { url: '/contact/?enquiry=documentation' }),
				button('Documentation guide', { url: '/surgical-instrument-documentation-guide/' }, 'white'),
			],
		}),
		nativeContainer('subpage-section compact mx-native', [
			nativeContainer('quote-band', [
				heading('Our quality principle', 'span', 'ref-kicker'),
				heading('“Reliable surgical procurement begins when every item code, material grade, and documentation requirement is confirmed clearly in writing before an order is placed.”', 'blockquote', 'mx-quote-headline'),
				paragraph('We verify material callouts, dimensional references, and available product records directly against each item quoted for your destination market.'),
			]),
		], { html_tag: 'section' }),
		cardsGridSection({
			kicker: 'Verified catalogue practices',
			headingText: 'Material specifications and documentation transparency across our ranges.',
			gridClass: 'pillars-grid',
			compact: true,
			cards: [
				{
					num: '01',
					title: 'Documented Catalogue Specs',
					description:
						'Our catalogues specify concrete technical details where published — including titanium ophthalmic micro-forceps, AISI 304 ISO 7376 compatible laryngoscopes, Tungsten Carbide and Supercut scissors, and sharpness-tested Kerrison bone punches.',
				},
				{
					num: '02',
					title: 'Item-Level Documentation',
					description:
						'Procurement and quality teams can request product specifications, labelling details, and available compliance records tied directly to the item codes and destination market on their quotation.',
				},
				{
					num: '03',
					title: 'Written Compatibility Checks',
					description:
						'For modular assemblies such as retractor frames/blades, cannula hub connectors, and veterinary TTA implant sets, our team confirms fitting and sizing compatibility in writing prior to dispatch.',
				},
			],
		}),
		buildQualityCertificatesSection(),
		...buildBlockContactCta({
			heading: 'Need product specifications or compliance documentation?',
			intro: 'Send your shortlisted item codes and destination market to receive direct documentation guidance from Medexos.',
		}),
	];
}

function buildPortfolioPage() {
	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: 'Catalogue Downloads' }],
			kicker: 'Catalogue Downloads Hub',
			title: 'Seven surgical instrument catalogues.',
			lead: 'Browse our complete portfolio covering human surgical specialties and veterinary orthopedic implants. Select any catalogue below to inspect verified product groupings, request the approved PDF link by email, or submit a quotation enquiry.',
			mediaUrl: `${themeAssets}/surgical-instruments-blueprint.jpg`,
			mediaAlt: 'Technical engineering blueprint of Medexos surgical instruments',
			mediaClass: 'contain',
			buttons: [
				button('Request wholesale quote', { url: '/contact/?enquiry=quote' }),
				button('WhatsApp Enquiry', { url: BUSINESS.whatsappUrl, is_external: 'on' }, 'white', 'mx-button-no-arrow'),
			],
		}),
		...buildBlockCatalogueGrid({
			subpage: 'yes',
			kicker: 'Available editions',
			heading: 'Request any Medexos PDF catalogue.',
			intro: 'Every Medexos catalogue has its own dedicated page with item-code families, procurement checklists, direct PDF email delivery, and quotation links.',
			show_hub_button: 'no',
		}),
		cardsGridSection({
			kicker: 'Supporting procurement resources',
			headingText: 'Practical buying & documentation guides.',
			gridClass: 'guides-strip',
			compact: true,
			kind: 'guide',
			cards: SUPPORTING_GUIDES.map((g) => ({
				tag: 'Buying Guide',
				title: g.title,
				description: g.intro,
				link_label: 'Read guide',
				link_url: { url: `/${g.slug}/` },
			})),
		}),
		...buildBlockContactCta({
			heading: 'Looking for a specific instrument or bulk pricing?',
			intro: 'Contact Medexos Surgical Enterprises with your catalogue codes or target specialty requirements.',
		}),
	];
}

function buildContactPage() {
	return [
		section([
			mxWidget('medexos-contact-details', {
				layout: 'contact_hero_card',
				kicker: 'Direct Communication',
				heading: 'Contact.',
				intro:
					'Reach Medexos Surgical Enterprises directly for approved specialty catalogue PDFs, item-level specifications, wholesale bulk quotations, and international distribution discussions.',
				facility_image: { id: '', url: `${themeAssets}/medexos-factory-concept.png` },
				facility_alt:
					'Conceptual architectural illustration of a modern precision surgical instrument manufacturing facility (concept visual only)',
				facility_caption:
					'Conceptual architectural visual for Medexos — not an actual photograph of the premises.',
				show_whatsapp: 'yes',
				show_address: 'yes',
			}),
		]),
		section([
			mxWidget('medexos-contact-details', {
				layout: 'owner_intro',
				kicker: 'Direct Leadership & Accountability',
				owner_name: 'Muhammad Omer',
				owner_role: 'Owner · Medexos Surgical Enterprises',
				intro:
					'Medexos Surgical Enterprises is built around direct, accountable communication from Sialkot across all seven human surgical and veterinary orthopedic catalogues.',
				sub_body:
					'Whether you are a hospital procurement specialist, clinician, or regional distributor evaluating repeat supply, our office reviews item codes, material specifications, and written quotations directly without intermediary delays.',
				owner_portrait: { id: '', url: `${themeAssets}/muhammad-omer-portrait.png` },
				owner_portrait_alt: 'Portrait of Muhammad Omer, Owner of Medexos Surgical Enterprises',
				owner_portrait_caption: '',
				show_brand_logo: 'yes',
				brand_logo: { id: '', url: `${themeAssets}/logo.png` },
				show_whatsapp: 'yes',
				show_address: 'yes',
			}),
		]),
		section([
			mxWidget('medexos-contact-details', {
				layout: 'map_address',
				kicker: 'Manufacturing & Trade Office',
				heading: 'Kotli Loharan, Sialkot',
				map_image: { id: '', url: `${themeAssets}/medexos-map-placeholder.png` },
				map_alt:
					'Visual placeholder map showing Kotli Loharan, Sialkot with an unverified Medexos pin (not for directions)',
				map_disclaimer:
					'Visual map placeholder — pin location near Kotli Loharan is unverified and not for directions.',
				placeholder_note:
					'Visual placeholder only: the Medexos pin shown near Kotli Loharan is unverified and must not be used for directions. A directions link will only be enabled once exact premises coordinates are confirmed.',
				verified_maps_url: { url: '' },
				show_whatsapp: 'yes',
				show_address: 'yes',
			}),
		]),
		section([
			mxWidget('medexos-contact-details', {
				layout: 'contact_form',
				kicker: 'Write to us',
				heading: 'Send a quotation or product enquiry',
				intro:
					'Select your enquiry type and relevant catalogue range below. Include reference codes, quantities, and destination market if you are requesting a written commercial quotation.',
				show_whatsapp: 'yes',
				show_address: 'yes',
			}),
		]),
	];
}

function buildPublishedLegalPage(title, introLead, sectionsHtml, missingItems) {
	const missingList = missingItems.map((item) => `<li>${item}</li>`).join('');
	const legalWidgets = [...sectionsHtml.matchAll(/<h2>(.*?)<\/h2>|<p>(.*?)<\/p>/gs)].map(([, hTitle, body]) =>
		hTitle ? heading(hTitle) : textWidget(`<p>${body}</p>`)
	);

	return [
		pageHero({
			crumbs: [{ href: '/', label: 'Home' }, { label: title }],
			kicker: 'Published for staging review',
			title,
			lead: introLead,
			singleCol: true,
		}),
		nativeContainer('subpage-section compact mx-native', [
			nativeContainer('staging-completion-note', [
				textWidget(`<strong>Details to Complete Before Live Deployment</strong><ul>${missingList}</ul>`),
			]),
			nativeContainer('legal-doc', legalWidgets, { html_tag: 'article' }),
		], { html_tag: 'section' }),
	];
}

function buildCataloguePillarPage(cat) {
	return [
		section([
			mxWidget('medexos-catalogue-detail', {
				catalogue_slug: cat.slug,
				eyebrow: 'Commercial Surgical Catalogue',
				custom_intro: cat.commercialIntro,
				show_groups: 'yes',
				show_checklist: 'yes',
				show_related_guides: 'yes',
				quote_btn_label: 'Request Quote for This Range',
			}),
		]),
		...buildBlockCatalogueRequest(cat.slug),
		...buildBlockContactCta(),
	];
}

function buildSupportingGuidePage(guide) {
	return [
		section([
			mxWidget('medexos-procurement-steps', {
				kicker: 'Medexos Procurement Guide',
				heading: guide.title,
				intro: guide.intro,
				columns: '4',
				columns_tablet: '2',
				columns_mobile: '1',
				steps: guide.steps.map((s, idx) =>
					repItem({
						step_code: `STEP 0${idx + 1}`,
						title: s,
						description: guide.sections[idx] ? guide.sections[idx].body : '',
					})
				),
			}),
		]),
		section([
			mxWidget('medexos-feature-cards', {
				kicker: 'Detailed Guidance',
				heading: 'Key Considerations for Buyers',
				columns: '2',
				columns_tablet: '2',
				columns_mobile: '1',
				cards: guide.sections.map((sec, idx) =>
					repItem({
						tag: `0${idx + 1}`,
						title: sec.heading,
						description: sec.body,
					})
				),
			}),
		]),
		section([
			mxWidget('medexos-feature-cards', {
				kicker: 'Next Actions',
				heading: 'Related Medexos Catalogues & Pages',
				columns: '3',
				columns_tablet: '2',
				columns_mobile: '1',
				cards: guide.relatedLinks.map((lnk, idx) =>
					repItem({
						tag: `LINK 0${idx + 1}`,
						title: lnk.label,
						description: 'Open this Medexos page directly to review specifications or request a quotation.',
						link_label: 'Open Page',
						link_url: { url: lnk.href },
					})
				),
			}),
		]),
		...buildBlockContactCta(),
	];
}

function buildFallbackHtmlForGuide(guide) {
	const stepsHtml = guide.steps.map((s) => `<li>${escapeXml(s)}</li>`).join('');
	const secHtml = guide.sections.map((s) => `<h2>${escapeXml(s.heading)}</h2><p>${escapeXml(s.body)}</p>`).join('');
	const linksHtml = guide.relatedLinks
		.map((l) => `<li><a href="${escapeXml(l.href)}">${escapeXml(l.label)}</a></li>`)
		.join('');
	return `<p>${escapeXml(guide.intro)}</p><figure class="medexos-seo-flow"><figcaption>At a glance</figcaption><ol>${stepsHtml}</ol></figure>${secHtml}<h2>Related Medexos pages</h2><ul>${linksHtml}</ul>`;
}

function buildFallbackHtmlForCatalogue(cat) {
	const groupsHtml = cat.groups
		.map((g) => `<li><strong>${escapeXml(g.title)}</strong> (${escapeXml(g.code)}): ${escapeXml(g.detail)}</li>`)
		.join('');
	return `<p>${escapeXml(cat.commercialIntro)}</p><ul>${groupsHtml}</ul>[medexos_catalogue id="${escapeXml(cat.slug)}"]`;
}

/* ---------- Master Inventory Assembly ---------- */

function buildReleaseInventory(qualityCards) {
	const mainPages = [
		{
			slug: 'home',
			title: 'Home',
			status: 'publish',
			templateFile: 'home.json',
			rank_math: {
				title: 'Surgical Instruments Supplier & Manufacturer | Medexos',
				description:
					'Explore seven Medexos surgical instrument catalogues for human healthcare and veterinary specialties. Request catalogues or B2B wholesale quotations directly.',
				focus_keyword: 'surgical instruments supplier',
			},
			content_html:
				'<p>Medexos Surgical Enterprises — Surgical instruments and veterinary orthopedic implants across seven dedicated catalogues.</p>[medexos_catalogues]',
			build: buildHomePage,
		},
		{
			slug: 'who-we-are',
			title: 'About Medexos',
			status: 'publish',
			templateFile: 'who-we-are.json',
			rank_math: {
				title: 'About Medexos Surgical Enterprises | Sialkot Manufacturer',
				description:
					'Learn about Medexos Surgical Enterprises in Sialkot, Pakistan—our surgical instrument portfolio, quality approach, and direct B2B and clinical support.',
				focus_keyword: 'Medexos Surgical Enterprises',
			},
			content_html:
				'<p>Medexos Surgical Enterprises operates from Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan, supplying seven dedicated surgical instrument and veterinary orthopedic implant catalogues.</p>',
			build: buildWhoWeArePage,
		},
		{
			slug: 'for-professionals',
			title: 'For Professionals',
			status: 'publish',
			templateFile: 'for-professionals.json',
			rank_math: {
				title: 'Surgical Instruments for Healthcare Professionals | Medexos',
				description:
					'Browse Medexos surgical instrument catalogues by specialty for human and veterinary practice. Request item specifications, catalogues, or direct clinical support.',
				focus_keyword: 'surgical instruments for professionals',
			},
			content_html:
				'<p>Explore Medexos specialty surgical instrument catalogues for clinics, hospitals, and veterinary orthopedic professionals.</p>',
			build: buildForProfessionalsPage,
		},
		{
			slug: 'for-b2b-sales',
			title: 'For B2B / Sales',
			status: 'publish',
			templateFile: 'for-b2b-sales.json',
			rank_math: {
				title: 'B2B Surgical Instruments Wholesale & OEM Supply | Medexos',
				description:
					'Partner with Medexos Surgical for bulk wholesale orders, distributor catalogue supply, and custom specification enquiries across seven surgical ranges.',
				focus_keyword: 'B2B surgical instruments wholesale',
			},
			content_html:
				'<p>Wholesale surgical instruments, bulk quotations, and distributor supply from Medexos Surgical Enterprises in Sialkot.</p>',
			build: buildForB2bSalesPage,
		},
		{
			slug: 'b2b-partnerships',
			title: 'B2B Partnerships',
			status: 'publish',
			templateFile: 'b2b-partnerships.json',
			rank_math: {
				title: 'Surgical Instrument Distributor Partnerships | Medexos',
				description:
					'Start a commercial distribution partnership with Medexos Surgical Enterprises. Share your target markets, priority ranges, and volume forecasts for evaluation.',
				focus_keyword: 'surgical instrument distributor',
			},
			content_html:
				'<p>Explore regional distribution partnerships across seven dedicated Medexos surgical and veterinary orthopedic catalogues.</p>',
			build: buildB2bPartnershipsPage,
		},
		{
			slug: 'quality',
			title: 'Quality',
			status: 'publish',
			templateFile: 'quality.json',
			rank_math: {
				title: 'Surgical Instrument Quality & Documentation | Medexos',
				description:
					'Review Medexos quality practices, instrument material specifications, and how procurement teams request product documentation against quoted references.',
				focus_keyword: 'surgical instrument quality documentation',
			},
			content_html:
				'<p>Review Medexos material specifications, written mechanical compatibility confirmation, and item-level product documentation requests.</p>',
			build: buildQualityPage,
		},
		{
			slug: 'portfolio',
			title: 'Product Portfolio / Catalogues',
			status: 'publish',
			templateFile: 'portfolio.json',
			rank_math: {
				title: 'Surgical Instrument Catalogues & Downloads | Medexos',
				description:
					'Browse and request all seven Medexos surgical instrument catalogues: orthopedic spinal, ophthalmic, laryngoscopes, liposuction, plastic surgery, retractors, and vet.',
				focus_keyword: 'surgical instrument catalogues',
			},
			content_html:
				'<p>Browse all seven Medexos surgical instrument and veterinary orthopedic catalogues.</p>[medexos_catalogues]',
			build: buildPortfolioPage,
		},
		{
			slug: 'contact',
			title: 'Contact',
			status: 'publish',
			templateFile: 'contact.json',
			rank_math: {
				title: 'Contact Medexos Surgical Enterprises | Request Quote',
				description:
					'Contact Medexos Surgical Enterprises in Sialkot by phone, email, WhatsApp, or enquiry form for catalogue requests, bulk orders, and commercial quotations.',
				focus_keyword: 'contact Medexos Surgical',
			},
			content_html:
				'<p>Contact Medexos Surgical Enterprises at +92 329 6324928 or info@medexossurgical.com.</p>[medexos_contact_form]',
			build: buildContactPage,
		},
		{
			slug: 'legal-notice',
			title: 'Legal Notice',
			status: 'publish',
			templateFile: 'legal-notice.json',
			rank_math: {
				title: 'Legal Notice | Medexos Surgical Enterprises',
				description: 'Website publisher and legal notice details for Medexos Surgical Enterprises.',
				focus_keyword: '',
			},
			content_html:
				'<p>Legal Notice for Medexos Surgical Enterprises (Owner: Muhammad Omer), Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan. Complete statutory registration details before live deployment.</p>',
			build: () =>
				buildPublishedLegalPage(
					'Legal Notice',
					'Website publisher identification and legal information for Medexos Surgical Enterprises. Published for staging review; complete the statutory fields below before live deployment.',
					`<h2>1. Publisher &amp; Business Information</h2><p><strong>${BUSINESS.name}</strong><br>Owner: Muhammad Omer<br>${BUSINESS.fullAddress}<br>Telephone / WhatsApp: ${BUSINESS.phone}<br>Email: ${BUSINESS.email}</p><h2>2. Company Registration &amp; Tax Identifiers</h2><p>Legal entity structure, company registration number, NTN / sales tax / export registration identifiers, and any applicable regulatory licensing references must be inserted here once confirmed.</p><h2>3. Liability for Content &amp; External Links</h2><p>Website information is prepared carefully for clinical and B2B procurement reference. External links (such as WhatsApp, Instagram, and LinkedIn) lead to third-party services outside the control of Medexos Surgical Enterprises.</p><h2>4. Intellectual Property</h2><p>Texts, product catalogues, technical illustrations, and Medexos brand marks remain the property of Medexos Surgical Enterprises or their respective rights holders.</p>`,
					[
						'Registered legal entity structure (e.g., sole proprietorship, partnership, or private limited company) and official registration number',
						'Applicable tax, NTN, VAT, or export registration numbers',
						'Verified chamber of commerce or medical device / regulatory registration identifiers, if applicable',
						'Approved governing law and dispute resolution / jurisdiction statement',
					]
				),
		},
		{
			slug: 'privacy-policy',
			title: 'Privacy Policy',
			status: 'publish',
			templateFile: 'privacy-policy.json',
			rank_math: {
				title: 'Privacy Policy | Medexos Surgical Enterprises',
				description: 'Privacy notice explaining how Medexos Surgical Enterprises handles website and catalogue enquiry details.',
				focus_keyword: '',
			},
			content_html:
				'<p>Privacy Policy for Medexos Surgical Enterprises (Owner: Muhammad Omer). Explains catalogue request and enquiry handling; complete hosting, SMTP, and retention disclosures before live deployment.</p>',
			build: () =>
				buildPublishedLegalPage(
					'Privacy Policy',
					'This notice explains how Medexos Surgical Enterprises handles contact details submitted through our website catalogue request and commercial enquiry forms. Published for staging review; complete the processor and retention details below before live launch.',
					`<h2>1. Data Controller</h2><p><strong>${BUSINESS.name}</strong> (Owner: Muhammad Omer)<br>${BUSINESS.fullAddress}<br>Email: ${BUSINESS.email} | Telephone: ${BUSINESS.phone}</p><h2>2. Information Submitted Through Website Forms</h2><p>When you request a product catalogue PDF or submit a quotation enquiry, we collect your name, business email address, optional company/clinic name, country, selected catalogue, and message solely to send the requested catalogue link and respond to your commercial enquiry.</p><h2>3. Hosting, Email Delivery &amp; Third-Party Services</h2><p>Website hosting provider details, SMTP transactional email processor details, server log retention periods, and any cookie or analytics disclosures must be completed to match the live production environment.</p><h2>4. External Messaging &amp; Social Platforms</h2><p>Clicking WhatsApp Enquiry, Instagram, or LinkedIn opens those external platforms, which process personal data under their own respective privacy policies.</p><h2>5. Retention &amp; Contact Requests</h2><p>Confirmed data retention periods and applicable privacy rights procedures must be finalized before live launch. For privacy enquiries in the interim, contact ${BUSINESS.email}.</p>`,
					[
						'Live web hosting provider name, country/region, and server access log retention period',
						'Authenticated SMTP / transactional email provider used to deliver catalogue and contact emails',
						'Exact retention periods for enquiry emails, quotation records, and spam-prevention transients',
						'Applicable data protection framework(s) for Medexos operating and destination markets, plus user rights contact procedure',
						'Cookie / analytics / Google Fonts disclosure matching the final live plugin stack',
					]
				),
		},
		{
			slug: 'terms-and-conditions',
			title: 'Terms and Conditions',
			status: 'publish',
			templateFile: 'terms-and-conditions.json',
			rank_math: {
				title: 'Terms and Conditions | Medexos Surgical Enterprises',
				description: 'Commercial terms and conditions for enquiries and supply by Medexos Surgical Enterprises.',
				focus_keyword: '',
			},
			content_html:
				'<p>Commercial Terms and Conditions for Medexos Surgical Enterprises (Owner: Muhammad Omer). Complete payment, Incoterms, warranty, and governing law terms before live deployment.</p>',
			build: () =>
				buildPublishedLegalPage(
					'Terms and Conditions',
					'General terms governing website use, product catalogue requests, and commercial B2B enquiries with Medexos Surgical Enterprises. Published for staging review; complete the commercial and legal terms below before live deployment.',
					`<h2>1. Scope &amp; Non-Binding Website Information</h2><p>Product catalogues, specifications, and pages published on this website by <strong>${BUSINESS.name}</strong> (Owner: Muhammad Omer) serve as non-binding invitations for commercial enquiries. Binding supply contracts take effect only upon written quotation acceptance and order confirmation.</p><h2>2. Quotations, Pricing &amp; Payment Terms</h2><p>Approved quotation validity periods, accepted currencies, advance/balance payment milestones, and banking or letter-of-credit conditions must be confirmed and inserted prior to live launch.</p><h2>3. Shipping, Incoterms &amp; Inspection</h2><p>Applicable delivery Incoterms (e.g., EXW, FOB, CIF, DDP), freight/customs responsibility, and incoming inspection and claim notification windows must be confirmed before live launch.</p><h2>4. Warranty, Reprocessing &amp; Liability</h2><p>Product warranty scope, care/reprocessing exclusions, return authorization procedures, and liability limits must be reviewed and approved before live launch.</p><h2>5. Governing Law &amp; Jurisdiction</h2><p>Applicable governing law and dispute resolution venue must be confirmed by Medexos Surgical Enterprises and legal counsel before live launch.</p>`,
					[
						'Quotation validity period, accepted payment methods, deposit/balance terms, and currency rules',
						'Standard shipping Incoterms, export/customs responsibilities, and transit risk transfer',
						'Incoming inspection window, shortage/defect claim procedure, and return authorization terms',
						'Manufacturing warranty scope, sterilization/reprocessing exclusions, and limitation of liability wording',
						'Governing law, arbitration or court jurisdiction, and force majeure clause',
					]
				),
		},
	];

	const cataloguePages = CATALOGUES.map((cat) => ({
		slug: cat.slug,
		title: cat.title,
		status: 'publish',
		templateFile: cat.templateFile,
		is_catalogue: true,
		rank_math: {
			title: cat.seoTitle,
			description: cat.seoDescription,
			focus_keyword: cat.focusKeyword,
		},
		content_html: buildFallbackHtmlForCatalogue(cat),
		build: () => buildCataloguePillarPage(cat),
	}));

	const viewerPages = CATALOGUES.map((cat) => ({
		slug: `${cat.slug}-catalogue-viewer`,
		title: `${cat.title} Catalogue Viewer`,
		status: 'publish',
		is_viewer: true,
		content_html: `<p>View the ${escapeXml(cat.title)} catalogue from Medexos Surgical Enterprises.</p>`,
		build: () => [nativeContainer('subpage-section mx-native mx-catalogue-viewer-page', [
			heading(`${cat.title} Catalogue`, 'h1'),
			paragraph('Use the viewer below or open the PDF directly.'),
			mxWidget('medexos-catalogue-viewer'),
		])],
	}));

	const guidePages = SUPPORTING_GUIDES.map((guide) => ({
		slug: guide.slug,
		title: guide.title,
		status: 'publish',
		is_guide: true,
		rank_math: {
			title: guide.seoTitle,
			description: guide.seoDescription,
			focus_keyword: guide.focusKeyword,
		},
		content_html: buildFallbackHtmlForGuide(guide),
		build: () => buildSupportingGuidePage(guide),
	}));

	const pages = [...mainPages, ...cataloguePages, ...viewerPages, ...guidePages].map((spec) => {
		resetIds();
		const elementor_data = nativeEditorialContent(spec.build());
		const procurement = PROCUREMENT_CONTENT[spec.slug];
		if (procurement) {
			const [heading, cards] = procurement;
			const section = featureCards({
				heading,
				columns: 2,
				cards: cards.map(([title, description, link_label, url]) => ({
					title, description, link_label, link_url: url ? { url } : undefined,
				})),
			});
			// Keep the enquiry form and catalogue request near the bottom of their page.
			const finalCta = elementor_data.findIndex((node) => node.elements.some(
				(child) => child.settings.css_classes?.includes('ref-contact ')));
			const insertAt = spec.is_catalogue ? elementor_data.length - 2
				: spec.slug === 'contact' ? elementor_data.length - 1
					: finalCta >= 0 ? finalCta : elementor_data.length;
			elementor_data.splice(insertAt, 0, section);
		}
		return {
			slug: spec.slug,
			title: spec.title,
			status: spec.status,
			templateFile: spec.templateFile || null,
			is_catalogue: Boolean(spec.is_catalogue),
			is_viewer: Boolean(spec.is_viewer),
			is_guide: Boolean(spec.is_guide),
			rank_math: spec.rank_math,
			content_html: spec.content_html + renderProcurementContent(spec.slug, escapeXml),
			elementor_data,
		};
	});

	const reusableBlockSpecs = [
		{ file: 'hero.json', slug: 'medexos-block-hero', title: 'Medexos Block — Hero', build: buildBlockHero },
		{ file: 'about.json', slug: 'medexos-block-about', title: 'Medexos Block — About', build: buildBlockAbout },
		{
			file: 'for-professionals.json',
			slug: 'medexos-block-for-professionals',
			title: 'Medexos Block — For Professionals',
			build: buildBlockProfessionals,
		},
		{ file: 'b2b.json', slug: 'medexos-block-b2b', title: 'Medexos Block — B2B / Sales', build: buildBlockB2b },
		{
			file: 'catalogue-grid.json',
			slug: 'medexos-block-catalogue-grid',
			title: 'Medexos Block — Catalogue Grid',
			build: buildBlockCatalogueGrid,
		},
		{
			file: 'catalogue-request.json',
			slug: 'medexos-block-catalogue-request',
			title: 'Medexos Block — Catalogue Request',
			build: () => buildBlockCatalogueRequest('auto'),
		},
		{
			file: 'contact.json',
			slug: 'medexos-block-contact',
			title: 'Medexos Block — Contact CTA',
			build: buildBlockContactCta,
		},
		{ file: 'header.json', slug: 'medexos-block-header', title: 'Medexos Block — Header', build: buildBlockHeader },
		{ file: 'footer.json', slug: 'medexos-block-footer', title: 'Medexos Block — Footer', build: buildBlockFooter },
	];

	const reusable_blocks = reusableBlockSpecs.map((b) => {
		resetIds();
		return {
			file: b.file,
			slug: b.slug,
			title: b.title,
			usage_mode: 'editable_copy',
			elementor_data: nativeEditorialContent(b.build()),
		};
	});

	const shared_layouts = [
		{
			slug: 'medexos-shared-header',
			title: 'Medexos Shared Header',
			region: 'header',
			usage_mode: 'shared_global',
			elementor_data: (() => {
				resetIds();
				return buildBlockHeader();
			})(),
		},
		{
			slug: 'medexos-shared-footer',
			title: 'Medexos Shared Footer',
			region: 'footer',
			usage_mode: 'shared_global',
			elementor_data: (() => {
				resetIds();
				return buildBlockFooter();
			})(),
		},
	];

	shared_layouts.push({
		slug: 'medexos-shared-quality',
		title: 'Medexos Shared Quality Cards',
		region: 'quality',
		usage_mode: 'shared_global',
		elementor_data: qualityCards,
	});

	return { pages, reusable_blocks, shared_layouts };
}

/* ---------- WordPress WXR 1.2 XML Serializer ---------- */

function wpMetaXml(key, value) {
	return `\t\t<wp:postmeta>\n\t\t\t<wp:meta_key>${cdata(key)}</wp:meta_key>\n\t\t\t<wp:meta_value>${cdata(value)}</wp:meta_value>\n\t\t</wp:postmeta>`;
}

function buildWxrItem({ id, title, slug, postType, status, contentHtml, metas, categories = [] }) {
	const catXml = categories
		.map(
			(c) =>
				`\t\t<category domain="${escapeXml(c.domain)}" nicename="${escapeXml(c.slug)}">${cdata(c.name)}</category>`
		)
		.join('\n');
	const metaXml = metas.map(([k, v]) => wpMetaXml(k, v)).join('\n');
	return `\t<item>
\t\t<title>${cdata(title)}</title>
\t\t<link>${escapeXml(`${BUSINESS.siteUrl}/${slug === 'home' ? '' : `${slug}/`}`)}</link>
\t\t<pubDate>Mon, 30 Nov 2026 10:00:00 +0000</pubDate>
\t\t<dc:creator>${cdata('medexos')}</dc:creator>
\t\t<guid isPermaLink="false">${escapeXml(`${BUSINESS.siteUrl}/?p=${id}`)}</guid>
\t\t<description></description>
\t\t<content:encoded>${cdata(contentHtml)}</content:encoded>
\t\t<excerpt:encoded>${cdata('')}</excerpt:encoded>
\t\t<wp:post_id>${id}</wp:post_id>
\t\t<wp:post_date>${cdata(RELEASE_DATE)}</wp:post_date>
\t\t<wp:post_date_gmt>${cdata(RELEASE_DATE)}</wp:post_date_gmt>
\t\t<wp:post_modified>${cdata(RELEASE_DATE)}</wp:post_modified>
\t\t<wp:post_modified_gmt>${cdata(RELEASE_DATE)}</wp:post_modified_gmt>
\t\t<wp:comment_status>${cdata('closed')}</wp:comment_status>
\t\t<wp:ping_status>${cdata('closed')}</wp:ping_status>
\t\t<wp:post_name>${cdata(slug)}</wp:post_name>
\t\t<wp:status>${cdata(status)}</wp:status>
\t\t<wp:post_parent>0</wp:post_parent>
\t\t<wp:menu_order>0</wp:menu_order>
\t\t<wp:post_type>${cdata(postType)}</wp:post_type>
\t\t<wp:post_password>${cdata('')}</wp:post_password>
\t\t<wp:is_sticky>0</wp:is_sticky>
${catXml ? `${catXml}\n` : ''}${metaXml}
\t</item>`;
}

function buildWxrXml({ pages, reusable_blocks, shared_layouts }) {
	let wpId = 2001;
	const itemsXml = [];

	for (const p of pages) {
		const elJson = JSON.stringify(p.elementor_data);
		const metas = [
			['_wp_page_template', 'templates/elementor-full-width.php'],
			['_elementor_edit_mode', 'builder'],
			['_elementor_template_type', 'wp-page'],
			['_elementor_version', '3.25.0'],
			['_elementor_data', elJson],
			['_medexos_release_slug', p.slug],
			['_medexos_release_version', RELEASE_VERSION],
		];
		if (p.is_guide) {
			metas.push(['_medexos_seo_guide', '1']);
		}
		if (p.rank_math?.title) metas.push(['rank_math_title', p.rank_math.title]);
		if (p.rank_math?.description) metas.push(['rank_math_description', p.rank_math.description]);
		if (p.rank_math?.focus_keyword) metas.push(['rank_math_focus_keyword', p.rank_math.focus_keyword]);

		itemsXml.push(
			buildWxrItem({
				id: wpId++,
				title: p.title,
				slug: p.slug,
				postType: 'page',
				status: p.status,
				contentHtml: p.content_html,
				metas,
			})
		);
	}

	for (const b of reusable_blocks) {
		itemsXml.push(
			buildWxrItem({
				id: wpId++,
				title: b.title,
				slug: b.slug,
				postType: 'elementor_library',
				status: 'publish',
				contentHtml: '',
				categories: [{ domain: 'elementor_library_type', slug: 'section', name: 'section' }],
				metas: [
					['_elementor_edit_mode', 'builder'],
					['_elementor_template_type', 'section'],
					['_elementor_version', '3.25.0'],
					['_elementor_data', JSON.stringify(b.elementor_data)],
					['_medexos_block_mode', 'editable_copy'],
				],
			})
		);
	}

	for (const l of shared_layouts) {
		itemsXml.push(
			buildWxrItem({
				id: wpId++,
				title: l.title,
				slug: l.slug,
				postType: 'medexos_layout',
				status: 'publish',
				contentHtml: '',
				metas: [
					['_elementor_edit_mode', 'builder'],
					['_elementor_template_type', 'section'],
					['_elementor_version', '3.25.0'],
					['_elementor_data', JSON.stringify(l.elementor_data)],
					['_medexos_layout_region', l.region],
				],
			})
		);
	}

	return `<?xml version="1.0" encoding="UTF-8" ?>
<rss version="2.0"
	xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/"
	xmlns:content="http://purl.org/rss/1.0/modules/content/"
	xmlns:wfw="http://wellformedweb.org/CommentAPI/"
	xmlns:dc="http://purl.org/dc/elements/1.1/"
	xmlns:wp="http://wordpress.org/export/1.2/"
>
<channel>
	<title>${escapeXml(BUSINESS.name)}</title>
	<link>${escapeXml(BUSINESS.siteUrl)}</link>
	<description>Medexos Surgical Enterprises — Integrated WordPress Pages, Custom Medexos Elementor Widgets, Reusable Blocks &amp; Shared Layouts Release (${RELEASE_VERSION})</description>
	<pubDate>Mon, 30 Nov 2026 10:00:00 +0000</pubDate>
	<language>en-US</language>
	<wp:wxr_version>1.2</wp:wxr_version>
	<wp:base_site_url>${escapeXml(BUSINESS.siteUrl)}</wp:base_site_url>
	<wp:base_blog_url>${escapeXml(BUSINESS.siteUrl)}</wp:base_blog_url>
	<wp:author>
		<wp:author_id>1</wp:author_id>
		<wp:author_login>${cdata('medexos')}</wp:author_login>
		<wp:author_email>${cdata(BUSINESS.email)}</wp:author_email>
		<wp:author_display_name>${cdata('Ali Zar')}</wp:author_display_name>
		<wp:author_first_name>${cdata('Ali')}</wp:author_first_name>
		<wp:author_last_name>${cdata('Zar')}</wp:author_last_name>
	</wp:author>
	<generator>Medexos Surgical Release Builder ${RELEASE_VERSION}</generator>
${itemsXml.join('\n')}
</channel>
</rss>
`;
}

function buildThemeOptionsJson() {
	return {
		schema: 'medexos-theme-options',
		version: '1.0.0',
		exported_at: '2026-11-30T10:00:00Z',
		theme: 'medexos-surgical',
		options: {
			desktop_logo_id: 0,
			desktop_logo_url: `${themeAssets}/logo.png`,
			mobile_logo_id: 0,
			mobile_logo_url: '',
			color_navy: '#07466b',
			color_navy_deep: '#062c48',
			color_crimson: '#a3192a',
			color_surface: '#eaf1fa',
			color_ink: '#1e2c3a',
			font_display: 'Plus Jakarta Sans',
			font_body: 'DM Sans',
			base_font_size: 16,
			show_top_bar: 1,
			show_top_bar_contact: 1,
			sticky_header: 1,
			show_catalogue_btn: 1,
			catalogue_btn_label: 'Catalogue Downloads',
			catalogue_btn_url: '/portfolio/',
			show_social_icons: 1,
			instagram_url: BUSINESS.social.instagram,
			linkedin_url: BUSINESS.social.linkedin,
			phone: BUSINESS.phone,
			email: BUSINESS.email,
			address: BUSINESS.fullAddress,
			opening_hours: '',
			whatsapp_number: BUSINESS.whatsappNumber,
			whatsapp_label: 'WhatsApp Enquiry',
			show_whatsapp_btn: 1,
			hero_image_id: 0,
			hero_image_url: `${themeAssets}/medexos-homepage-hero-clean.png`,
			hero_image_alt:
				'Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings',
			hero_focal_desktop: '56% center',
			hero_focal_mobile: 'center center',
			footer_logo_id: 0,
			footer_logo_url: '',
			footer_company_summary:
				'Surgical instruments and veterinary orthopedic implants for healthcare professionals, distributors, and B2B partners.',
			footer_show_contact: 1,
			footer_columns: 4,
			footer_copyright: '© {year} Medexos Surgical Enterprises',
			header_layout_global: 0,
			header_layout_home: 0,
			header_layout_catalogue: 0,
			footer_layout_global: 0,
			footer_layout_home: 0,
			footer_layout_catalogue: 0,
		},
	};
}

async function run() {
	const qualityTemplate = JSON.parse(await fs.readFile(path.join(rootDir, 'elementor-templates', 'quality-cards-section.json'), 'utf-8'));
	const inventory = buildReleaseInventory(qualityTemplate.content);

	await fs.mkdir(path.join(rootDir, 'dist'), { recursive: true });
	await fs.mkdir(path.join(rootDir, 'reusable-blocks'), { recursive: true });
	await fs.mkdir(path.join(rootDir, 'elementor-templates'), { recursive: true });
	await fs.mkdir(path.join(rootDir, 'mu-plugins', 'medexos-core', 'release-data'), { recursive: true });

	// 1. Write WordPress WXR Pages Import (29 pages + 9 reusable blocks + 2 shared layouts)
	const wxr = buildWxrXml(inventory);
	await fs.writeFile(path.join(rootDir, 'dist', 'medexos-pages-import.xml'), wxr, 'utf-8');

	// 2. Write Existing-Site Updater Release Manifest inside MU-Plugin Core
	const manifest = {
		version: RELEASE_VERSION,
		generated_at: '2026-11-30T10:00:00Z',
		pages: inventory.pages.map(({ templateFile, ...rest }) => rest),
		reusable_blocks: inventory.reusable_blocks.map(({ file, ...rest }) => rest),
		shared_layouts: inventory.shared_layouts,
	};
	await fs.writeFile(
		path.join(rootDir, 'mu-plugins', 'medexos-core', 'release-data', 'pages-manifest.json'),
		JSON.stringify(manifest, null, 2) + '\n',
		'utf-8'
	);

	// 3. Write 9 Reusable Block JSON files
	for (const block of inventory.reusable_blocks) {
		const blockPayload = {
			version: '0.4',
			title: block.title,
			type: 'section',
			content: block.elementor_data,
			page_settings: {
				medexos_block_slug: block.slug,
				medexos_block_mode: 'editable_copy',
			},
		};
		await fs.writeFile(
			path.join(rootDir, 'reusable-blocks', block.file),
			JSON.stringify(blockPayload, null, 2) + '\n',
			'utf-8'
		);
	}

	// 4. Update 18 Elementor Page Template JSONs (11 main + 7 catalogues) using genuine Medexos widgets
	let templateCount = 0;
	for (const page of inventory.pages) {
		if (!page.templateFile) continue;
		const tplPayload = {
			version: '0.4',
			title: `Medexos Surgical — ${page.title}`,
			type: 'page',
			content: page.elementor_data,
			page_settings: {
				template: 'templates/elementor-full-width.php',
				medexos_slug: page.slug,
			},
		};
		await fs.writeFile(
			path.join(rootDir, 'elementor-templates', page.templateFile),
			JSON.stringify(tplPayload, null, 2) + '\n',
			'utf-8'
		);
		templateCount++;
	}

	// 5. Write Validated Theme Options JSON
	await fs.writeFile(
		path.join(rootDir, 'dist', 'medexos-theme-options.json'),
		JSON.stringify(buildThemeOptionsJson(), null, 2) + '\n',
		'utf-8'
	);

	// 6. Write Canonical Catalogue Links JSON map
	const catMap = Object.fromEntries(CATALOGUES.map((c) => [c.slug, c.pdfUrl]));
	await fs.writeFile(
		path.join(rootDir, 'dist', 'catalogue-links.json'),
		JSON.stringify(catMap, null, 2) + '\n',
		'utf-8'
	);

	// Both installable packages are ready for WordPress's ZIP upload screens.
	execFileSync('python3', ['-c', `
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

def pack(package, sources):
    target = Path('dist') / package
    pending = target.with_suffix('.zip.tmp')
    with ZipFile(pending, 'w', ZIP_DEFLATED) as archive:
        for source, prefix, excluded in sources:
            root = Path(source)
            for file in sorted(root.rglob('*')):
                relative = file.relative_to(root)
                if file.is_file() and not any(part in excluded for part in relative.parts):
                    archive.write(file, prefix + relative.as_posix())
    pending.replace(target)

pack('medexos-surgical.zip', [('medexos-surgical', 'medexos-surgical/', {'medexos-homepage-hero.jpg', 'mu-bundle', 'mu-installer.php'})])
pack('medexos-core.zip', [
    ('plugin/medexos-core', 'medexos-core/', set()),
    ('mu-plugins/medexos-core', 'medexos-core/medexos-core/', set()),
])
pack('medexos-reusable-blocks.zip', [('reusable-blocks', '', set())])
`], { cwd: rootDir, stdio: 'inherit' });

	console.log(
		`Built release ${RELEASE_VERSION}: dist/medexos-pages-import.xml (${inventory.pages.length} pages + ${inventory.reusable_blocks.length} reusable blocks + ${inventory.shared_layouts.length} shared layouts), ${templateCount} page templates, ${inventory.reusable_blocks.length} reusable-blocks/*.json, pages-manifest.json, medexos-theme-options.json, catalogue-links.json.`
	);
}

run().catch((err) => {
	console.error(err);
	process.exit(1);
});
