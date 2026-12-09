import { renderProcurementContent } from './procurement-content.mjs';
import { BUSINESS, CATALOGUES, CATALOGUE_BY_SLUG, SUPPORTING_GUIDES } from './catalogues-data.mjs';

export { BUSINESS, CATALOGUES, SUPPORTING_GUIDES };

const ASSET = '/medexos-surgical/assets';
const COVERS = '/mu-plugins/medexos-core/assets/covers';

const ARROW_SVG =
	'<svg class="arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';

const CHEVRON_SVG =
	'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>';

const WHATSAPP_SVG =
	'<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.5 11.8a8.5 8.5 0 0 1-12.7 7.4L3 20.5l1.3-4.6a8.5 8.5 0 1 1 16.2-4.1Z"/><path d="M8.1 8.1c.5 3.6 2.2 5.4 5.9 6.5.7.2 1.5-.3 1.8-1l.2-.6-2.2-1.1-.8 1c-1.3-.6-2.3-1.6-2.8-2.9l.9-.8L10 7l-.6.1c-.7.2-1.3.5-1.3 1Z"/></svg>';

const INSTAGRAM_SVG =
	'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';

const LINKEDIN_SVG =
	'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6Z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>';

const DOWNLOAD_SVG =
	'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';

const PHONE_SVG =
	'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';

const MAIL_SVG =
	'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';

const PIN_SVG =
	'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';

function escapeHtml(str) {
	return String(str)
		.replaceAll('&', '&amp;')
		.replaceAll('<', '&lt;')
		.replaceAll('>', '&gt;')
		.replaceAll('"', '&quot;');
}

function renderCataloguesGrid() {
	return `
		<div class="grid medexos-catalogue-grid">
			${CATALOGUES.map(
				(item) => `
				<article class="card">
					<div class="card-media">
						<img src="${COVERS}/${item.coverFile}" alt="${escapeHtml(item.title)} catalogue cover" loading="lazy">
					</div>
					<div class="card-body">
						<h3>${escapeHtml(item.title)}</h3>
						<p>${escapeHtml(item.summary)}</p>
						<a class="card-link" href="/${item.slug}/">View catalogue &amp; request PDF ${ARROW_SVG}</a>
					</div>
				</article>`
			).join('')}
		</div>`;
}

function renderContactBand(
	heading = "Have a question?<br>We're here to help.",
	copy = 'Reach our Sialkot team via WhatsApp, telephone, email, or our structured Contact &amp; Quotation page for approved catalogues, product specifications, and B2B pricing.'
) {
	return `
	<section class="ref-contact" id="contact">
		<div class="ref-contact-panel">
			<div>
				<span class="ref-kicker">Feel free to send us a request</span>
				<h2>${heading}</h2>
				<p>${copy}</p>
			</div>
			<div>
				<h3>Let's talk about your requirements.</h3>
				<p>Share your catalogue item codes, target quantities, or destination market and our team will respond directly.</p>
				<div class="actions">
					<a class="button medexos-whatsapp" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer">
						<span>WhatsApp Enquiry</span>
						${WHATSAPP_SVG}
					</a>
					<a class="button white" href="/contact/">
						<span>Contact &amp; Quote</span>
						${ARROW_SVG}
					</a>
					<a class="button white" href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a>
				</div>
			</div>
		</div>
	</section>`;
}

function renderBreadcrumb(items) {
	const parts = items
		.map((item, idx) => {
			const isLast = idx === items.length - 1;
			if (isLast) {
				return `<span aria-current="page">${escapeHtml(item.label)}</span>`;
			}
			return `<a href="${item.href}">${escapeHtml(item.label)}</a><span aria-hidden="true">/</span>`;
		})
		.join('');
	return `<nav class="breadcrumb" aria-label="Breadcrumb">${parts}</nav>`;
}

function renderGuidesStrip() {
	return `
	<div class="guides-strip">
		${SUPPORTING_GUIDES.map(
			(g) => `
			<article class="guide-card">
				<span class="ref-kicker">Buying Guide</span>
				<h3>${escapeHtml(g.title)}</h3>
				<p>${escapeHtml(g.intro)}</p>
				<a class="card-link" href="/${g.slug}/">Read guide ${ARROW_SVG}</a>
			</article>`
		).join('')}
	</div>`;
}

const PREFOOTER_CREDENTIALS = [
	{
		label: 'ISO 9001',
		scope: 'Quality Management System',
		img: 'credential-marks/quality-management.svg',
		alt: 'Illustration of a quality management checklist',
	},
	{
		label: 'ISO 13485',
		scope: 'Medical Devices QMS',
		img: 'credential-marks/device-documentation.svg',
		alt: 'Illustration of medical device documentation',
	},
	{
		label: 'CE Marking',
		scope: 'Applicable products only',
		img: 'credential-marks/ce-mark.png',
		alt: 'CE Marking',
		isCe: true,
	},
	{
		label: 'SIMAP',
		scope: 'Association Membership',
		img: 'credential-marks/simap-logo.png',
		alt: 'SIMAP',
	},
	{
		label: 'SCCI',
		scope: 'Chamber Membership',
		img: 'credential-marks/scci-logo.png',
		alt: 'SCCI',
	},
	{
		label: 'FDA / cGMP',
		scope: 'Manufacturing requirements; not FDA approval',
		img: 'credential-marks/manufacturing-records.svg',
		alt: 'Illustration of manufacturing records',
	},
];

function renderCredentialsStrip() {
	return `
	<aside class="mx-credentials" aria-labelledby="mx-credentials-heading">
		<div class="mx-credentials__inner">
			<div class="mx-credentials__head">
				<span class="mx-credentials__kicker">Quality &amp; Compliance</span>
				<h2 id="mx-credentials-heading">Quality Standards &amp; Memberships</h2>
			</div>
			<ul class="mx-credentials__grid">
				${PREFOOTER_CREDENTIALS.map(
					(cred) => `
					<li class="mx-credentials__card">
						<div class="mx-credentials__logo-stage">
							<img src="${ASSET}/${cred.img}" alt="${escapeHtml(cred.alt)}" class="${cred.isCe ? 'mx-credentials__img mx-credentials__img--ce' : 'mx-credentials__img'}" loading="lazy" decoding="async">
						</div>
						<span class="mx-credentials__label">${escapeHtml(cred.label)}</span>
						<small class="mx-credentials__scope">${escapeHtml(cred.scope)}</small>
					</li>`
				).join('')}
			</ul>
		</div>
	</aside>`;
}

