import EmblaCarousel from 'embla-carousel';

const carousel = document.querySelector('[data-results-carousel]');

if (carousel) {
	const viewport = carousel.querySelector('[data-carousel-viewport]');
	const previous = carousel.querySelector('[data-carousel-prev]');
	const next = carousel.querySelector('[data-carousel-next]');
	const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
	const embla = EmblaCarousel(viewport, { loop: true, align: 'start' });

	const updateDots = () => {
		const selectedIndex = embla.selectedScrollSnap();

		dots.forEach((dot, index) => {
			dot.setAttribute('aria-current', String(index === selectedIndex));
		});
	};

	previous?.addEventListener('click', embla.scrollPrev);
	next?.addEventListener('click', embla.scrollNext);
	dots.forEach((dot) => {
		dot.addEventListener('click', () => embla.scrollTo(Number(dot.dataset.carouselDot)));
	});
	embla.on('select', updateDots);
	updateDots();
}

const header = document.querySelector('[data-site-header]');
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-mobile-menu]');

if (header && toggle && menu) {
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
}
