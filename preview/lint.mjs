import fs from 'node:fs/promises';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { PAGES, CATALOGUE_PAGES, ALL_PREVIEW_PAGES } from './pages.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');

const JS_FILES = [
	'medexos-surgical/assets/menu.js',
	'preview/catalogues-data.mjs',
	'preview/procurement-content.mjs',
	'preview/preview-catalogue.js',
	'preview/pages.mjs',
	'preview/server.mjs',
	'preview/verify.mjs',
	'preview/lint.mjs',
	'preview/build-release.mjs',
	'plugin/medexos-core/demo-import.js',
	'mu-plugins/medexos-core/assets/catalogue-viewer.js',
];

const ALLOWED_WIDGETS = new Set([
	// Custom Medexos Elementor Free widgets
	'medexos-hero',
	'medexos-header',
	'medexos-footer',
	'medexos-catalogue-grid',
	'medexos-catalogue-detail',
	'medexos-request-catalogue-form',
	'medexos-contact-details',
	'medexos-enquiry-form',
	'medexos-feature-cards',
	'medexos-image-content',
	'medexos-procurement-steps',
	// Native Elementor Free editorial primitives
	'heading',
	'text-editor',
	'image',
	'button',
	'icon',
	'shortcode',
]);

async function collectPhpFiles(dir, out = []) {
	const entries = await fs.readdir(dir, { withFileTypes: true });
	for (const entry of entries) {
		const full = path.join(dir, entry.name);
		if (entry.isDirectory()) {
			if (entry.name === 'mu-bundle') continue;
			await collectPhpFiles(full, out);
		} else if (entry.name.endsWith('.php')) {
			out.push(full);
		}
	}
	return out;
}