function renderHeader(currentRoute) {
	const isHome = currentRoute === '/';
	const isAbout = currentRoute === '/who-we-are/';
	const isQuality = currentRoute === '/quality/';
	const isAboutGroup = isAbout || isQuality;
	const isProf = currentRoute === '/for-professionals/';
	const isB2b = currentRoute === '/for-b2b-sales/';
	const isPartner = currentRoute === '/b2b-partnerships/';
	const isSolutions = isProf || isB2b || isPartner;
	const isPortfolio = currentRoute === '/portfolio/';
	const isCatRoute = CATALOGUES.some((c) => currentRoute === `/${c.slug}/`);
	const isCatalogueGroup = isPortfolio || isCatRoute;
	const isContact = currentRoute === '/contact/';

	return `
	<div class="mx-site-header-shell is-sticky">
	<div class="top-bar" aria-label="Direct contact, social profiles, and catalogue downloads">
		<div class="top-bar-inner">
			<div class="top-bar-meta">
				<a class="top-bar-link" href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a>
				<a class="top-bar-link" href="mailto:${BUSINESS.email}">${BUSINESS.email}</a>
			</div>
			<div class="top-bar-right">
				<div class="top-social" aria-label="Medexos social profiles">
					<a class="top-social-link" href="${BUSINESS.social.instagram}" target="_blank" rel="noopener noreferrer" aria-label="Medexos Surgical on Instagram">
						${INSTAGRAM_SVG}
					</a>
					<a class="top-social-link" href="${BUSINESS.social.linkedin}" target="_blank" rel="noopener noreferrer" aria-label="Medexos Surgical Enterprises on LinkedIn">
						${LINKEDIN_SVG}
					</a>
				</div>
				<a class="top-downloads-btn" href="/portfolio/">
					${DOWNLOAD_SVG}
					<span>Catalogue Downloads</span>
				</a>
			</div>
		</div>
	</div>

	<header class="header wrap">
		<a class="brand" href="/">
			<img src="${ASSET}/logo.png" alt="${BUSINESS.shortName}">
		</a>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true" focusable="false">
				<path d="M4 7h16"/>
				<path d="M4 12h16"/>
				<path d="M4 17h16"/>
			</svg>
			<span>Menu</span>
		</button>

		<nav aria-label="Primary navigation" id="primary-nav" class="mx-primary-nav">
			<ul class="nav">
				<li class="${isHome ? 'current-menu-item' : ''}">
					<a href="/"${isHome ? ' aria-current="page"' : ''}>Home</a>
				</li>
				<li class="menu-item-has-children ${isAboutGroup ? 'current-menu-ancestor' : ''}">
					<a href="/who-we-are/"${isAbout ? ' aria-current="page"' : ''}>About</a>
					<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Toggle About submenu">
						${CHEVRON_SVG}
					</button>
					<ul class="sub-menu">
						<li class="${isAbout ? 'current-menu-item' : ''}">
							<a href="/who-we-are/"${isAbout ? ' aria-current="page"' : ''}>About Medexos</a>
						</li>
						<li class="${isQuality ? 'current-menu-item' : ''}">
							<a href="/quality/"${isQuality ? ' aria-current="page"' : ''}>Quality</a>
						</li>
					</ul>
				</li>
				<li class="menu-item-has-children ${isSolutions ? 'current-menu-ancestor' : ''}">
					<a href="/for-professionals/">Solutions</a>
					<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Toggle Solutions submenu">
						${CHEVRON_SVG}
					</button>
					<ul class="sub-menu">
						<li class="${isProf ? 'current-menu-item' : ''}">
							<a href="/for-professionals/"${isProf ? ' aria-current="page"' : ''}>For Professionals</a>
						</li>
						<li class="${isB2b ? 'current-menu-item' : ''}">
							<a href="/for-b2b-sales/"${isB2b ? ' aria-current="page"' : ''}>For B2B / Sales</a>
						</li>
						<li class="${isPartner ? 'current-menu-item' : ''}">
							<a href="/b2b-partnerships/"${isPartner ? ' aria-current="page"' : ''}>B2B Partnerships</a>
						</li>
					</ul>
				</li>
				<li class="menu-item-has-children ${isCatalogueGroup ? 'current-menu-ancestor' : ''}">
					<a href="/portfolio/"${isPortfolio ? ' aria-current="page"' : ''}>Catalogues</a>
					<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Toggle Catalogues submenu">
						${CHEVRON_SVG}
					</button>
					<ul class="sub-menu">
						<li class="${isPortfolio ? 'current-menu-item' : ''}">
							<a href="/portfolio/"${isPortfolio ? ' aria-current="page"' : ''}>All 7 Catalogues</a>
						</li>
						${CATALOGUES.map((c) => {
							const on = currentRoute === `/${c.slug}/`;
							return `<li class="${on ? 'current-menu-item' : ''}"><a href="/${c.slug}/"${on ? ' aria-current="page"' : ''}>${escapeHtml(c.title)}</a></li>`;
						}).join('')}
					</ul>
				</li>
				<li class="${isContact ? 'current-menu-item' : ''}">
					<a href="/contact/"${isContact ? ' aria-current="page"' : ''}>Contact</a>
				</li>
			</ul>
		</nav>

		<a class="button medexos-whatsapp" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer">
			<span>WhatsApp Enquiry</span>
			${WHATSAPP_SVG}
		</a>
	</header>
	</div>`;
}

function renderFooter() {
	return `
	<footer class="footer">
		<div class="footer-inner">
			<div>
				<p class="footer-brand">MEDEXOS SURGICAL ENTERPRISES</p>
				<p class="footer-tagline">Surgical instruments and veterinary orthopedic implants for healthcare professionals, distributors, and B2B partners.</p>
				<address class="footer-address">
					${BUSINESS.addressLine}<br>
					${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}
				</address>
				<div class="footer-social">
					<a class="top-social-link" href="${BUSINESS.social.instagram}" target="_blank" rel="noopener noreferrer" aria-label="Medexos Surgical on Instagram">${INSTAGRAM_SVG}</a>
					<a class="top-social-link" href="${BUSINESS.social.linkedin}" target="_blank" rel="noopener noreferrer" aria-label="Medexos Surgical Enterprises on LinkedIn">${LINKEDIN_SVG}</a>
				</div>
			</div>

			<div>
				<p class="footer-heading">Company</p>
				<ul class="footer-links">
					<li><a href="/">Home</a></li>
					<li><a href="/who-we-are/">About Medexos</a></li>
					<li><a href="/quality/">Quality</a></li>
					<li><a href="/portfolio/">Catalogue Downloads</a></li>
					<li><a href="/contact/">Contact</a></li>
				</ul>
			</div>

			<div>
				<p class="footer-heading">Solutions</p>
				<ul class="footer-links">
					<li><a href="/for-professionals/">For Professionals</a></li>
					<li><a href="/for-b2b-sales/">For B2B / Sales</a></li>
					<li><a href="/b2b-partnerships/">B2B Partnerships</a></li>
					<li><a href="/portfolio/">All 7 Catalogues</a></li>
				</ul>
			</div>

			<div>
				<p class="footer-heading">Direct Contact</p>
				<ul class="footer-links">
					<li><a href="mailto:${BUSINESS.email}">${BUSINESS.email}</a></li>
					<li><a href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a></li>
					<li><a href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a></li>
					<li><a href="/contact/?enquiry=quote">Request a Quotation</a></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; 2026 Medexos Surgical Enterprises</span>
			<div class="footer-legal">
				<a href="/legal-notice/">Legal Notice</a>
				<a href="/privacy-policy/">Privacy Policy</a>
				<a href="/terms-and-conditions/">Terms and Conditions</a>
			</div>
		</div>
	</footer>`;
}

function buildSchemaGraph(route, page) {
	const orgId = `${BUSINESS.siteUrl}/#organization`;
	const pageUrl = `${BUSINESS.siteUrl}${route}`;
	const graph = [
		{
			'@type': 'Organization',
			'@id': orgId,
			name: BUSINESS.name,
			url: `${BUSINESS.siteUrl}/`,
			email: BUSINESS.email,
			telephone: BUSINESS.phone,
			address: {
				'@type': 'PostalAddress',
				streetAddress: BUSINESS.addressLine,
				addressLocality: BUSINESS.city,
				postalCode: BUSINESS.postalCode,
				addressCountry: 'PK',
			},
			sameAs: [BUSINESS.social.instagram, BUSINESS.social.linkedin],
		},
	];

	if (route === '/contact/') {
		graph.push({
			'@type': 'ContactPage',
			'@id': `${pageUrl}#webpage`,
			url: pageUrl,
			name: page.title,
			mainEntity: { '@id': orgId },
		});
	} else if (route === '/portfolio/') {
		graph.push({
			'@type': 'CollectionPage',
			'@id': `${pageUrl}#webpage`,
			url: pageUrl,
			name: page.title,
			mainEntity: {
				'@type': 'ItemList',
				numberOfItems: CATALOGUES.length,
				itemListElement: CATALOGUES.map((cat, idx) => ({
					'@type': 'ListItem',
					position: idx + 1,
					name: cat.title,
					url: `${BUSINESS.siteUrl}/${cat.slug}/`,
				})),
			},
		});
	} else if (page.catalogue) {
		const c = page.catalogue;
		graph.push({
			'@type': 'ItemPage',
			'@id': `${pageUrl}#webpage`,
			url: pageUrl,
			name: page.title,
			mainEntity: {
				'@type': 'DigitalDocument',
				name: `${c.title} Catalogue (PDF)`,
				description: c.summary,
				encodingFormat: 'application/pdf',
				url: c.pdfUrl,
				publisher: { '@id': orgId },
			},
		});
	} else if (page.guide) {
		graph.push({
			'@type': 'Article',
			'@id': `${pageUrl}#article`,
			headline: page.guide.title,
			description: page.description,
			publisher: { '@id': orgId },
		});
	}

	return JSON.stringify({ '@context': 'https://schema.org', '@graph': graph });
}

