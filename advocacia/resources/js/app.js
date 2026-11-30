const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#main-nav');

if (menuButton && navigation) {
	menuButton.addEventListener('click', () => {
		const isOpen = menuButton.getAttribute('aria-expanded') === 'true';

		menuButton.setAttribute('aria-expanded', String(!isOpen));
		menuButton.setAttribute('aria-label', isOpen ? 'Abrir menu' : 'Fechar menu');
		navigation.classList.toggle('is-open', !isOpen);
	});

	navigation.querySelectorAll('a').forEach((link) => {
		link.addEventListener('click', () => {
			menuButton.setAttribute('aria-expanded', 'false');
			menuButton.setAttribute('aria-label', 'Abrir menu');
			navigation.classList.remove('is-open');
		});
	});
}

const heroShowcase = document.querySelector('[data-hero-showcase]');

if (heroShowcase) {
	const slides = Array.from(heroShowcase.querySelectorAll('[data-hero-slide]'));
	const triggers = Array.from(heroShowcase.querySelectorAll('[data-hero-trigger]'));
	const indexLabel = heroShowcase.querySelector('[data-hero-index]');
	const captionLabel = heroShowcase.querySelector('[data-hero-label]');
	const stage = heroShowcase.querySelector('.hero-stage');
	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	let currentIndex = 0;
	let timerId = null;
	let autoEnabled = !prefersReducedMotion;

	const renderSlide = (nextIndex) => {
		currentIndex = (nextIndex + slides.length) % slides.length;

		slides.forEach((slide, idx) => {
			const isActive = idx === currentIndex;
			slide.classList.toggle('is-active', isActive);
			slide.setAttribute('aria-hidden', String(!isActive));
		});

		triggers.forEach((trigger, idx) => {
			const isActive = idx === currentIndex;
			trigger.classList.toggle('is-active', isActive);
			trigger.setAttribute('aria-pressed', String(isActive));

			const bar = trigger.querySelector('.hero-thumb-bar');
			if (bar && isActive && autoEnabled) {
				bar.style.animation = 'none';
				void bar.offsetWidth;
				bar.style.animation = '';
			}
		});

		const activeSlide = slides[currentIndex];
		if (activeSlide && indexLabel && captionLabel) {
			indexLabel.textContent = activeSlide.dataset.index || '';
			captionLabel.textContent = activeSlide.dataset.label || '';
		}
	};

	const stopAuto = () => {
		if (timerId !== null) {
			window.clearInterval(timerId);
			timerId = null;
		}
		heroShowcase.classList.remove('is-autoplay');
	};

	const startAuto = () => {
		if (!autoEnabled || slides.length < 2) return;
		stopAuto();
		heroShowcase.classList.add('is-autoplay');
		timerId = window.setInterval(() => {
			renderSlide(currentIndex + 1);
		}, 6500);
	};

	triggers.forEach((trigger) => {
		trigger.addEventListener('click', () => {
			const targetIndex = Number(trigger.dataset.heroTrigger);
			autoEnabled = false;
			stopAuto();
			renderSlide(targetIndex);
		});
	});

	if (stage) {
		stage.addEventListener('mouseenter', stopAuto);
		stage.addEventListener('mouseleave', () => {
			if (autoEnabled) startAuto();
		});
		stage.addEventListener('focusin', stopAuto);
	}

	renderSlide(0);
	startAuto();
}

const bentoShowcase = document.querySelector('[data-bento-showcase]');

