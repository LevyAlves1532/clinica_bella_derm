(function() {
	const header = document.querySelector('[data-site-header]');
	const toggle = document.querySelector('[data-menu-toggle]');
	const menu = document.querySelector('[data-mobile-menu]');

	if (!header || !toggle || !menu) {
		return;
	}

	const setMenuState = (isOpen) => {
		menu.classList.toggle('hidden', !isOpen);
		toggle.setAttribute('aria-expanded', String(isOpen));
		toggle.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');

		const icon = toggle.querySelector('.material-symbols-outlined');
		if (icon) {
			icon.textContent = isOpen ? 'close' : 'menu';
		}
	};

	toggle.addEventListener('click', () => {
		setMenuState(toggle.getAttribute('aria-expanded') !== 'true');
	});

	menu.querySelectorAll('a').forEach((link) => {
		link.addEventListener('click', () => setMenuState(false));
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			setMenuState(false);
		}
	});

	window.addEventListener('resize', () => {
		if (window.innerWidth >= 1024) {
			setMenuState(false);
		}
	});
})();