export const PAGES = {
	'/': {
		slug: 'home',
		title: 'Surgical Instruments Supplier & Manufacturer | Medexos',
		description:
			'Explore seven Medexos surgical instrument catalogues for human healthcare and veterinary specialties. Request catalogues or B2B wholesale quotations directly.',
		templateFile: 'home.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="hero" aria-label="Introduction">
				<div class="panel hero-copy">
					<p class="hero-kicker">Your partner for surgical instruments and manufacturing enquiries.</p>
					<h1>MEDEXOS.<span>surgical<br>instruments.</span></h1>
					<p class="hero-lead">Explore seven dedicated surgical instrument and veterinary orthopedic catalogues, backed by responsive specification and wholesale B2B support from Sialkot.</p>
					<div class="actions">
						<a class="button" href="/who-we-are/"><span>Who we are</span>${ARROW_SVG}</a>
						<a class="button alt" href="/portfolio/"><span>Catalogue downloads</span>${ARROW_SVG}</a>
					</div>
				</div>
				<div class="panel hero-art">
					<img src="${ASSET}/medexos-homepage-hero-clean.png" alt="Precision brushed stainless steel surgical instrument joint paired with technical elevation drawings" width="1672" height="941">
				</div>
			</section>

			<section class="ref-intro" id="about">
				<div class="intro-visual">
					<img src="${ASSET}/manufacturing-precision.jpg" alt="Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments">
				</div>
				<div>
					<span class="ref-kicker">What we do</span>
					<h2>Our dedication is to surgical instrumentation.</h2>
					<p>Medexos Surgical Enterprises supplies surgical instruments and veterinary orthopedic implants across seven dedicated catalogue lines. We work directly with clinical buyers, hospital procurement teams, and international distributors to review item codes, materials, and supply requirements.</p>
					<p>From individual specialty catalogues to ongoing wholesale, bulk order, and private-label discussions, our team in Sialkot is ready to assist.</p>
					<div class="intro-meta" aria-label="Key focus areas">
						<span>7 Specialty Catalogues</span>
						<span class="sep" aria-hidden="true">&middot;</span>
						<span>Human &amp; Veterinary Ranges</span>
						<span class="sep" aria-hidden="true">&middot;</span>
						<span>Wholesale &amp; B2B Supply</span>
					</div>
					<div class="actions">
						<a class="button" href="/for-professionals/"><span>For professionals</span>${ARROW_SVG}</a>
						<a class="button white" href="/for-b2b-sales/"><span>For B2B / Sales</span>${ARROW_SVG}</a>
					</div>
				</div>
			</section>

			<section class="audience" id="professionals">
				<h2>For Professionals</h2>
				<div class="audience-panel">
					<div class="audience-copy">
						<div class="audience-num" aria-hidden="true">01</div>
						<h3>Supporting the people who use our instruments.</h3>
						<p>Browse our instrument ranges across orthopedic spine, ophthalmic microsurgery, plastic surgery, laryngoscopes, liposuction cannulas, retractor systems, and veterinary orthopedic implants.</p>
						<ul class="checks">
							<li>Seven specialty product catalogues</li>
							<li>Item-code and material reference sheets</li>
							<li>Direct specification support</li>
						</ul>
						<a class="button alt" href="/for-professionals/"><span>Learn more</span>${ARROW_SVG}</a>
					</div>
					<img src="${ASSET}/healthcare-professional.jpg" alt="Healthcare professional in clinical coat with stethoscope" loading="lazy">
				</div>
			</section>

			<section class="audience reverse" id="business">
				<h2>For B2B / Sales</h2>
				<div class="audience-panel">
					<div class="audience-copy">
						<div class="audience-num" aria-hidden="true">02</div>
						<h3>Your partner for surgical instrument enquiries.</h3>
						<p>Looking for a dependable surgical instrument manufacturer and wholesale supplier? Explore our commercial partnership model or request quotations for bulk and distributor supply.</p>
						<ul class="checks">
							<li>Wholesale and distributor quotations</li>
							<li>Complete specialty catalogue PDFs</li>
							<li>Structured B2B &amp; OEM enquiries</li>
						</ul>
						<div class="actions">
							<a class="button white" href="/b2b-partnerships/"><span>B2B Partnerships</span>${ARROW_SVG}</a>
							<a class="button" href="/for-b2b-sales/"><span>For B2B / Sales</span>${ARROW_SVG}</a>
						</div>
					</div>
					<img src="${ASSET}/b2b-consultant.jpg" alt="Medical equipment B2B consultant in a surgical instruments showroom" loading="lazy">
				</div>
			</section>

			<section class="portfolio" id="catalogues">
				<div class="portfolio-head">
					<div class="portfolio-head-copy">
						<span class="ref-kicker">Explore our portfolio</span>
						<h2>Our catalogues.</h2>
						<p>Open any of our seven dedicated catalogue pages to inspect verified product groupings, request the approved PDF catalogue by email, or submit a quotation request.</p>
					</div>
					<a class="button white" href="/portfolio/"><span>Catalogue downloads</span>${ARROW_SVG}</a>
				</div>
				${renderCataloguesGrid()}
			</section>

			${renderContactBand()}`;
		},
	},

	'/who-we-are/': {
		slug: 'who-we-are',
		title: 'About Medexos Surgical Enterprises | Sialkot Manufacturer',
		description:
			'Learn about Medexos Surgical Enterprises in Sialkot, Pakistan—our surgical instrument portfolio, quality approach, and direct B2B and clinical support.',
		templateFile: 'who-we-are.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'About Medexos' }])}
					<span class="ref-kicker">Who we are</span>
					<h1>Medexos Surgical Enterprises.</h1>
					<p class="page-hero-lead">Based in Sialkot, Pakistan, Medexos Surgical Enterprises supplies precision surgical instruments and veterinary orthopedic implants across seven specialized product catalogues — built around transparent communication, item-level documentation, and reliable B2B collaboration.</p>
					<div class="actions">
						<a class="button" href="/portfolio/"><span>Catalogue downloads</span>${ARROW_SVG}</a>
						<a class="button white" href="/quality/"><span>Quality practices</span>${ARROW_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media center-crop">
					<img src="${ASSET}/manufacturing-precision.jpg" alt="Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments">
				</div>
			</section>

			<section class="subpage-section">
				<span class="ref-kicker">Three core principles</span>
				<h2>How we approach surgical instrumentation and buyer support.</h2>
				<div class="pillars-grid">
					<article class="surface-card">
						<div class="surface-card-num">01</div>
						<h3>Seven Focused Specialties</h3>
						<p>Dedicated product catalogues spanning Orthopedic Spinal, Titanium Ophthalmic, Laryngoscopes, Liposuction Cannulas, Plastic Surgery, Retractor Systems, and Veterinary Orthopedic Implants.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">02</div>
						<h3>Specification-First Quoting</h3>
						<p>Every enquiry is reviewed against verified item codes, material grades (such as AISI 304 stainless steel, titanium, and Tungsten Carbide inserts), and buyer documentation needs.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">03</div>
						<h3>Direct Sialkot Access</h3>
						<p>Direct communication with our office at ${BUSINESS.fullAddress} via email, telephone, and WhatsApp — no intermediary delays.</p>
					</article>
				</div>
			</section>

			<section class="subpage-section compact">
				<div class="audience-panel audience-panel-soft">
					<div class="audience-copy">
						<span class="ref-kicker">Capabilities &amp; commercial scope</span>
						<h3>Built for both clinical teams and international distributors.</h3>
						<ul class="checks">
							<li>Seven structured PDF catalogues with exact item-code reference tables</li>
							<li>Bulk wholesale, distributor onboarding, and private-label enquiries</li>
							<li>Item-specific product documentation and compatibility verification</li>
							<li>Human healthcare and small-animal veterinary orthopedic ranges</li>
						</ul>
						<div class="actions">
							<a class="button" href="/for-professionals/"><span>For Professionals</span>${ARROW_SVG}</a>
							<a class="button white" href="/for-b2b-sales/"><span>For B2B / Sales</span>${ARROW_SVG}</a>
						</div>
					</div>
					<img class="audience-img-contain" src="${ASSET}/surgical-instruments-blueprint.jpg" alt="Technical engineering blueprint of Medexos surgical instruments" loading="lazy">
				</div>
			</section>

			${renderContactBand('Want to discuss our capabilities?', 'Reach Medexos Surgical Enterprises in Sialkot directly to review our instrument ranges or initiate a trade discussion.')}`;
		},
	},

	'/for-professionals/': {
		slug: 'for-professionals',
		title: 'Surgical Instruments for Healthcare Professionals | Medexos',
		description:
			'Browse Medexos surgical instrument catalogues by specialty for human and veterinary practice. Request item specifications, catalogues, or direct clinical support.',
		templateFile: 'for-professionals.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'For Professionals' }])}
					<span class="ref-kicker">For Healthcare &amp; Veterinary Professionals</span>
					<h1>Instruments built around clinical requirements.</h1>
					<p class="page-hero-lead">Explore seven specialty surgical catalogues covering human healthcare and veterinary orthopedic procedures, review exact item dimensions and edge grades, and request specification details directly from Medexos.</p>
					<div class="actions">
						<a class="button" href="/portfolio/"><span>Catalogue downloads</span>${ARROW_SVG}</a>
						<a class="button white" href="/contact/?enquiry=specification"><span>Request product info</span>${ARROW_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media">
					<img src="${ASSET}/healthcare-professional.jpg" alt="Healthcare professional in clinical coat with stethoscope">
				</div>
			</section>

			<section class="subpage-section">
				<span class="ref-kicker">Clinical enquiry workflow</span>
				<h2>Four clear steps from specialty selection to instrument delivery.</h2>
				<div class="steps-grid">
					<article class="surface-card">
						<div class="surface-card-num">01</div>
						<h3>Select Specialty</h3>
						<p>Open the matching catalogue page for orthopedic spine, ophthalmic, airway, aesthetic, retractor, or veterinary sets.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">02</div>
						<h3>Inspect Codes</h3>
						<p>Request the approved PDF catalogue by email and verify bite sizes, tip widths, hub fittings, or blade profiles.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">03</div>
						<h3>Confirm Variants</h3>
						<p>Check straight vs. curved tips, edge tiers (Supercut / TC), locking options, and compatibility in writing.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">04</div>
						<h3>Request Quotation</h3>
						<p>Submit your itemized reference list via our Contact page or WhatsApp for a written quotation and documentation pack.</p>
					</article>
				</div>
			</section>

			<section class="subpage-section compact">
				<span class="ref-kicker">Specialty catalogue directory</span>
				<h2>Explore all seven clinical &amp; veterinary ranges.</h2>
				<div class="disciplines-grid">
					${CATALOGUES.map(
						(c) => `
						<article class="discipline-item">
							<span class="spec-series-code">${escapeHtml(c.codeSeries)}</span>
							<h3>${escapeHtml(c.title)}</h3>
							<p>${escapeHtml(c.summary)}</p>
							<a class="card-link" href="/${c.slug}/">Open catalogue page ${ARROW_SVG}</a>
						</article>`
					).join('')}
				</div>
				<div class="actions">
					<a class="button" href="/portfolio/"><span>Open Catalogue Hub</span>${ARROW_SVG}</a>
					<a class="button white" href="/surgical-instrument-buying-guide/"><span>Read Surgical Buying Guide</span>${ARROW_SVG}</a>
				</div>
			</section>

			${renderContactBand('Need details on a specific instrument pattern?', 'Send us the catalogue reference code or clinical description via WhatsApp, phone, or our Contact page.')}`;
		},
	},

	'/for-b2b-sales/': {
		slug: 'for-b2b-sales',
		title: 'B2B Surgical Instruments Wholesale & OEM Supply | Medexos',
		description:
			'Partner with Medexos Surgical for bulk wholesale orders, distributor catalogue supply, and custom specification enquiries across seven surgical ranges.',
		templateFile: 'for-b2b-sales.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'For B2B / Sales' }])}
					<span class="ref-kicker">For Distributors, Procurement &amp; Wholesale Buyers</span>
					<h1>B2B surgical instrument wholesale &amp; commercial supply.</h1>
					<p class="page-hero-lead">Medexos Surgical Enterprises supports regional distributors, hospital tenders, and OEM buyers with direct factory communication from Sialkot, complete PDF catalogues, and structured item-level quotations.</p>
					<div class="actions">
						<a class="button" href="/b2b-partnerships/"><span>Start a B2B partnership</span>${ARROW_SVG}</a>
						<a class="button white" href="/contact/?enquiry=quote"><span>Request wholesale quote</span>${ARROW_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media">
					<img src="${ASSET}/b2b-consultant.jpg" alt="Medical equipment B2B consultant in a surgical instruments showroom">
				</div>
			</section>

			<section class="subpage-section">
				<span class="ref-kicker">What we offer trade buyers</span>
				<h2>Structured commercial support for distributors and institutional procurement.</h2>
				<div class="pillars-grid">
					<article class="surface-card">
						<div class="surface-card-num">01</div>
						<h3>Wholesale &amp; Bulk Orders</h3>
						<p>Line-item quotations across individual reference codes, complete surgical trays, and recurring regional distributor restock orders.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">02</div>
						<h3>Private-Label &amp; OEM Enquiries</h3>
						<p>Share your target specification, packaging, and marking preferences so our team can confirm feasible configurations in writing.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">03</div>
						<h3>Tender &amp; Documentation Coordination</h3>
						<p>Request available product specifications, labelling information, and supporting documentation matched to your exact quoted item list.</p>
					</article>
				</div>
			</section>

			<section class="subpage-section compact">
				<div class="surface-card soft surface-card-lg">
					<span class="ref-kicker">How a B2B enquiry moves forward</span>
					<h2>From catalogue shortlist to written commercial offer.</h2>
					<ul class="checks">
						<li>Shortlist your priority specialty catalogues in the Medexos Product Portfolio</li>
						<li>Share destination market, customer channel, and itemized reference codes</li>
						<li>Confirm material grades, packaging, and documentation requirements</li>
						<li>Receive a written quotation and evaluation schedule directly from Sialkot</li>
					</ul>
					<div class="actions">
						<a class="button" href="/b2b-partnerships/"><span>Explore B2B Partnerships</span>${ARROW_SVG}</a>
						<a class="button white" href="/surgical-instrument-distributor-guide/"><span>Read Distributor Guide</span>${ARROW_SVG}</a>
						<a class="button white" href="/portfolio/"><span>Catalogue Downloads</span>${ARROW_SVG}</a>
					</div>
				</div>
			</section>

			${renderContactBand('Planning a wholesale or distributor order?', 'Send your itemized requirements through our Contact page or message us directly on WhatsApp.')}`;
		},
	},

	'/b2b-partnerships/': {
		slug: 'b2b-partnerships',
		title: 'Surgical Instrument Distributor Partnerships | Medexos',
		description:
			'Start a commercial distribution partnership with Medexos Surgical Enterprises. Share your target markets, priority ranges, and volume forecasts for evaluation.',
		templateFile: 'b2b-partnerships.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([
						{ href: '/', label: 'Home' },
						{ href: '/for-b2b-sales/', label: 'For B2B / Sales' },
						{ label: 'B2B Partnerships' },
					])}
					<span class="ref-kicker">B2B Partnerships</span>
					<h1>Start a commercial distribution partnership with Medexos.</h1>
					<p class="page-hero-lead">A direct, focused entry point for regional surgical distributors, importers, and procurement partners evaluating Medexos Surgical Enterprises for recurring instrument and veterinary implant supply.</p>
					<div class="actions">
						<a class="button" href="/contact/?enquiry=partnership"><span>Request partnership review</span>${ARROW_SVG}</a>
						<a class="button white" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media">
					<img src="${ASSET}/b2b-consultant.jpg" alt="Medical equipment B2B consultant in a surgical instruments showroom">
				</div>
			</section>

			<section class="subpage-section">
				<div class="two-col-grid">
					<article class="surface-card">
						<span class="ref-kicker">Why partner with Medexos</span>
						<h3>Direct manufacturer access across seven product lines.</h3>
						<ul class="checks">
							<li>Single point of contact in Sialkot for quotes, catalogues, and documentation</li>
							<li>Seven complete specialty PDFs spanning human surgical &amp; veterinary orthopedic ranges</li>
							<li>Transparent item-code quoting for repeat distributor stock orders</li>
							<li>Direct WhatsApp, telephone, and email follow-up</li>
						</ul>
					</article>
					<article class="surface-card soft">
						<span class="ref-kicker">What to share first</span>
						<h3>Introduce your market and priority ranges.</h3>
						<p>Include your company name, country/region, priority Medexos catalogues, and estimated initial order scope. Our commercial team will respond directly with catalogue access and next steps.</p>
						<div class="actions actions-bottom">
							<a class="button" href="/contact/?enquiry=partnership"><span>Open Contact Form</span>${ARROW_SVG}</a>
							<a class="button white" href="/for-b2b-sales/"><span>For B2B / Sales</span>${ARROW_SVG}</a>
							<a class="button white" href="/portfolio/"><span>Product Portfolio</span>${ARROW_SVG}</a>
						</div>
					</article>
				</div>
			</section>

			${renderContactBand('Ready to evaluate a Medexos distribution partnership?', 'Message our team on WhatsApp or send a structured partnership enquiry on the Contact page.')}`;
		},
	},

	'/quality/': {
		slug: 'quality',
		title: 'Surgical Instrument Quality & Documentation | Medexos',
		description:
			'Review Medexos quality practices, instrument material specifications, and how procurement teams request product documentation against quoted references.',
		templateFile: 'quality.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Quality' }])}
					<span class="ref-kicker">Quality &amp; Documentation</span>
					<h1>Built on specification accuracy and transparent product records.</h1>
					<p class="page-hero-lead">Medexos Surgical Enterprises supports clinical and B2B procurement teams with clearly coded catalogues, verified material callouts across our product lines, and direct documentation follow-up against quoted item references.</p>
					<div class="actions">
						<a class="button" href="/contact/?enquiry=documentation"><span>Request documentation</span>${ARROW_SVG}</a>
						<a class="button white" href="/surgical-instrument-documentation-guide/"><span>Documentation guide</span>${ARROW_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media center-crop">
					<img src="${ASSET}/manufacturing-precision.jpg" alt="Precision CNC manufacturing, technical blueprint, and finished Medexos surgical instruments">
				</div>
			</section>

			<section class="subpage-section compact">
				<div class="quote-band">
					<span class="ref-kicker">Our quality principle</span>
					<blockquote>&ldquo;Reliable surgical procurement begins when every item code, material grade, and documentation requirement is confirmed clearly in writing before an order is placed.&rdquo;</blockquote>
					<p>We verify material callouts, dimensional references, and available product records directly against each item quoted for your destination market.</p>
				</div>
			</section>

			<section class="subpage-section compact">
				<span class="ref-kicker">Verified catalogue practices</span>
				<h2>Material specifications and documentation transparency across our ranges.</h2>
				<div class="pillars-grid">
					<article class="surface-card">
						<div class="surface-card-num">01</div>
						<h3>Documented Catalogue Specs</h3>
						<p>Our catalogues specify concrete technical details where published — including titanium ophthalmic micro-forceps, AISI 304 ISO 7376 compatible laryngoscopes, Tungsten Carbide and Supercut scissors, and sharpness-tested Kerrison bone punches.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">02</div>
						<h3>Item-Level Documentation</h3>
						<p>Procurement and quality teams can request product specifications, labelling details, and available compliance records tied directly to the item codes and destination market on their quotation.</p>
					</article>
					<article class="surface-card">
						<div class="surface-card-num">03</div>
						<h3>Written Compatibility Checks</h3>
						<p>For modular assemblies such as retractor frames/blades, cannula hub connectors, and veterinary TTA implant sets, our team confirms fitting and sizing compatibility in writing prior to dispatch.</p>
					</article>
				</div>
			</section>

			<section class="subpage-section compact">
				<div class="mx-cert-library">
					<div class="mx-cert-library-head">
						<span class="ref-kicker">Documentation Library</span>
						<h2>Certificates &amp; Supporting Documents</h2>
						<p>Certificate scans and supporting documents.</p>
					</div>
					<div class="mx-cert-grid">
						${[
							['ISO 9001 Certificate', 'Quality management system certificate'],
							['ISO 13485 Certificate', 'Medical devices quality management system certificate'],
							['CE Declaration of Conformity', 'Product conformity documentation'],
							['SIMAP Membership', 'Association membership document'],
							['SCCI Membership', 'Chamber membership document'],
							['FDA / cGMP', 'Supporting manufacturing documentation'],
						]
							.map(
								([title, desc]) => `
							<article class="mx-cert-card">
								<img src="${ASSET}/certificates/certificate-placeholder.svg" alt="${escapeHtml(title)} document placeholder" loading="lazy">
								<h3>${escapeHtml(title)}</h3>
								<p>${escapeHtml(desc)}</p>
							</article>`
							)
							.join('')}
					</div>
				</div>
			</section>

			${renderContactBand('Need product specifications or compliance documentation?', 'Send your shortlisted item codes and destination market to receive direct documentation guidance from Medexos.')}`;
		},
	},

	'/portfolio/': {
		slug: 'portfolio',
		title: 'Surgical Instrument Catalogues & Downloads | Medexos',
		description:
			'Browse and request all seven Medexos surgical instrument catalogues: orthopedic spinal, ophthalmic, laryngoscopes, liposuction, plastic surgery, retractors, and vet.',
		templateFile: 'portfolio.json',
		isDraft: false,
		renderBody() {
			return `
			<section class="page-hero">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Catalogue Downloads' }])}
					<span class="ref-kicker">Catalogue Downloads Hub</span>
					<h1>Seven surgical instrument catalogues.</h1>
					<p class="page-hero-lead">Browse our complete portfolio covering human surgical specialties and veterinary orthopedic implants. Select any catalogue below to inspect verified product groupings, request the approved PDF link by email, or submit a quotation enquiry.</p>
					<div class="actions">
						<a class="button" href="/contact/?enquiry=quote"><span>Request wholesale quote</span>${ARROW_SVG}</a>
						<a class="button white" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
					</div>
				</div>
				<div class="page-hero-media contain">
					<img src="${ASSET}/surgical-instruments-blueprint.jpg" alt="Technical engineering blueprint of Medexos surgical instruments">
				</div>
			</section>

			<section class="portfolio portfolio-subpage" id="catalogues">
				<span class="ref-kicker">Available editions</span>
				<h2>Request any Medexos PDF catalogue.</h2>
				<p>Every Medexos catalogue has its own dedicated page with item-code families, procurement checklists, direct PDF email delivery, and quotation links.</p>
				${renderCataloguesGrid()}
			</section>

			<section class="subpage-section compact">
				<span class="ref-kicker">Supporting procurement resources</span>
				<h2>Practical buying &amp; documentation guides.</h2>
				${renderGuidesStrip()}
			</section>

			${renderContactBand('Looking for a specific instrument or bulk pricing?', 'Contact Medexos Surgical Enterprises with your catalogue codes or target specialty requirements.')}`;
		},
	},

	'/contact/': {
		slug: 'contact',
		title: 'Contact Medexos Surgical Enterprises | Request Quote',
		description:
			'Contact Medexos Surgical Enterprises in Sialkot by phone, email, WhatsApp, or enquiry form for catalogue requests, bulk orders, and commercial quotations.',
		templateFile: 'contact.json',
		isDraft: false,
		includeFormScript: true,
		renderBody() {
			return `
			<section class="mx-contact-split-hero" aria-label="Contact Medexos Surgical Enterprises">
				<div class="mx-contact-white-card">
					<div>
						${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Contact' }])}
						<span class="ref-kicker">Direct Communication</span>
						<h1>Contact.</h1>
						<p class="page-hero-lead">Reach Medexos Surgical Enterprises directly for approved specialty catalogue PDFs, item-level specifications, wholesale bulk quotations, and international distribution discussions.</p>
					</div>

					<ul class="mx-contact-icon-list">
						<li class="mx-contact-icon-row">
							<span class="mx-contact-icon-box" aria-hidden="true">${PHONE_SVG}</span>
							<div>
								<span class="mx-contact-icon-label">Telephone &amp; WhatsApp</span>
								<span class="mx-contact-icon-val"><a href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a></span>
							</div>
						</li>
						<li class="mx-contact-icon-row">
							<span class="mx-contact-icon-box" aria-hidden="true">${MAIL_SVG}</span>
							<div>
								<span class="mx-contact-icon-label">Email</span>
								<span class="mx-contact-icon-val"><a href="mailto:${BUSINESS.email}">${BUSINESS.email}</a></span>
							</div>
						</li>
						<li class="mx-contact-icon-row">
							<span class="mx-contact-icon-box" aria-hidden="true">${PIN_SVG}</span>
							<div>
								<span class="mx-contact-icon-label">Office &amp; Manufacturing Location</span>
								<span class="mx-contact-icon-val">${BUSINESS.addressLine}, ${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}</span>
							</div>
						</li>
					</ul>

					<div class="actions">
						<a class="button medexos-whatsapp" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer">
							<span>WhatsApp Enquiry</span>
							${WHATSAPP_SVG}
						</a>
						<a class="button alt" href="/portfolio/">
							<span>Catalogue Downloads</span>
							${ARROW_SVG}
						</a>
					</div>
				</div>

				<figure class="mx-contact-media-card">
					<img src="${ASSET}/medexos-factory-concept.png" alt="Conceptual architectural illustration of a modern precision surgical instrument manufacturing facility (concept visual only)">
					<figcaption class="mx-contact-media-caption">Conceptual architectural visual for Medexos &mdash; not an actual photograph of the premises.</figcaption>
				</figure>
			</section>

			<section class="subpage-section compact" aria-label="Owner introduction">
				<div class="mx-contact-owner-panel">
					<figure class="mx-owner-portrait-wrap">
						<div class="mx-owner-portrait-frame">
							<img src="${ASSET}/muhammad-omer-portrait.png" alt="Portrait of Muhammad Omer, Owner of Medexos Surgical Enterprises" loading="lazy">
						</div>
					</figure>

					<div class="mx-owner-intro-copy">
						<div class="mx-owner-brand-logo">
							<img src="${ASSET}/logo.png" alt="${BUSINESS.shortName}">
						</div>
						<span class="ref-kicker">Direct Leadership &amp; Accountability</span>
						<h2>Muhammad Omer</h2>
						<p class="mx-owner-role">Owner &middot; Medexos Surgical Enterprises</p>
						<p>Medexos Surgical Enterprises is built around direct, accountable communication from Sialkot across all seven human surgical and veterinary orthopedic catalogues.</p>
						<p>Whether you are a hospital procurement specialist, clinician, or regional distributor evaluating repeat supply, our office reviews item codes, material specifications, and written quotations directly without intermediary delays.</p>
						<div class="actions">
							<a class="button" href="#enquiry-form"><span>Send a Direct Enquiry</span>${ARROW_SVG}</a>
							<a class="button white" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
						</div>
					</div>
				</div>
			</section>

			<section class="subpage-section compact" aria-label="Location and address">
				<div class="mx-contact-map-grid">
					<figure class="mx-contact-map-frame">
						<img src="${ASSET}/medexos-map-placeholder.png" alt="Visual placeholder map showing Kotli Loharan, Sialkot with an unverified Medexos pin (not for directions)" loading="lazy">
						<figcaption class="mx-contact-media-caption">Visual map placeholder &mdash; pin location near Kotli Loharan is unverified and not for directions.</figcaption>
					</figure>

					<aside class="mx-contact-address-card">
						<div>
							<span class="ref-kicker">Manufacturing &amp; Trade Office</span>
							<h2>Kotli Loharan, Sialkot</h2>
							<address class="address-meta">
								<strong>${BUSINESS.name}</strong><br>
								${BUSINESS.addressLine}<br>
								${BUSINESS.city} &ndash; ${BUSINESS.postalCode}, ${BUSINESS.country}<br>
								<a href="${BUSINESS.phoneHref}">${BUSINESS.phone}</a> &middot; <a href="mailto:${BUSINESS.email}">${BUSINESS.email}</a>
							</address>
						</div>

						<p class="mx-map-placeholder-note">Visual placeholder only: the Medexos pin shown near Kotli Loharan is unverified and must not be used for directions. A directions link will only be enabled once exact premises coordinates are confirmed.</p>

						<div class="actions">
							<a class="button white" href="${BUSINESS.social.instagram}" target="_blank" rel="noopener noreferrer">Instagram</a>
							<a class="button white" href="${BUSINESS.social.linkedin}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
						</div>
					</aside>
				</div>
			</section>

			<section class="subpage-section compact" id="enquiry-form">
				<div class="contact-main-grid">
					<div class="surface-card surface-card-lg">
						<span class="ref-kicker">Write to us</span>
						<h2>Send a quotation or product enquiry</h2>
						<p>Select your enquiry type and relevant catalogue range below. Include reference codes, quantities, and destination market if you are requesting a written commercial quotation.</p>

						<div class="notice notice-ok catalogue-form-notice" data-preview-contact-notice tabindex="-1" hidden></div>

						<form class="form" data-preview-contact-form>
							<div class="form-row-two">
								<div>
									<label for="mc-name">Full name</label>
									<input id="mc-name" name="name" type="text" required autocomplete="name">
								</div>
								<div>
									<label for="mc-email">Business email</label>
									<input id="mc-email" name="email" type="email" required autocomplete="email">
								</div>
							</div>

							<div class="form-row-two">
								<div>
									<label for="mc-company">Company / Clinic / Hospital</label>
									<input id="mc-company" name="company" type="text" autocomplete="organization">
								</div>
								<div>
									<label for="mc-country">Country / Destination market</label>
									<input id="mc-country" name="country" type="text" autocomplete="country-name">
								</div>
							</div>

							<div class="form-row-two">
								<div>
									<label for="mc-type">Enquiry type</label>
									<select id="mc-type" name="enquiry_type">
										<option value="quote">Request Quotation / Bulk Order</option>
										<option value="partnership">B2B / Distributor Partnership</option>
										<option value="catalogue">Catalogue Information</option>
										<option value="specification">Product Specification / Custom OEM</option>
										<option value="documentation">Quality &amp; Documentation</option>
										<option value="general">General Enquiry</option>
									</select>
								</div>
								<div>
									<label for="mc-catalogue">Relevant catalogue range</label>
									<select id="mc-catalogue" name="catalogue">
										<option value="">Multiple / Not sure yet</option>
										${CATALOGUES.map(
											(c) => `<option value="${c.slug}">${escapeHtml(c.title)}</option>`
										).join('')}
									</select>
								</div>
							</div>

							<label for="mc-message">Item references, quantities, or enquiry details</label>
							<textarea id="mc-message" name="message" required placeholder="Share item codes (e.g. MRP, MTA, MLY, MLC, MPC, MI), target quantities, or questions."></textarea>

							<label class="check">
								<input type="checkbox" name="consent" required>
								<span>I agree that Medexos Surgical Enterprises may use these details to respond to my enquiry.</span>
							</label>

							<button type="submit">Send Enquiry</button>
						</form>
					</div>

					<aside class="quote-action-card" aria-label="What helps us quote faster">
						<span class="ref-kicker">Faster routing</span>
						<h3>What helps us quote faster</h3>
						<p>Share the details below so our Sialkot desk can respond with a complete, itemized commercial offer.</p>
						<ul class="quote-action-list">
							<li>Catalogue name and exact item codes (MRP, MTA, MLY, MLC, MPC, MI)</li>
							<li>Required quantities per code or complete procedure tray count</li>
							<li>Destination country and any required product documentation</li>
						</ul>
						<div class="actions">
							<a class="button white" href="/portfolio/"><span>Browse Catalogues</span>${ARROW_SVG}</a>
							<a class="button medexos-whatsapp" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
						</div>
					</aside>
				</div>
			</section>`;
		},
	},

	'/legal-notice/': {
		slug: 'legal-notice',
		title: 'Legal Notice | Medexos Surgical Enterprises',
		description: 'Website publisher identification and legal notice for Medexos Surgical Enterprises.',
		templateFile: 'legal-notice.json',
		isDraft: false,
		isLegal: true,
		renderBody() {
			return `
			<section class="page-hero single-col">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Legal Notice' }])}
					<span class="ref-kicker">Published for staging review</span>
					<h1>Legal Notice</h1>
					<p class="page-hero-lead">Website publisher identification and legal information for Medexos Surgical Enterprises. Complete the pending statutory details below before deploying live.</p>
				</div>
			</section>
			<section class="subpage-section compact">
				<div class="staging-completion-note">
					<strong>Details to Complete Before Live Deployment</strong>
					<ul>
						<li>Registered legal entity structure (e.g., sole proprietorship, partnership, or private limited company) and registration number</li>
						<li>Applicable tax, NTN, VAT, or export registration numbers</li>
						<li>Chamber of commerce or regulatory registration identifiers, if applicable</li>
						<li>Approved governing law and dispute resolution / jurisdiction statement</li>
					</ul>
				</div>
				<article class="legal-doc">
					<h2>1. Publisher &amp; Business Information</h2>
					<p><strong>${BUSINESS.name}</strong><br>Owner: Muhammad Omer<br>${BUSINESS.fullAddress}<br>Telephone / WhatsApp: ${BUSINESS.phone}<br>Email: ${BUSINESS.email}</p>
					<h2>2. Company Registration &amp; Tax Identifiers</h2>
					<p>Official legal entity form, registration numbers, and applicable tax or export identifiers will be inserted here once confirmed before live deployment.</p>
					<h2>3. Liability for Content &amp; External Links</h2>
					<p>Website content is prepared with care for informational and B2B enquiry purposes. External links (WhatsApp, Instagram, LinkedIn) lead to third-party platforms outside Medexos control.</p>
					<h2>4. Intellectual Property</h2>
					<p>Texts, catalogue layouts, technical graphics, and brand marks belong to Medexos Surgical Enterprises or their respective rights holders.</p>
				</article>
			</section>`;
		},
	},

	'/privacy-policy/': {
		slug: 'privacy-policy',
		title: 'Privacy Policy | Medexos Surgical Enterprises',
		description: 'Privacy notice explaining how Medexos Surgical Enterprises handles website and catalogue enquiries.',
		templateFile: 'privacy-policy.json',
		isDraft: false,
		isLegal: true,
		renderBody() {
			return `
			<section class="page-hero single-col">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Privacy Policy' }])}
					<span class="ref-kicker">Published for staging review</span>
					<h1>Privacy Policy</h1>
					<p class="page-hero-lead">Information on how Medexos Surgical Enterprises processes enquiry and catalogue request data. Complete the pending processor and retention disclosures before live deployment.</p>
				</div>
			</section>
			<section class="subpage-section compact">
				<div class="staging-completion-note">
					<strong>Details to Complete Before Live Deployment</strong>
					<ul>
						<li>Live web hosting provider name, country/region, and server log retention period</li>
						<li>Authenticated SMTP / transactional email provider delivering catalogue and contact messages</li>
						<li>Confirmed retention periods for enquiry emails and quotation records</li>
						<li>Applicable data protection law(s) for Medexos operating and destination markets, plus user rights procedures</li>
						<li>Cookie, analytics, and Google Fonts disclosures matching the live production plugin setup</li>
					</ul>
				</div>
				<article class="legal-doc">
					<h2>1. Data Controller</h2>
					<p><strong>${BUSINESS.name}</strong> (Owner: Muhammad Omer)<br>${BUSINESS.fullAddress}<br>Email: ${BUSINESS.email} &middot; Telephone: ${BUSINESS.phone}</p>
					<h2>2. Data Collected Through Catalogue &amp; Contact Forms</h2>
					<p>When you submit a catalogue request or commercial quotation form, we process your name, business email address, optional company/clinic name, country, selected catalogue, and enquiry notes to deliver the requested catalogue link and respond to your enquiry.</p>
					<h2>3. Hosting, Email Delivery &amp; Third-Party Processors</h2>
					<p>Exact hosting provider, SMTP relay, and log retention disclosures must be confirmed against the production server configuration before live launch.</p>
					<h2>4. External Messaging &amp; Social Links</h2>
					<p>Clicking WhatsApp Enquiry, Instagram, or LinkedIn opens those external services under their own privacy policies.</p>
				</article>
			</section>`;
		},
	},

	'/terms-and-conditions/': {
		slug: 'terms-and-conditions',
		title: 'Terms and Conditions | Medexos Surgical Enterprises',
		description: 'Commercial terms and conditions for enquiries and supply by Medexos Surgical Enterprises.',
		templateFile: 'terms-and-conditions.json',
		isDraft: false,
		isLegal: true,
		renderBody() {
			return `
			<section class="page-hero single-col">
				<div>
					${renderBreadcrumb([{ href: '/', label: 'Home' }, { label: 'Terms and Conditions' }])}
					<span class="ref-kicker">Published for staging review</span>
					<h1>Terms and Conditions</h1>
					<p class="page-hero-lead">General commercial terms and conditions for Medexos Surgical Enterprises B2B enquiries and supply. Complete the pending commercial and legal clauses before live deployment.</p>
				</div>
			</section>
			<section class="subpage-section compact">
				<div class="staging-completion-note">
					<strong>Details to Complete Before Live Deployment</strong>
					<ul>
						<li>Quotation validity period, accepted payment methods, deposit/balance milestones, and currencies</li>
						<li>Applicable Incoterms, shipping/customs responsibilities, and transit risk transfer</li>
						<li>Incoming inspection window, shortage/defect claim procedure, and returns policy</li>
						<li>Warranty terms, sterilization/reprocessing care exclusions, and limitation of liability wording</li>
						<li>Governing law, arbitration or court jurisdiction, and force majeure wording</li>
					</ul>
				</div>
				<article class="legal-doc">
					<h2>1. Scope of Commercial Enquiries</h2>
					<p>Product catalogues and website descriptions provided by <strong>${BUSINESS.name}</strong> (Owner: Muhammad Omer) are non-binding invitations for commercial enquiries. Binding supply agreements take effect only upon written quotation acceptance and order confirmation.</p>
					<h2>2. Quotations, Payment &amp; Delivery</h2>
					<p>Confirmed quotation validity, payment terms, Incoterms, and export documentation responsibilities must be finalized by Medexos Surgical Enterprises before live deployment.</p>
					<h2>3. Warranty, Inspection &amp; Governing Law</h2>
					<p>Approved incoming inspection periods, warranty/reprocessing clauses, and governing law/jurisdiction must be inserted before live deployment.</p>
				</article>
			</section>`;
		},
	},
};

