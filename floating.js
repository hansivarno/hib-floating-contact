/* Shared by standalone HIB plugins. The same WordPress handle loads this once per page. */
(() => {
	'use strict';
	const gap = 12;
	const contact = '.hibe-fc:not(.hibe-fc-preview)';
	const back = 'button.hibbt:not(.hibbt-preview)';
	const bubble = '#hibww-floating-bubble';
	const lock = '#hib-lock-trigger';
	const order = [bubble, lock, '[data-hib-floating]', contact, back];
	const controls = order.join(',');
	const fixed = ['#wpadminbar', '.hibab-bar', '.hibrt-bar', '#fm-sticky-dock', '.hhs-jump',
		'.hib-nav-arrow', '[data-hib-floating="anchor"]'].join(',');
	const launcher = 'button,a,iframe,[role="button"]';
	const watch = '#hibww-floating-wrapper,.hib-frontlight-root,.hibab,.hibe-fc-menu';
	const selector = [controls, fixed, 'body > :is(div,aside,' + launcher + '):not(' + watch + ')'].join(',');
	const shift = '--hib-float-shift';
	const room = '--hib-menu-room';
	let pending = 0;
	let items = [];

	function queue() {
		if (!pending) pending = requestAnimationFrame(layout);
	}

	// Fit the original position first, then stack inward from the chosen edge.
	// If there is no vertical room, try a neighboring column on the same screen.
	function fit(box, obstacles, width, height) {
		const {left, top, w, h, down} = box;
		const columns = new Set([left]);
		for (const r of obstacles) {
			columns.add(r.right + gap);
			columns.add(r.left - gap - w);
		}
		const nearest = [...columns].sort((a, b) => Math.abs(a - left) - Math.abs(b - left));
		for (const x of nearest) {
			if (x < 0 || x + w > width) continue;
			let y = Math.max(0, Math.min(top, height - h));
			const inColumn = obstacles.filter(r => x < r.right + gap && x + w > r.left - gap);
			inColumn.sort((a, b) => down ? a.top - b.top : b.bottom - a.bottom);
			for (const r of inColumn) {
				if (y < r.bottom + gap && y + h > r.top - gap) {
					y = down ? r.bottom + gap : r.top - gap - h;
				}
			}
			if (y >= 0 && y + h <= height) return {x, y};
		}
		return {x: left, y: top};
	}

	function set(node, property, value) {
		if (node.style.getPropertyValue(property) !== value) node.style.setProperty(property, value);
	}

	function layout() {
		if (pending) cancelAnimationFrame(pending);
		pending = 0;
		const width = document.documentElement.clientWidth;
		const height = document.documentElement.clientHeight;
		const obstacles = [], movable = [], updates = [];
		// Read all boxes before changing any style. Undo our own translation in memory.
		for (const node of items) {
			const css = getComputedStyle(node);
			const r = node.getBoundingClientRect();
			const chat = node.matches(bubble);
			const up = node.matches(back);
			// The wrapper can intercept clicks even when its bubble has moved.
			const target = chat ? node.closest('#hibww-floating-wrapper') : node;
			if (!target) continue;
			const host = chat ? getComputedStyle(target) : css;
			if (!r.width || !r.height || host.position !== 'fixed' || node.matches('.hibww-hidden') ||
				(!up && (css.visibility !== 'visible' || css.opacity === '0'))) {
				if (target.style.getPropertyValue(shift)) updates.push([target, shift, '']);
				continue;
			}

			if (!node.matches(controls) || node.matches(fixed)) {
				// Other compact, fixed launchers can reserve space without being moved.
				if (!node.matches(fixed) && (r.width > 320 || r.height > 120 || css.pointerEvents === 'none' ||
					(!node.matches(launcher) && !node.querySelector(launcher)))) continue;
				// Footer Manager slides its dock up from below the viewport. Reserve
				// the final height immediately and release it after the exit transition.
				if (node.id === 'fm-sticky-dock' && !node.classList.contains('fm-dock-hidden')) {
					obstacles.push({left: r.left, right: r.right, top: height - r.height, bottom: height});
				} else if (r.right > 0 && r.left < width && r.bottom > 0 && r.top < height) {
					obstacles.push(r);
				}
				continue;
			}
			const [dx, dy] = (target.style.getPropertyValue(shift) ? host.translate || '' : '').split(' ').map(parseFloat);
			const left = r.left - (dx || 0), top = r.top - (dy || 0);
			const priority = order.findIndex(type => node.matches(type));
			const down = chat ? top < height / 2 :
				node.dataset.hibFloating === 'top' || !!node.closest('.hib-pos-top-right,.hib-pos-top-left');
			const menu = node.matches(contact) && node.querySelector('.hibe-fc-menu:not([hidden])');
			movable.push({node, target, priority, down, left, top, w: r.width, h: r.height, menu});
		}
		// Stable order keeps persistent controls still when the scroll button appears.
		for (const box of movable.sort((a, b) => a.priority - b.priority)) {
			const {node, left, top, w, h, menu} = box;
			let {x, y} = fit(box, obstacles, width, height);
			if (node.matches(contact)) {
				// Keep the trigger still if a scrollable menu already fits above it.
				const offset = menu ? menu.offsetLeft : 0;
				const span = menu ? menu.offsetWidth : w;
				const available = () => {
					let limit = 0;
					for (const r of obstacles) {
						if (r.top < y && x + offset < r.right && x + offset + span > r.left) {
							limit = Math.max(limit, r.bottom);
						}
					}
					return Math.floor(y - limit - 2 * gap);
				};
				if (menu && available() < 60) {
					const extra = 60 + gap;
					const edge = Math.min(0, offset);
					const placed = fit({...box, left: left + edge, top: top - extra,
						w: Math.max(w, offset + span) - edge, h: h + extra}, obstacles, width, height);
					x = placed.x - edge;
					y = placed.y + extra;
				}
				updates.push([node, room, available() + 'px']);
			}
			const dx = Math.round(x - left), dy = Math.round(y - top);
			updates.push([box.target, shift, dx || dy ? dx + 'px ' + dy + 'px' : '']);
			obstacles.push({left: x, right: x + w, top: y, bottom: y + h});
		}
		for (const update of updates) set(...update);
		// Our own style writes are already accounted for in the boxes above.
		changes.takeRecords();
	}

	const sizes = 'ResizeObserver' in window ? new ResizeObserver(queue) : null;
	const changes = new MutationObserver(records => {
		// The contact button starts hidden. Position it on reveal, even if the
		// browser delays the first animation frame while loading other assets.
		if (records.some(r => r.attributeName === 'hidden' && !r.target.hidden && r.target.matches(contact))) layout();
		else queue();
	});
	function scan(initial = false) {
		sizes?.disconnect();
		changes.disconnect();
		items = [...document.querySelectorAll(selector)];
		for (const node of new Set([...items, ...document.querySelectorAll(watch)])) {
			sizes?.observe(node);
			const attributes = ['class', 'hidden', 'data-docked', 'data-side', 'data-mobile', 'data-edge'];
			// Reading Time writes its progress to an inline style on every scroll.
			if (!node.matches('.hibrt-bar')) attributes.push('style');
			changes.observe(node, {attributes: true, attributeFilter: attributes});
		}
		if (initial) layout();
		else queue();
	}

	function start() {
		scan(true);
		const relevant = [selector, watch].join(',');
		new MutationObserver(records => {
			for (const record of records) {
				if (record.type === 'attributes' || [...record.addedNodes, ...record.removedNodes].some(node =>
					node.nodeType === 1 && (items.includes(node) || node.matches(relevant) || node.querySelector(relevant)))) {
					scan();
					break;
				}
			}
		}).observe(document.body, {childList: true, subtree: true, attributes: true, attributeFilter: ['data-hib-floating']});
		for (const type of ['resize', 'pageshow', 'load']) window.addEventListener(type, queue);
		window.visualViewport?.addEventListener('resize', queue);
		document.addEventListener('hibe:bar', queue);
		document.addEventListener('transitionend', event => {
			if (event.target.matches(relevant)) queue();
		});
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
	else start();
})();
