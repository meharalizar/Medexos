(() => {
	const directory = new URL('pdfjs/', document.currentScript.src);
	let library;

	async function initialize(viewer) {
		if (viewer.dataset.initialized) return;
		viewer.dataset.initialized = 'true';

		const canvas = viewer.querySelector('canvas');
		const previous = viewer.querySelector('[data-previous]');
		const next = viewer.querySelector('[data-next]');
		const status = viewer.querySelector('[role="status"]');
		let pageNumber = 1;
		let pdf;
		let drawing = false;
		let lastWidth = 0;

		async function draw() {
			if (drawing) return;
			drawing = true;
			previous.disabled = true;
			next.disabled = true;
			try {
				const page = await pdf.getPage(pageNumber);
				const original = page.getViewport({ scale: 1 });
				const width = Math.max(1, Math.min(canvas.parentElement.clientWidth, original.width * 1.6));
				const density = Math.min(window.devicePixelRatio || 1, 2);
				const viewport = page.getViewport({ scale: width * density / original.width });
				canvas.width = Math.ceil(viewport.width);
				canvas.height = Math.ceil(viewport.height);
				canvas.style.width = `${width}px`;
				await page.render({ canvas, viewport, background: '#fff' }).promise;
				lastWidth = canvas.parentElement.clientWidth;
				canvas.hidden = false;
				viewer.dataset.page = String(pageNumber);
				status.textContent = `${viewer.dataset.pageLabel} ${pageNumber} / ${pdf.numPages}`;
				previous.disabled = pageNumber === 1;
				next.disabled = pageNumber === pdf.numPages;
			} catch {
				canvas.hidden = true;
				status.textContent = viewer.dataset.error;
			} finally {
				drawing = false;
			}
		}

		try {
			library ||= import(new URL('pdf.min.mjs', directory)).then((module) => {
				module.GlobalWorkerOptions.workerSrc = new URL('pdf.worker.min.mjs', directory).href;
				return module;
			});
			const renderer = await library;
			pdf = await renderer.getDocument({
				url: viewer.dataset.pdf,
				cMapUrl: new URL('cmaps/', directory).href,
				standardFontDataUrl: new URL('standard_fonts/', directory).href,
				wasmUrl: new URL('wasm/', directory).href,
				iccUrl: new URL('iccs/', directory).href,
			}).promise;
			previous.addEventListener('click', () => {
				if (!drawing && pageNumber > 1) {
					pageNumber--;
					draw();
				}
			});
			next.addEventListener('click', () => {
				if (!drawing && pageNumber < pdf.numPages) {
					pageNumber++;
					draw();
				}
			});
			await draw();
			if ('ResizeObserver' in window) {
				const observer = new ResizeObserver(() => {
					if (!drawing && canvas.parentElement.clientWidth !== lastWidth) draw();
				});
				observer.observe(canvas.parentElement);
			}
		} catch {
			status.textContent = viewer.dataset.error;
		}
	}

	function start(scope) {
		scope.querySelectorAll('.mx-catalogue-pdf[data-pdf]').forEach(initialize);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => start(document));
	} else {
		start(document);
	}
})();