// Seven dedicated commercial catalogue pillar routes
export const CATALOGUE_PAGES = Object.fromEntries(
	CATALOGUES.map((cat) => [
		`/${cat.slug}/`,
		{
			slug: cat.slug,
			title: cat.seoTitle,
			description: cat.seoDescription,
			templateFile: cat.templateFile,
			isDraft: false,
			catalogue: cat,
			includeFormScript: true,
			renderBody() {
				const quoteUrl = `/contact/?enquiry=quote&catalogue=${cat.slug}`;
				const relatedCats = cat.relatedCatalogues
					.map((slug) => CATALOGUE_BY_SLUG[slug])
					.filter(Boolean);
				const relatedGuides = cat.relatedGuides
					.map((slug) => SUPPORTING_GUIDES.find((g) => g.slug === slug))
					.filter(Boolean);

				return `
				<section class="catalogue-pillar-hero">
					<div>
						${renderBreadcrumb([
							{ href: '/', label: 'Home' },
							{ href: '/portfolio/', label: 'Catalogues' },
							{ label: cat.title },
						])}
						<span class="ref-kicker">Commercial Product Catalogue &middot; ${escapeHtml(cat.editionMeta)}</span>
						<h1>${escapeHtml(cat.title)}.</h1>
						<p class="page-hero-lead">${escapeHtml(cat.commercialIntro)}</p>
						<div class="catalogue-spec-bar" aria-label="Catalogue edition summary">
							<span>Series: ${escapeHtml(cat.codeSeries)}</span>
							<span>Edition: ${escapeHtml(cat.editionMeta)}</span>
							<span>Supply: Wholesale, Distributor &amp; Clinic Enquiries</span>
						</div>
						<div class="actions">
							<a class="button" href="#request-catalogue"><span>Request Catalogue PDF</span>${ARROW_SVG}</a>
							<a class="button alt" href="${quoteUrl}"><span>Request Quote</span>${ARROW_SVG}</a>
							<a class="button white" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
						</div>
					</div>
					<div class="catalogue-cover-frame">
						<img src="${COVERS}/${cat.coverFile}" alt="${escapeHtml(cat.title)} Medexos PDF catalogue cover">
					</div>
				</section>

				<section class="subpage-section">
					<span class="ref-kicker">Verified inside this catalogue</span>
					<h2>Product groupings covered in ${escapeHtml(cat.title)}</h2>
					<p>Every grouping below reflects the actual instrument families and reference series documented in the approved Medexos PDF catalogue.</p>
					<div class="spec-group-grid">
						${cat.groups
							.map(
								(grp) => `
							<article class="spec-group-card">
								<span class="spec-series-code">${escapeHtml(grp.code)}</span>
								<h3>${escapeHtml(grp.title)}</h3>
								<p>${escapeHtml(grp.detail)}</p>
							</article>`
							)
							.join('')}
					</div>
				</section>

				<section class="subpage-section compact">
					<span class="ref-kicker">Buyer preparation checklist</span>
					<h2>How to specify ${escapeHtml(cat.shortTitle)} orders without quotation delays</h2>
					<ol class="procurement-flow">
						${cat.checklist
							.map(
								(item) => `
							<li class="procurement-step">
								<span class="procurement-step-num">STEP ${escapeHtml(item.step)}</span>
								<h3>${escapeHtml(item.title)}</h3>
								<p>${escapeHtml(item.detail)}</p>
							</li>`
							)
							.join('')}
					</ol>
				</section>

				${renderProcurementContent(cat.slug, escapeHtml, ARROW_SVG)}

				<section class="subpage-section compact" id="request-catalogue">
					<div class="catalogue-action-grid">
						<div class="catalogue-detail-panel">
							<span class="ref-kicker">Instant catalogue request</span>
							<h2>Request the ${escapeHtml(cat.title)} PDF Catalogue</h2>
							<p>Complete the form below to receive the approved Medexos PDF download link by email. Your request is also sent separately to our Sialkot sales team if you include notes.</p>

							<div class="notice notice-ok catalogue-form-notice" data-preview-catalogue-notice tabindex="-1" hidden></div>

							<form class="form" data-preview-catalogue-form data-catalogue-slug="${cat.slug}" data-catalogue-title="${escapeHtml(cat.title)}" data-approved-pdf-url="${escapeHtml(cat.pdfUrl)}">
								<label for="m-name">Full name</label>
								<input id="m-name" name="name" type="text" required autocomplete="name">
								<label for="m-email">Business email</label>
								<input id="m-email" name="email" type="email" required autocomplete="email">
								<label for="m-company">Company / Clinic (optional)</label>
								<input id="m-company" name="company" type="text" autocomplete="organization">
								<label for="m-notes">Target codes or notes (optional)</label>
								<textarea id="m-notes" name="notes" placeholder="Optional: list item codes, quantities, or destination country."></textarea>
								<label class="check">
									<input type="checkbox" name="consent" required>
									<span>I agree that Medexos Surgical Enterprises may email me the requested catalogue link and respond to my enquiry.</span>
								</label>
								<button type="submit">Request Catalogue</button>
							</form>
						</div>

						<aside class="quote-action-card" aria-label="Request a commercial quotation">
							<span class="ref-kicker">Wholesale &amp; bulk pricing</span>
							<h3>Request a Written ${escapeHtml(cat.shortTitle)} Quotation</h3>
							<p>Already have your target item codes or tender schedule? Request a written distributor, hospital, or OEM quotation directly from Medexos Surgical Enterprises.</p>
							<ul class="quote-action-list">
								<li>Itemized wholesale &amp; bulk order pricing</li>
								<li>Distributor stock &amp; private-label enquiries</li>
								<li>Written product specification &amp; compatibility checks</li>
							</ul>
							<div class="actions">
								<a class="button white" href="${quoteUrl}"><span>Request Quote</span>${ARROW_SVG}</a>
								<a class="button medexos-whatsapp" href="${BUSINESS.whatsappUrl}" target="_blank" rel="noopener noreferrer"><span>WhatsApp Enquiry</span>${WHATSAPP_SVG}</a>
							</div>
						</aside>
					</div>
				</section>

				<section class="subpage-section compact">
					<div class="surface-card soft surface-card-lg">
						<span class="ref-kicker">Continue exploring</span>
						<h2>Related catalogues &amp; procurement guides</h2>
						<div class="actions">
							${relatedCats
								.map((rc) => `<a class="button white" href="/${rc.slug}/"><span>${escapeHtml(rc.title)}</span>${ARROW_SVG}</a>`)
								.join('')}
							${relatedGuides
								.map((rg) => `<a class="button alt" href="/${rg.slug}/"><span>${escapeHtml(rg.title)}</span>${ARROW_SVG}</a>`)
								.join('')}
							<a class="button" href="/portfolio/"><span>All 7 Catalogues</span>${ARROW_SVG}</a>
							<a class="button white" href="/for-b2b-sales/"><span>For B2B / Sales</span>${ARROW_SVG}</a>
						</div>
					</div>
				</section>`;
			},
		},
	])
);