function checkPhpStaticSanity(relPath, content) {
	if (!content.trimStart().startsWith('<?php')) {
		throw new Error(`${relPath}: missing opening <?php tag`);
	}
	if (content.includes('PATH_FILENAME')) {
		throw new Error(`${relPath}: invalid constant PATH_FILENAME (use PATHINFO_FILENAME)`);
	}
	if (/\beval\s*\(/.test(content)) {
		throw new Error(`${relPath}: disallowed eval() call`);
	}
	// Stateful PHP-mode tokenizer (tracks <?php ... ?>, strings, comments, heredocs/nowdocs)
	let curly = 0;
	let paren = 0;
	let square = 0;
	let inPhp = false;
	const len = content.length;

	for (let i = 0; i < len; i++) {
		if (!inPhp) {
			if (content.startsWith('<?php', i)) {
				inPhp = true;
				i += 4;
			}
			continue;
		}

		// Closing PHP tag
		if (content[i] === '?' && content[i + 1] === '>') {
			inPhp = false;
			i += 1;
			continue;
		}

		// Block comment /* ... */
		if (content[i] === '/' && content[i + 1] === '*') {
			const end = content.indexOf('*/', i + 2);
			i = end === -1 ? len : end + 1;
			continue;
		}

		// Single-line comment // or # (ends at newline OR ?>)
		if ((content[i] === '/' && content[i + 1] === '/') || content[i] === '#') {
			i += content[i] === '#' ? 1 : 2;
			while (i < len && content[i] !== '\n') {
				if (content[i] === '?' && content[i + 1] === '>') {
					inPhp = false;
					i += 1;
					break;
				}
				i++;
			}
			continue;
		}

		// Nowdoc / Heredoc <<<'ID' or <<<ID
		if (content.startsWith('<<<', i)) {
			const match = content.slice(i).match(/^<<<['"]?([A-Za-z_][A-Za-z0-9_]*)['"]?\r?\n/);
			if (match) {
				const tag = match[1];
				i += match[0].length;
				const endRe = new RegExp(`^\\s*${tag};?\\b`, 'm');
				const rest = content.slice(i);
				const endMatch = endRe.exec(rest);
				if (endMatch) {
					i += endMatch.index + endMatch[0].length - 1;
				} else {
					throw new Error(`${relPath}: unterminated heredoc/nowdoc ${tag}`);
				}
				continue;
			}
		}

		// Single or double quoted string
		if (content[i] === "'" || content[i] === '"') {
			const quote = content[i];
			i++;
			while (i < len) {
				if (content[i] === '\\') {
					i += 2;
					continue;
				}
				if (content[i] === quote) {
					break;
				}
				i++;
			}
			if (i >= len) {
				throw new Error(`${relPath}: unterminated ${quote} string`);
			}
			continue;
		}

		const ch = content[i];
		if (ch === '{') curly++;
		else if (ch === '}') curly--;
		else if (ch === '(') paren++;
		else if (ch === ')') paren--;
		else if (ch === '[') square++;
		else if (ch === ']') square--;

		if (curly < 0 || paren < 0 || square < 0) {
			throw new Error(`${relPath}: unbalanced delimiter in PHP block near offset ${i}`);
		}
	}

	if (curly !== 0 || paren !== 0 || square !== 0) {
		throw new Error(`${relPath}: unclosed delimiter (curly=${curly}, paren=${paren}, square=${square})`);
	}
}

async function lintElementorTree(fileName, contentArray, isDraft = false) {
	const localIds = new Set();
	let widgetCount = 0;
	let customMedexosWidgets = 0;
	const imageTargets = [];

	function walk(elements) {
		for (const el of elements) {
			if (!el.id || typeof el.id !== 'string') {
				throw new Error(`${fileName}: element missing string id`);
			}
			if (localIds.has(el.id)) {
				throw new Error(`${fileName}: duplicate Elementor id "${el.id}"`);
			}
			localIds.add(el.id);

			if (el.elType === 'widget') {
				widgetCount += 1;
				if (!ALLOWED_WIDGETS.has(el.widgetType)) {
					throw new Error(`${fileName}: disallowed widgetType "${el.widgetType}"`);
				}
				if (el.widgetType.startsWith('medexos-')) {
					customMedexosWidgets += 1;
				}
				// Validate internal links on widget settings
				for (const linkKey of ['primary_btn_link', 'secondary_btn_link', 'link_url', 'link']) {
					const rawUrl = el.settings?.[linkKey]?.url;
					if (typeof rawUrl === 'string' && rawUrl.startsWith('/')) {
						const targetPath = rawUrl.split('?')[0].split('#')[0];
						if (!ALL_PREVIEW_PAGES[targetPath]) {
							throw new Error(`${fileName}: button link "${rawUrl}" does not match a mapped Medexos route`);
						}
					}
				}
				// Validate repeater card links
				if (Array.isArray(el.settings?.cards)) {
					for (const card of el.settings.cards) {
						const rawUrl = card?.link_url?.url;
						if (typeof rawUrl === 'string' && rawUrl.startsWith('/')) {
							const targetPath = rawUrl.split('?')[0].split('#')[0];
							if (!ALL_PREVIEW_PAGES[targetPath]) {
								throw new Error(`${fileName}: card link "${rawUrl}" does not match a mapped Medexos route`);
							}
						}
					}
				}
				// Validate theme/MU image URLs across standard and Contact widget media controls
				for (const imgKey of ['image', 'custom_image', 'facility_image', 'owner_portrait', 'brand_logo', 'map_image']) {
					const imgUrl = el.settings?.[imgKey]?.url || '';
					if (imgUrl) {
						const themePrefix = '/wp-content/themes/medexos-surgical/assets/';
						const muCoverPrefix = '/wp-content/mu-plugins/medexos-core/assets/covers/';
						if (imgUrl.startsWith(themePrefix)) {
							imageTargets.push(path.join(rootDir, 'medexos-surgical', 'assets', imgUrl.slice(themePrefix.length)));
						} else if (imgUrl.startsWith(muCoverPrefix)) {
							imageTargets.push(
								path.join(rootDir, 'mu-plugins', 'medexos-core', 'assets', 'covers', imgUrl.slice(muCoverPrefix.length))
							);
						} else {
							throw new Error(`${fileName}: unexpected widget image url "${imgUrl}"`);
						}
					}
				}
			} else if (el.elType !== 'container') {
				throw new Error(`${fileName}: unexpected elType "${el.elType}"`);
			}

			if (Array.isArray(el.elements)) {
				walk(el.elements);
			}
		}
	}

	walk(contentArray);

	for (const imgPath of imageTargets) {
		await fs.access(imgPath);
	}


	if (!isDraft && JSON.stringify(contentArray).includes('REVIEW REQUIRED')) {
		throw new Error(`${fileName}: public-facing template must not contain unresolved REVIEW REQUIRED markers`);
	}

	return { nodeCount: localIds.size, widgetCount, customMedexosWidgets };
}

async function lint() {
	for (const rel of JS_FILES) {
		execFileSync(process.execPath, ['--check', path.join(rootDir, rel)], { stdio: 'inherit' });
	}

	// Static PHP sanity checks across theme + MU-plugin
	const phpFiles = [
		...(await collectPhpFiles(path.join(rootDir, 'medexos-surgical'))),
		...(await collectPhpFiles(path.join(rootDir, 'mu-plugins'))),
	];
	for (const full of phpFiles) {
		const rel = path.relative(rootDir, full);
		const content = await fs.readFile(full, 'utf-8');
		checkPhpStaticSanity(rel, content);
	}

	// Lint all 18 Elementor page templates
	const templateRoutes = { ...PAGES, ...CATALOGUE_PAGES };
	let totalNodes = 0;
	let totalWidgets = 0;
	let totalCustom = 0;

	for (const [, page] of Object.entries(templateRoutes)) {
		const fullPath = path.join(rootDir, 'elementor-templates', page.templateFile);
		const tpl = JSON.parse(await fs.readFile(fullPath, 'utf-8'));
		const res = await lintElementorTree(page.templateFile, tpl.content, Boolean(page.isDraft || page.isLegal));
		totalNodes += res.nodeCount;
		totalWidgets += res.widgetCount;
		totalCustom += res.customMedexosWidgets;
	}

	// Lint all 9 reusable blocks
	const blockFiles = (await fs.readdir(path.join(rootDir, 'reusable-blocks'))).filter((f) => f.endsWith('.json'));
	if (blockFiles.length !== 9) {
		throw new Error(`Expected 9 reusable block JSON files, found ${blockFiles.length}`);
	}
	for (const bf of blockFiles) {
		const tpl = JSON.parse(await fs.readFile(path.join(rootDir, 'reusable-blocks', bf), 'utf-8'));
		const res = await lintElementorTree(`reusable-blocks/${bf}`, tpl.content, false);
		totalNodes += res.nodeCount;
		totalWidgets += res.widgetCount;
		totalCustom += res.customMedexosWidgets;
	}

	// Lint CSS files
	const cssFiles = [
		'medexos-surgical/style.css',
		'medexos-surgical/assets/reference-layout.css',
		'mu-plugins/medexos-core/assets/guides.css',
	];
	for (const rel of cssFiles) {
		const css = await fs.readFile(path.join(rootDir, rel), 'utf-8');
		if (css.includes('\uFFFD')) {
			throw new Error(`Corrupted Unicode replacement character found in ${rel}`);
		}
	}

	console.log(
		`Lint passed: ${JS_FILES.length} JS files valid, ${phpFiles.length} PHP files statically verified, ${Object.keys(templateRoutes).length} Elementor page templates + ${blockFiles.length} reusable blocks (${totalNodes} nodes, ${totalCustom}/${totalWidgets} custom Medexos widgets), all links & assets valid, CSS clean.`
	);
}

lint().catch((err) => {
	console.error(err.message || err);
	process.exit(1);
});