if (bentoShowcase) {
	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const hasFinePointer = window.matchMedia('(pointer: fine)').matches;
	const grid = bentoShowcase.querySelector('[data-bento-grid]');
	const cards = Array.from(bentoShowcase.querySelectorAll('[data-bento-card]'));
	const filterWrap = bentoShowcase.querySelector('.showcase-filters');
	const filterIndicator = bentoShowcase.querySelector('.filter-pill-indicator');
	const filterTabs = Array.from(bentoShowcase.querySelectorAll('[data-filter]'));
	const revealItems = Array.from(bentoShowcase.querySelectorAll('[data-reveal]'));

	// 1. Snappy progressive-enhancement scroll reveal (triggers ahead of viewport, zero lag)
	if (!prefersReducedMotion && 'IntersectionObserver' in window) {
		bentoShowcase.classList.add('has-reveal-js');

		revealItems.forEach((item, index) => {
			item.style.setProperty('--reveal-delay', `${(index % 3) * 45}ms`);
		});

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						const el = entry.target;
						el.classList.add('is-revealed');
						window.setTimeout(() => {
							el.style.removeProperty('--reveal-delay');
						}, 520);
						observer.unobserve(el);
					}
				});
			},
			{ threshold: 0, rootMargin: '180px 0px 180px 0px' }
		);

		revealItems.forEach((item) => observer.observe(item));
	}

	// 2. Zero-thrash cursor-tracking champagne spotlight & subtle 3D depth micro-tilt
	if (hasFinePointer) {
		cards.forEach((card) => {
			const allowTilt = !prefersReducedMotion && card.hasAttribute('data-tilt');
			let rafId = null;
			let rect = null;

			card.addEventListener('pointerenter', () => {
				rect = card.getBoundingClientRect();
			});

			card.addEventListener('pointermove', (event) => {
				if (!rect) rect = card.getBoundingClientRect();
				if (rafId) window.cancelAnimationFrame(rafId);

				const clientX = event.clientX;
				const clientY = event.clientY;

				rafId = window.requestAnimationFrame(() => {
					const x = clientX - rect.left;
					const y = clientY - rect.top;

					card.style.setProperty('--mx', `${x.toFixed(1)}px`);
					card.style.setProperty('--my', `${y.toFixed(1)}px`);

					if (allowTilt) {
						const px = x / rect.width - 0.5;
						const py = y / rect.height - 0.5;
						const rotateY = (px * 4.6).toFixed(2);
						const rotateX = (-py * 4.2).toFixed(2);
						card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px)`;
					}
				});
			});

			card.addEventListener('pointerleave', () => {
				if (rafId) window.cancelAnimationFrame(rafId);
				rect = null;
				if (allowTilt) {
					card.style.transform = '';
				}
			});
		});
	}

	// 3. Sliding gold pill filter tabs
	const positionIndicator = (activeTab) => {
		if (!filterIndicator || !activeTab) return;
		filterIndicator.style.width = `${activeTab.offsetWidth}px`;
		filterIndicator.style.transform = `translateX(${activeTab.offsetLeft - 5}px)`;
	};

	const applyFilter = (category) => {
		if (!grid) return;
		const isFiltered = category !== 'all';
		grid.classList.toggle('is-filtered', isFiltered);

		cards.forEach((card) => {
			const cardCat = card.dataset.category;
			const shouldShow =
				cardCat === 'always' ||
				(!isFiltered ? true : cardCat === category);

			card.classList.toggle('is-hidden', !shouldShow);
			if (shouldShow && bentoShowcase.classList.contains('has-reveal-js')) {
				card.classList.add('is-revealed');
			}
		});
	};

	filterTabs.forEach((tab) => {
		tab.addEventListener('click', () => {
			filterTabs.forEach((btn) => {
				const active = btn === tab;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', String(active));
			});
			positionIndicator(tab);
			applyFilter(tab.dataset.filter || 'all');
		});
	});

	if (filterWrap && filterTabs.length) {
		const syncIndicator = () => {
			const active = filterTabs.find((t) => t.classList.contains('is-active')) || filterTabs[0];
			positionIndicator(active);
		};
		window.requestAnimationFrame(syncIndicator);
		window.addEventListener('resize', syncIndicator);
	}

	// 4. Live office hours status indicator (Mon–Fri, 09:00–18:00)
	const statusText = bentoShowcase.querySelector('[data-office-status-text]');
	if (statusText) {
		const now = new Date();
		const day = now.getDay();
		const minutes = now.getHours() * 60 + now.getMinutes();
		const isOpen = day >= 1 && day <= 5 && minutes >= 540 && minutes < 1080;
		statusText.textContent = isOpen ? 'Atendimento em andamento' : 'Horário de atendimento';
	}
}
