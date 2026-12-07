(() => {
	const screen = document.querySelector('#medexos-demo');
	if (!screen) return;
	const status = screen.querySelector('#medexos-demo-status');
	const progress = screen.querySelector('progress');
	const list = screen.querySelector('#medexos-demo-plan');
	const replace = screen.querySelector('#medexos-demo-replace');
	const buttons = [...screen.querySelectorAll('[data-medexos]')];

	async function request(command) {
		const response = await fetch(medexosDemo.url, {
			method: 'POST',
			credentials: 'same-origin',
			body: new URLSearchParams({
				action: 'medexos_demo',
				_ajax_nonce: medexosDemo.nonce,
				command,
				replace: replace.checked ? '1' : '',
			}),
		});
		const result = await response.json();
		if (!result.success) throw new Error(result.data?.message || 'The setup request failed.');
		return result.data;
	}

	for (const button of buttons) {
		button.addEventListener('click', async () => {
			const command = button.dataset.medexos;
			if (command === 'rollback' && !window.confirm('Roll back the last demo run? This restores its backup and moves newly created pages to Trash.')) return;
			if (command === 'step' && replace.checked && !medexosDemo.paused &&
				!window.confirm('Replace the content and Elementor layouts of matching records? Back up your site before continuing.')) return;
			const disabled = buttons.map((item) => item.disabled);
			buttons.forEach((item) => { item.disabled = true; });
			replace.disabled = true;
			status.textContent = 'Working…';
			try {
				if (command === 'preview') {
					const plan = await request(command);
					status.textContent = `Dry run: ${plan.counts.created} to create, ${plan.counts.updated} to update, ${plan.counts.skipped} to preserve. ${plan.fresh ? 'Fresh-site menu and layout setup will run.' : 'Existing site settings will be preserved.'}`;
					list.replaceChildren(...[...plan.pages, ...plan.blocks, ...plan.layouts].map((row) => {
						const item = document.createElement('li');
						item.textContent = `${row.slug} — ${row.action.replaceAll('_', ' ')}`;
						return item;
					}));
				} else if (command === 'step') {
					medexosDemo.paused = true;
					let result;
					do {
						result = await request('step');
						if (!result.complete) {
							progress.max = result.total;
							progress.value = result.done;
							status.textContent = `${result.done} of ${result.total} · ${result.message}`;
						}
					} while (!result.complete);
					progress.value = progress.max;
					window.location.reload();
				} else {
					await request(command);
					window.location.reload();
				}
			} catch (error) {
				status.textContent = `${error.message} ${command === 'step' ? 'Reload this screen to resume from the last saved step.' : ''}`;
				if (command === 'step') {
					button.textContent = 'Resume import';
					disabled[buttons.indexOf(button)] = false;
				}
			} finally {
				buttons.forEach((item, index) => { item.disabled = disabled[index]; });
				replace.disabled = medexosDemo.paused;
			}
		});
	}
})();