// Four preserved supporting buying guides
export const GUIDE_PAGES = Object.fromEntries(
	SUPPORTING_GUIDES.map((guide) => [
		`/${guide.slug}/`,
		{
			slug: guide.slug,
			title: guide.seoTitle,
			description: guide.seoDescription,
			isDraft: false,
			guide,
			includeGuideCss: true,
			renderBody() {
				return `
				<section class="page-hero single-col">
					<div>
						${renderBreadcrumb([
							{ href: '/', label: 'Home' },
							{ href: '/portfolio/', label: 'Catalogues' },
							{ label: guide.title },
						])}
						<span class="ref-kicker">Supporting Procurement Guide</span>
						<h1>${escapeHtml(guide.title)}</h1>
						<p class="page-hero-lead">${escapeHtml(guide.intro)}</p>
					</div>
				</section>

				<section class="subpage-section compact">
					<div class="mx-guide-flow" role="list">
						${guide.steps
							.map(
								(step, idx) => `
							<div class="mx-step" role="listitem">
								<span>0${idx + 1}</span>
								<strong>${escapeHtml(step)}</strong>
							</div>`
							)
							.join('')}
					</div>
					<article class="legal-doc">
						${guide.sections
							.map(
								(sec) => `
							<h2>${escapeHtml(sec.heading)}</h2>
							<p>${escapeHtml(sec.body)}</p>`
							)
							.join('')}
						<h2>Related Medexos Pages</h2>
						<ul>
							${guide.relatedLinks
								.map((link) => `<li><a href="${link.href}">${escapeHtml(link.label)}</a></li>`)
								.join('')}
						</ul>
					</article>
				</section>

				${renderProcurementContent(guide.slug, escapeHtml, ARROW_SVG)}

				${renderContactBand()}`;
			},
		},
	])
);

