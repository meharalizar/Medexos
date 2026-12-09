import fs from 'node:fs/promises';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { PROCUREMENT_CONTENT } from './procurement-content.mjs';
import {
	BUSINESS,
	PAGES,
	CATALOGUES,
	CATALOGUE_PAGES,
	GUIDE_PAGES,
	ALL_PREVIEW_PAGES,
	renderPageHtml,
} from './pages.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');

const APPROVED_WEBSITE_IMAGES = [
	'medexos-homepage-hero-clean.png',
	'surgical-instruments-blueprint.jpg',
	'manufacturing-precision.jpg',
	'healthcare-professional.jpg',
	'b2b-consultant.jpg',
	'medexos-factory-concept.png',
	'muhammad-omer-portrait.png',
	'medexos-map-placeholder.png',
];

const HOME_PAGE_IMAGES = [
	'medexos-homepage-hero-clean.png',
	'manufacturing-precision.jpg',
	'healthcare-professional.jpg',
	'b2b-consultant.jpg',
];

const CUSTOM_WIDGET_FILES = [
	'widget-hero.php',
	'widget-header.php',
	'widget-footer.php',
	'widget-catalogue-grid.php',
	'widget-catalogue-detail.php',
	'widget-request-catalogue-form.php',
	'widget-contact-details.php',
	'widget-enquiry-form.php',
	'widget-catalogue-viewer.php',
	'widget-feature-cards.php',
	'widget-image-content.php',
	'widget-procurement-steps.php',
];

const REUSABLE_BLOCK_FILES = [
	'hero.json',
	'about.json',
	'for-professionals.json',
	'b2b.json',
	'catalogue-grid.json',
	'catalogue-request.json',
	'contact.json',
	'header.json',
	'footer.json',
];

const REQUIRED_FILES = [
	'medexos-surgical/style.css',
	'medexos-surgical/functions.php',
	'medexos-surgical/header.php',
	'medexos-surgical/footer.php',
	'medexos-surgical/front-page.php',
	'medexos-surgical/page.php',
	'medexos-surgical/index.php',
	'medexos-surgical/inc/theme-options.php',
	'medexos-surgical/inc/widgets.php',
	'plugin/medexos-core/medexos-core.php',
	'mu-plugins/medexos-core/demo-importer.php',
	'medexos-surgical/templates/elementor-full-width.php',
	'medexos-surgical/assets/reference-layout.css',
	'medexos-surgical/assets/menu.js',
	'medexos-surgical/assets/logo.png',
	...APPROVED_WEBSITE_IMAGES.map((file) => `medexos-surgical/assets/${file}`),
	'mu-plugins/medexos-mu-loader.php',
	'mu-plugins/medexos-core/catalogue-data.php',
	'mu-plugins/medexos-core/catalogue-requests.php',
	'mu-plugins/medexos-core/rank-math-seo.php',
	'mu-plugins/medexos-core/shared-layouts.php',
	'mu-plugins/medexos-core/site-updater.php',
	'mu-plugins/medexos-core/elementor/class-medexos-elementor.php',
	...CUSTOM_WIDGET_FILES.map((f) => `mu-plugins/medexos-core/elementor/widgets/${f}`),
	'mu-plugins/medexos-core/release-data/pages-manifest.json',
	'mu-plugins/medexos-core/assets/guides.css',
	...CATALOGUES.map((item) => `mu-plugins/medexos-core/assets/covers/${item.coverFile}`),
	...REUSABLE_BLOCK_FILES.map((f) => `reusable-blocks/${f}`),
	'dist/medexos-surgical.zip',
	'dist/medexos-core.zip',
	'dist/medexos-reusable-blocks.zip',
	'dist/medexos-pages-import.xml',
	'dist/medexos-theme-options.json',
	'dist/catalogue-links.json',
	'KEYWORD-MAP.md',
	'PAGE-MAP.md',
	'RELEASE-SETUP.md',
	'README.md',
];

