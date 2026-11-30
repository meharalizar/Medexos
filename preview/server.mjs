import http from 'node:http';
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { PAGES, CATALOGUE_PAGES, GUIDE_PAGES, ALL_PREVIEW_PAGES, renderPageHtml } from './pages.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');
const themeDir = path.join(rootDir, 'medexos-surgical');
const themeAssetsDir = path.join(themeDir, 'assets');
const muAssetsDir = path.join(rootDir, 'mu-plugins', 'medexos-core', 'assets');
const pluginCoversDir = path.join(rootDir, 'plugin', 'medexos-catalogue-requests', 'assets', 'covers');
const previewCatalogueScript = path.join(__dirname, 'preview-catalogue.js');
const elementorDir = path.join(rootDir, 'elementor-templates');

const MIME_TYPES = {
	'.html': 'text/html; charset=utf-8',
	'.css': 'text/css; charset=utf-8',
	'.js': 'application/javascript; charset=utf-8',
	'.json': 'application/json; charset=utf-8',
	'.svg': 'image/svg+xml',
	'.png': 'image/png',
	'.jpg': 'image/jpeg',
	'.jpeg': 'image/jpeg',
	'.webp': 'image/webp',
	'.ico': 'image/x-icon',
};

function isInside(parentDir, targetPath) {
	const rel = path.relative(parentDir, targetPath);
	return rel !== '' && !rel.startsWith('..') && !path.isAbsolute(rel);
}

function resolveAllowedAsset(urlPathname) {
	// Never serve PHP source files via the static preview server.
	if (urlPathname.toLowerCase().endsWith('.php')) {
		return null;
	}

	if (urlPathname === '/medexos-surgical/style.css') {
		return path.join(themeDir, 'style.css');
	}

	if (urlPathname.startsWith('/medexos-surgical/assets/')) {
		const candidate = path.resolve(rootDir, `.${urlPathname}`);
		if (isInside(themeAssetsDir, candidate)) {
			return candidate;
		}
	}

	if (urlPathname === '/preview/preview-catalogue.js') {
		return previewCatalogueScript;
	}

	if (
		urlPathname.startsWith('/mu-plugins/medexos-core/assets/') &&
		(urlPathname.endsWith('.jpg') || urlPathname.endsWith('.css'))
	) {
		const candidate = path.resolve(rootDir, `.${urlPathname}`);
		if (isInside(muAssetsDir, candidate)) {
			return candidate;
		}
	}

	if (urlPathname.startsWith('/plugin/medexos-catalogue-requests/assets/covers/') && urlPathname.endsWith('.jpg')) {
		const candidate = path.resolve(rootDir, `.${urlPathname}`);
		if (isInside(pluginCoversDir, candidate)) {
			return candidate;
		}
	}

	if (urlPathname.startsWith('/elementor-templates/') && urlPathname.endsWith('.json')) {
		const candidate = path.resolve(rootDir, `.${urlPathname}`);
		if (isInside(elementorDir, candidate)) {
			return candidate;
		}
	}

	return null;
}

const server = http.createServer(async (req, res) => {
	try {
		const requestUrl = new URL(req.url || '/', `http://${req.headers.host || 'localhost'}`);
		const pathname = decodeURIComponent(requestUrl.pathname);

		// Redirect /index.html to /
		if (pathname === '/index.html') {
			res.writeHead(301, { Location: '/' });
			res.end();
			return;
		}

		// Trailing-slash normalization for multipage routes (preserving query string)
		if (pathname !== '/' && !pathname.endsWith('/') && ALL_PREVIEW_PAGES[`${pathname}/`]) {
			res.writeHead(301, { Location: `${pathname}/${requestUrl.search}` });
			res.end();
			return;
		}

		// Render matching multipage HTML route
		const pageHtml = renderPageHtml(pathname);
		if (pageHtml) {
			res.writeHead(200, {
				'Content-Type': 'text/html; charset=utf-8',
				'Cache-Control': 'no-cache',
			});
			res.end(pageHtml);
			return;
		}

		// Serve allowlisted static theme CSS/JS/assets & Elementor JSON templates
		const assetPath = resolveAllowedAsset(pathname);
		if (!assetPath) {
			res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
			res.end('Not found');
			return;
		}

		const data = await fs.readFile(assetPath);
		const ext = path.extname(assetPath).toLowerCase();
		res.writeHead(200, {
			'Content-Type': MIME_TYPES[ext] || 'application/octet-stream',
			'Cache-Control': 'no-cache',
		});
		res.end(data);
	} catch (error) {
		if (error && error.code === 'ENOENT') {
			res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
			res.end('Not found');
			return;
		}
		res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
		res.end('Internal server error');
	}
});

const port = Number(process.env.PORT) || 3000;
const host = '0.0.0.0';

server.listen(port, host, () => {
	console.log(
		`Medexos Surgical multipage preview running at http://${host}:${port} (${Object.keys(PAGES).length} site routes + ${Object.keys(CATALOGUE_PAGES).length} commercial catalogue routes + ${Object.keys(GUIDE_PAGES).length} buying guides)`
	);
});
