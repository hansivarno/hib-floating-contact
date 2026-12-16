(() => {
	'use strict';
	const field = document.getElementById('hib-floating-contact-order');
	const output = document.querySelector('.hibe-fc-feedback');
	if (!field || !output) return;
	const labels = JSON.parse(output.dataset.sort);
	const parent = field.closest('.hibe-card');
	const list = document.createElement('ol');
	list.className = 'hibe-fc-sort';
	field.type = 'hidden';
	parent.append(list);
	parent.append(output);

	let updateTimer;
	function announce(message) {
		clearTimeout(updateTimer);
		output.textContent = '';
		updateTimer = setTimeout(() => { output.textContent = message; }, 500);
	}

	function updateBoundaries() {
		for (const item of list.children) {
			item.querySelector('.hibe-fc-up').disabled = !item.previousElementSibling;
			item.querySelector('.hibe-fc-down').disabled = !item.nextElementSibling;
		}
	}

	function move(item, before, button, oldRects) {
		if (item === before || item.nextElementSibling === before) return;
		const rects = oldRects || new Map([...list.children].map(node => [node, node.getBoundingClientRect()]));
		if ('moveBefore' in list) list.moveBefore(item, before);
		else list.insertBefore(item, before);
		updateBoundaries();
		item.scrollIntoView({block: 'nearest', inline: 'nearest'});
		if (button) {
			const focus = button.disabled ? item.querySelector('button:not(:disabled)') : button;
			focus.focus({preventScroll: true});
		}
		if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
			for (const [node, old] of rects) {
				const dy = old.top - node.getBoundingClientRect().top;
				if (dy) node.animate([{transform:'translateY(' + dy + 'px)'}, {transform:'none'}], {duration:185, easing:'ease-out'});
			}
		}
		const keys = [...list.children].map(node => node.dataset.method);
		field.value = keys.join(',');
		field.dispatchEvent(new Event('input', {bubbles:true}));
		announce(item.querySelector('summary').textContent + ' · ' + labels.moved + ' ' + (keys.indexOf(item.dataset.method) + 1));
	}
	let drag;
	function track(now) {
		if (!drag) return;
		const {item, y} = drag;
		const edge = Math.min(64, innerHeight / 4);
		const speed = y < edge ? y - edge : Math.max(0, y - innerHeight + edge + 65);
		if (speed) window.scrollBy(0, Math.max(-18, Math.min(18, speed * (now - drag.last) * .013)));
		drag.last = now;
		const box = list.getBoundingClientRect();
		const localY = y - box.top;
		const position = Math.max(0, Math.min(box.height - item.offsetHeight, localY - drag.grab));
		item.style.transform = 'translateY(' + (position - item.offsetTop) + 'px)';
		const target = [...list.children].find(node => node !== item && localY < node.offsetTop + node.offsetHeight / 2) || null;
		drag.before = target;
		list.toggleAttribute('data-drop', target !== item.nextElementSibling);
		list.style.setProperty('--drop-y', (target ? target.offsetTop - 4 : box.height) + 'px');
		drag.frame = requestAnimationFrame(track);
	}
	function end(commit) {
		if (!drag) return;
		const {item, handle, id, frame, before} = drag;
		cancelAnimationFrame(frame);
		drag = null;
		if (handle.hasPointerCapture(id)) handle.releasePointerCapture(id);
		const rects = new Map([...list.children].map(node => [node, node.getBoundingClientRect()]));
		list.removeAttribute('data-drop');
		list.style.removeProperty('--drop-y');
		item.classList.remove('hibe-fc-grabbed');
		item.style.removeProperty('transform');
		if (commit) move(item, before, null, rects);
		else {
			item.scrollIntoView({block:'nearest'});
			announce(labels.cancel);
		}
	}
	document.addEventListener('keydown', event => {
		if (drag && event.key === 'Escape') end(false);
	});
	document.addEventListener('pointermove', event => { if (drag?.id === event.pointerId) drag.y = event.clientY; });
	document.addEventListener('pointerup', event => { if (drag?.id === event.pointerId) end(true); });
	document.addEventListener('pointercancel', event => { if (drag?.id === event.pointerId) end(false); });

	for (const method of field.value.split(',')) {
		const enabled = document.getElementById('hib-floating-contact-' + method + '_enabled');
		const section = enabled.closest('.hibe-card');
		const title = section.querySelector('h2').textContent;
		const item = document.createElement('li');
		item.dataset.method = method;
		const handle = document.createElement('span');
		handle.className = 'hibe-fc-drag';
		handle.setAttribute('aria-hidden', 'true');
		handle.title = labels.drag;
		handle.textContent = '⠿';
		item.append(handle);
		const details = document.createElement('details');
		const summary = document.createElement('summary');
		summary.textContent = title;
		details.append(summary, section.querySelector('.hibe-grid'));
		item.append(details);
		section.remove();
		for (const direction of ['up', 'down']) {
			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'hibe-fc-' + direction;
			button.setAttribute('aria-label', labels[direction] + ' · ' + title);
			button.textContent = direction === 'up' ? '↑' : '↓';
			button.addEventListener('click', () => move(item, direction === 'up' ? item.previousElementSibling : item.nextElementSibling?.nextElementSibling || null, button));
			item.append(button);
		}
		const destination = details.querySelector('[data-field="' + method + '_value"] input');
		const mark = () => item.classList.toggle('hibe-fc-ready', enabled.checked && Boolean(destination.value.trim()));
		details.addEventListener('input', mark);
		mark();
		handle.addEventListener('pointerdown', event => {
			if (drag || !event.isPrimary || event.button !== 0) return;
			event.preventDefault();
			handle.setPointerCapture(event.pointerId);
			const y = event.clientY;
			drag = {id:event.pointerId, item, handle, y, grab:y - item.getBoundingClientRect().top, last:performance.now(), before:item.nextElementSibling};
			item.classList.add('hibe-fc-grabbed');
			drag.frame = requestAnimationFrame(track);
		});
		handle.addEventListener('lostpointercapture', event => { if (drag?.id === event.pointerId) end(false); });
		list.append(item);
	}
	updateBoundaries();
})();