async function verify() {
	for (const relPath of REQUIRED_FILES) {
		await fs.access(path.join(rootDir, relPath));
	}

	// Verify Author: Ali Zar and Theme Options / Widget Areas
	const styleCss = await fs.readFile(path.join(rootDir, 'medexos-surgical', 'style.css'), 'utf-8');
	if (!styleCss.includes('Author: Ali Zar')) {
		throw new Error('medexos-surgical/style.css must declare Author: Ali Zar');
	}

	const muLoader = await fs.readFile(path.join(rootDir, 'mu-plugins', 'medexos-mu-loader.php'), 'utf-8');
	if (!muLoader.includes('Author: Ali Zar') || !muLoader.includes("add_action('elementor/loaded'")) {
		throw new Error('mu-plugins/medexos-mu-loader.php must declare Author: Ali Zar and guard Elementor loading');
	}

	const themeOptionsPhp = await fs.readFile(path.join(rootDir, 'medexos-surgical', 'inc', 'theme-options.php'), 'utf-8');
	if (
		!themeOptionsPhp.includes(BUSINESS.social.instagram) ||
		!themeOptionsPhp.includes(BUSINESS.social.linkedin) ||
		!themeOptionsPhp.includes('medexos-homepage-hero-clean.png') ||
		!themeOptionsPhp.includes('medexos_whatsapp_number')
	) {
		throw new Error('theme-options.php missing verified social URLs, clean hero default, or WhatsApp migration');
	}

	// Verify validated Theme Options JSON export
	const themeOptsJson = JSON.parse(await fs.readFile(path.join(rootDir, 'dist', 'medexos-theme-options.json'), 'utf-8'));
	if (
		themeOptsJson.schema !== 'medexos-theme-options' ||
		themeOptsJson.options?.instagram_url !== BUSINESS.social.instagram ||
		themeOptsJson.options?.linkedin_url !== BUSINESS.social.linkedin ||
		!String(themeOptsJson.options?.hero_image_url || '').includes('medexos-homepage-hero-clean.png')
	) {
		throw new Error('dist/medexos-theme-options.json failed schema or default validation');
	}

	// Verify canonical catalogue-links.json & server-side PHP URL mapping
	const catLinksJson = JSON.parse(await fs.readFile(path.join(rootDir, 'dist', 'catalogue-links.json'), 'utf-8'));
	const catDataPhp = await fs.readFile(path.join(rootDir, 'mu-plugins', 'medexos-core', 'catalogue-data.php'), 'utf-8');
	for (const cat of CATALOGUES) {
		if (catLinksJson[cat.slug] !== cat.pdfUrl) {
			throw new Error(`dist/catalogue-links.json mismatch for ${cat.slug}`);
		}
		if (!catDataPhp.includes(cat.pdfUrl)) {
			throw new Error(`catalogue-data.php is missing exact approved PDF URL for ${cat.slug}`);
		}
	}

	// Verify WXR XML parses cleanly with Python ElementTree and contains all 29 pages + 9 blocks + 3 shared layouts
	const wxrCheck = execFileSync(
		'python3',
		[
			'-c',
			`
import xml.etree.ElementTree as ET, json, sys
tree = ET.parse('dist/medexos-pages-import.xml')
root = tree.getroot()
ns = {'wp': 'http://wordpress.org/export/1.2/'}
items = root.findall('./channel/item')
pages, blocks, layouts = [], [], []
seen = set()
for it in items:
    pt = it.findtext('wp:post_type', '', ns)
    slug = it.findtext('wp:post_name', '', ns)
    status = it.findtext('wp:status', '', ns)
    key = (pt, slug)
    assert key not in seen, f'Duplicate WXR item {key}'
    seen.add(key)
    metas = {m.findtext('wp:meta_key', '', ns): m.findtext('wp:meta_value', '', ns) for m in it.findall('wp:postmeta', ns)}
    el_raw = metas.get('_elementor_data', '')
    assert el_raw, f'Missing _elementor_data on {key}'
    el_parsed = json.loads(el_raw)
    assert isinstance(el_parsed, list) and len(el_parsed) >= 1, f'Empty _elementor_data on {key}'
    if pt == 'page':
        pages.append((slug, status))
    elif pt == 'elementor_library':
        blocks.append(slug)
    elif pt == 'medexos_layout':
        layouts.append(slug)
assert len(pages) == 29, f'Expected 29 pages in WXR, got {len(pages)}'
assert len(blocks) == 9, f'Expected 9 reusable blocks in WXR, got {len(blocks)}'
assert len(layouts) == 3, f'Expected 3 shared layouts in WXR, got {len(layouts)}'
drafts = sorted(s for s, st in pages if st == 'draft')
assert drafts == [], f'Expected all 29 staging pages published, got drafts: {drafts}'
published_slugs = {s for s, st in pages if st == 'publish'}
for req_legal in ('legal-notice', 'privacy-policy', 'terms-and-conditions'):
    assert req_legal in published_slugs, f'Expected {req_legal} published in staging WXR'
print(json.dumps({'pages': len(pages), 'blocks': len(blocks), 'layouts': len(layouts)}))
`,
		],
		{ cwd: rootDir, encoding: 'utf-8' }
	);
	JSON.parse(wxrCheck.trim());

	// Verify pages-manifest.json matches all 29 pages + 9 blocks + 2 layouts
	const manifest = JSON.parse(
		await fs.readFile(path.join(rootDir, 'mu-plugins', 'medexos-core', 'release-data', 'pages-manifest.json'), 'utf-8')
	);
	if (manifest.pages.length !== 29 || manifest.reusable_blocks.length !== 9 || manifest.shared_layouts.length !== 3) {
		throw new Error('pages-manifest.json count mismatch');
	}

	for (const catalogue of CATALOGUES) {
		const slug = `${catalogue.slug}-catalogue-viewer`;
		const page = manifest.pages.find((entry) => entry.slug === slug && entry.is_viewer);
		if (!page?.elementor_data.some((section) => section.elements.some((widget) => widget.widgetType === 'medexos-catalogue-viewer'))) {
			throw new Error(`Missing dedicated Elementor viewer for ${catalogue.slug}`);
		}
		const filename = new URL(catalogue.pdfUrl).pathname.split('/').pop();
		const pdf = await fs.readFile(path.join(rootDir, 'mu-plugins/medexos-core/assets/pdf', filename));
		if (pdf.subarray(0, 5).toString() !== '%PDF-') {
			throw new Error(`Invalid catalogue PDF header: ${filename}`);
		}
	}

	for (const [slug, [title, cards]] of Object.entries(PROCUREMENT_CONTENT)) {
		const page = manifest.pages.find((entry) => entry.slug === slug);
		const route = slug === 'home' ? '/' : `/${slug}/`;
		const widgets = function flatten(nodes) {
			return nodes.flatMap((node) => [node, ...flatten(node.elements || [])]);
		}(page?.elementor_data || []);
		const expectedHeadings = [title, ...cards.map(([heading]) => heading)];
		for (const heading of expectedHeadings) {
			if (!widgets.some((widget) => widget.widgetType === 'heading' && widget.settings.title === heading)) {
				throw new Error(`${slug} is missing the native Heading widget for "${heading}"`);
			}
		}
		if (!renderPageHtml(route)?.includes(title)) {
			throw new Error(`${route} is missing the new procurement section in the static preview`);
		}
	}

	// Verify exact approved hero across front-page.php, home.json, and homepage preview
	const frontPagePhp = await fs.readFile(path.join(rootDir, 'medexos-surgical', 'front-page.php'), 'utf-8');
	for (const file of ['manufacturing-precision.jpg', 'healthcare-professional.jpg', 'b2b-consultant.jpg']) {
		if (!frontPagePhp.includes(file)) {
			throw new Error(`medexos-surgical/front-page.php missing expected image "${file}"`);
		}
	}
	if (!frontPagePhp.includes('medexos_hero_image_data') || frontPagePhp.includes('medexos-homepage-hero.jpg') || frontPagePhp.includes('Code_Generated_Image')) {
		throw new Error('medexos-surgical/front-page.php must use Theme Options hero data and never legacy hero images');
	}

	const homeTemplateRaw = await fs.readFile(path.join(rootDir, 'elementor-templates', 'home.json'), 'utf-8');
	if (
		!homeTemplateRaw.includes('mx-native-hero') ||
		!homeTemplateRaw.includes('medexos-homepage-hero-clean.png') ||
		!homeTemplateRaw.includes('MEDEXOS.<span>')
	) {
		throw new Error('The home template must use the editable hero, restored MEDEXOS headline markup, and approved clean image');
	}

	const homePreviewHtml = renderPageHtml('/');
	if (!homePreviewHtml || !homePreviewHtml.includes('medexos-homepage-hero-clean.png')) {
		throw new Error('Homepage preview must render medexos-homepage-hero-clean.png');
	}
	if (homePreviewHtml.includes('medexos-homepage-hero.jpg') || homePreviewHtml.includes('Code_Generated_Image')) {
		throw new Error('Homepage preview must not reference legacy hero images');
	}
	if (homePreviewHtml.includes('Start with the right catalogue')) {
		throw new Error('Homepage preview must not append bolted-on procurement guidance below Contact CTA');
	}

	// Verify restored Quality template & Documentation Library
	const qualityTemplateRaw = await fs.readFile(path.join(rootDir, 'elementor-templates', 'quality.json'), 'utf-8');
	if (!qualityTemplateRaw.includes('quote-band') || !qualityTemplateRaw.includes('mx-cert-library')) {
		throw new Error('elementor-templates/quality.json must contain quote-band and mx-cert-library sections');
	}

	// Verify 6 editable pre-footer Quality cards template
	const sharedQualityRaw = await fs.readFile(path.join(rootDir, 'elementor-templates', 'quality-cards-section.json'), 'utf-8');
	for (const label of ['ISO 9001', 'ISO 13485', 'CE Marking', 'SIMAP', 'SCCI', 'FDA / cGMP']) {
		if (!sharedQualityRaw.includes(label)) {
			throw new Error(`quality-cards-section.json missing card "${label}"`);
		}
	}

	// Verify all 22 rendered preview HTML routes
	const allRoutes = Object.keys(ALL_PREVIEW_PAGES);
	const previewImagesSeen = new Set();
	let internalLinkChecks = 0;
	let assetChecks = 0;

	for (const route of allRoutes) {
		const html = renderPageHtml(route);
		if (!html) {
			throw new Error(`Failed to render preview HTML for ${route}`);
		}
		if (/\sstyle="/.test(html)) {
			throw new Error(`Inline style attribute found in rendered HTML for ${route}`);
		}
		if (
			!html.includes(BUSINESS.social.instagram) ||
			!html.includes(BUSINESS.social.linkedin) ||
			!html.includes('Catalogue Downloads') ||
			!html.includes('WhatsApp Enquiry')
		) {
			throw new Error(`Header social links, Catalogue Downloads, or WhatsApp CTA missing on ${route}`);
		}
		if (
			!html.includes('class="mx-credentials"') ||
			!html.includes('Quality Standards &amp; Memberships') ||
			!html.includes('FDA / cGMP')
		) {
			throw new Error(`Pre-footer 6-card Quality strip missing on ${route}`);
		}

		// Verify buying guides are excluded from BOTH header and footer menus (content remains intact)
		const headerMatch = html.match(/<div class="mx-site-header-shell[\s\S]*?<\/header>\s*<\/div>/);
		const footerMatch = html.match(/<footer class="footer">[\s\S]*?<\/footer>/);
		const chromeHtml = `${headerMatch ? headerMatch[0] : ''}\n${footerMatch ? footerMatch[0] : ''}`;
		for (const guideSlug of [
			'surgical-instrument-buying-guide',
			'orthopedic-spinal-and-retractor-buying-guide',
			'surgical-instrument-documentation-guide',
			'surgical-instrument-distributor-guide',
		]) {
			if (chromeHtml.includes(guideSlug)) {
				throw new Error(`Buying guide "${guideSlug}" must be excluded from header/footer menus on ${route}`);
			}
		}

		if (route === '/quality/') {
			if (!html.includes('class="quote-band"') || !html.includes('class="mx-cert-library"')) {
				throw new Error('Quality page preview missing quote-band or mx-cert-library');
			}
		}

		if (route === '/contact/') {
			if (
				!html.includes('Muhammad Omer') ||
				!html.includes('medexos-factory-concept.png') ||
				!html.includes('muhammad-omer-portrait.png') ||
				!html.includes('medexos-map-placeholder.png') ||
				!html.includes('mx-owner-brand-logo') ||
				!html.includes('quote-action-list') ||
				html.includes('Open in Google Maps') ||
				html.includes('maps.google.com')
			) {
				throw new Error('Contact page missing Muhammad Omer / Contact visuals or contains unverified map directions link');
			}
		}

		const ldMatch = html.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/);
		if (!ldMatch) {
			throw new Error(`Missing JSON-LD script block on ${route}`);
		}
		const ldStr = JSON.stringify(JSON.parse(ldMatch[1]));
		if (ldStr.includes('AggregateRating') || ldStr.includes('"Offer"')) {
			throw new Error(`Unverified rating or offer schema found on ${route}`);
		}

		for (const m of html.matchAll(/href="(\/[^"#]*)"/g)) {
			const cleanPath = m[1].split('?')[0];
			if (cleanPath.startsWith('/medexos-surgical/') || cleanPath.startsWith('/mu-plugins/')) {
				await fs.access(path.join(rootDir, cleanPath.slice(1)));
				assetChecks += 1;
			} else {
				const normalized = cleanPath === '/' ? '/' : cleanPath.endsWith('/') ? cleanPath : `${cleanPath}/`;
				if (!ALL_PREVIEW_PAGES[normalized]) {
					throw new Error(`Broken internal link "${m[1]}" found on route ${route}`);
				}
				internalLinkChecks += 1;
			}
		}

		for (const m of html.matchAll(/src="(\/(?:medexos-surgical|mu-plugins|plugin|preview)\/[^"]+)"/g)) {
			const rel = m[1].slice(1);
			await fs.access(path.join(rootDir, rel));
			previewImagesSeen.add(path.basename(rel));
			assetChecks += 1;
		}
	}

	for (const file of APPROVED_WEBSITE_IMAGES) {
		if (!previewImagesSeen.has(file)) {
			throw new Error(`Multipage preview missing expected image "${file}"`);
		}
	}
	for (const cat of CATALOGUES) {
		if (!previewImagesSeen.has(cat.coverFile)) {
			throw new Error(`Multipage preview missing catalogue cover "${cat.coverFile}"`);
		}
	}

	// Verify installable ZIP packages cleanly exclude preview/ and node_modules/
	for (const zipRel of ['dist/medexos-surgical.zip', 'dist/medexos-core.zip', 'dist/medexos-reusable-blocks.zip']) {
		const listing = execFileSync('python3', ['-m', 'zipfile', '-l', path.join(rootDir, zipRel)], {
			encoding: 'utf-8',
		});
		if (listing.includes('preview/') || listing.includes('node_modules/')) {
			throw new Error(`${zipRel} must not contain preview/ or node_modules/ files`);
		}
	}

	// Check the archives against their respective source trees and against each other.
	execFileSync('python3', ['-c', `
from pathlib import Path
from zipfile import ZipFile

def files_at(root, excluded=()):
    root = Path(root)
    return {
        file.relative_to(root).as_posix(): file.read_bytes()
        for file in root.rglob('*') if file.is_file() and not any(part in excluded for part in file.relative_to(root).parts)
    }

def packaged(path, prefix=''):
    with ZipFile(path) as archive:
        return {
            entry.filename[len(prefix):]: archive.read(entry)
            for entry in archive.infolist()
            if not entry.is_dir() and entry.filename.startswith(prefix)
        }

core = {**files_at('plugin/medexos-core'), **{
    'medexos-core/' + path: contents for path, contents in files_at('mu-plugins/medexos-core').items()
}}
assert core == packaged('dist/medexos-core.zip', 'medexos-core/'), 'Regular Core ZIP differs from source'
assert files_at('medexos-surgical', ['medexos-homepage-hero.jpg', 'mu-bundle', 'mu-installer.php']) == packaged('dist/medexos-surgical.zip', 'medexos-surgical/'), 'Theme ZIP differs from source'
assert files_at('reusable-blocks') == packaged('dist/medexos-reusable-blocks.zip'), 'Reusable block ZIP differs from source'
`], { cwd: rootDir, stdio: 'inherit' });

	// Verify medexos-surgical/functions.php excludes buying guides from header/footer fallback menus
	const functionsPhp = await fs.readFile(path.join(rootDir, 'medexos-surgical', 'functions.php'), 'utf-8');
	for (const guideSlug of [
		'surgical-instrument-buying-guide',
		'orthopedic-spinal-and-retractor-buying-guide',
		'surgical-instrument-documentation-guide',
		'surgical-instrument-distributor-guide',
	]) {
		if (functionsPhp.includes(guideSlug)) {
			throw new Error(`medexos-surgical/functions.php must exclude buying guide "${guideSlug}" from header/footer menus`);
		}
	}

	// Verify dist/medexos-surgical.zip includes clean hero & Contact visuals and excludes legacy hero
	const themeZipList = execFileSync('python3', ['-m', 'zipfile', '-l', path.join(rootDir, 'dist', 'medexos-surgical.zip')], {
		encoding: 'utf-8',
	});
	if (
		!themeZipList.includes('medexos-homepage-hero-clean.png') ||
		!themeZipList.includes('medexos-factory-concept.png') ||
		!themeZipList.includes('muhammad-omer-portrait.png') ||
		!themeZipList.includes('medexos-map-placeholder.png') ||
		themeZipList.includes('contact-facility-concept.jpg') ||
		themeZipList.includes('contact-owner-portrait-placeholder.svg') ||
		themeZipList.includes('contact-map-placeholder.svg') ||
		themeZipList.includes('medexos-homepage-hero.jpg')
	) {
		throw new Error('dist/medexos-surgical.zip hero or Contact asset mismatch');
	}

	console.log(
		`Verified ${REQUIRED_FILES.length} release artifacts, WXR import (29 pages + 9 reusable blocks + 3 shared layouts), 12 custom Elementor widgets, ${allRoutes.length} preview routes (${Object.keys(PAGES).length} site + ${Object.keys(CATALOGUE_PAGES).length} commercial catalogues + ${Object.keys(GUIDE_PAGES).length} guides), ${internalLinkChecks} internal links, and ${assetChecks} assets.`
	);
}

verify().catch((err) => {
	console.error(err.message || err);
	process.exit(1);
});