export const ALL_PREVIEW_PAGES = {
	...PAGES,
	...CATALOGUE_PAGES,
	...GUIDE_PAGES,
};

export function renderPageHtml(route) {
	const page = ALL_PREVIEW_PAGES[route];
	if (!page) {
		return null;
	}

	const canonical = `${BUSINESS.siteUrl}${route}`;
	const schemaJson = buildSchemaGraph(route, page);

	return `<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>${escapeHtml(page.title)}</title>
	<meta name="description" content="${escapeHtml(page.description)}">
	<meta property="og:type" content="website">
	<meta property="og:title" content="${escapeHtml(page.title)}">
	<meta property="og:description" content="${escapeHtml(page.description)}">
	<meta property="og:url" content="${escapeHtml(canonical)}">
	<link rel="canonical" href="${escapeHtml(canonical)}">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="/medexos-surgical/style.css">
	<link rel="stylesheet" href="/medexos-surgical/assets/reference-layout.css">
	${page.includeGuideCss ? '<link rel="stylesheet" href="/mu-plugins/medexos-core/assets/guides.css">' : ''}
	<script type="application/ld+json">${schemaJson}</script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

${renderHeader(route)}

<main id="main" class="wrap">
${page.renderBody()}
</main>

${renderCredentialsStrip()}

${renderFooter()}

<script src="/medexos-surgical/assets/menu.js" defer></script>
${page.includeFormScript ? '<script src="/preview/preview-catalogue.js" defer></script>' : ''}
</body>
</html>`;
}
