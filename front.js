(() => {
	'use strict';
	const wired = new WeakSet();
	let active;
	function initialize(root) {
		if (wired.has(root)) return;
		wired.add(root);
		const trigger = root.querySelector('.hibe-fc-button');
		const menu = root.querySelector('.hibe-fc-menu');
		const result = root.querySelector('.hibe-fc-result');
		let closeTimer;
		function close(focus = false) {
			if (!menu || menu.hidden) return;
			active = null;
			trigger.setAttribute('aria-expanded', 'false');
			if (focus) trigger.focus({preventScroll: true});
			menu.setAttribute('inert', '');
			if (matchMedia('(prefers-reduced-motion: reduce)').matches) menu.hidden = true;
			else closeTimer = setTimeout(() => { menu.hidden = true; }, 180);
		}
		if (menu) {
			trigger.addEventListener('click', () => {
				if (trigger.getAttribute('aria-expanded') === 'true') {
					close(true);
					return;
				}
				active?.close();
				active = {root, close};
				clearTimeout(closeTimer);
				menu.hidden = false;
				menu.removeAttribute('inert');
				trigger.setAttribute('aria-expanded', 'true');
				menu.querySelector('button').focus({preventScroll: true});
			});
		}
		root.addEventListener('click', event => {
			const action = event.target.closest('button[data-contact-url]');
			if (!action || !root.contains(action)) return;
			const url = action.dataset.contactUrl;
			if (!/^(?:https:\/\/|mailto:|sms:|tel:)/i.test(url)) return;
			if (result) {
				result.textContent = url;
				return;
			}
			close(true);
			location.assign(url);
		});
		root.hidden = false;
	}
	function scan() {
		if (active && !active.root.isConnected) active = null;
		document.querySelectorAll('.hibe-fc').forEach(initialize);
	}
	for (const type of ['pointerdown', 'focusin']) {
		document.addEventListener(type, event => {
			if (active && !active.root.contains(event.target)) active.close();
		});
	}
	document.addEventListener('keydown', event => {
		if (event.key === 'Escape' && active) {
			event.preventDefault();
			active.close(true);
		}
	});
	document.addEventListener('hibe:preview', scan);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan);
	else scan();
})();
