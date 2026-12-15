document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initHeroParallax();
    initReveal();
    initServiceFilters();
    initServiceQuickSelect();
    initGallery();
    initSmoothScroll();
    initForm();
    initMobileMenu();
});

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ── NAVBAR ─────────────────────────────────────────────────────────── */
function initNavbar() {
    const navbar = document.getElementById('navbar');
    const hero   = document.getElementById('hero');
    if (!navbar || !hero) return;

    const obs = new IntersectionObserver(
        ([entry]) => navbar.classList.toggle('scrolled', !entry.isIntersecting),
        { threshold: 0.08 }
    );
    obs.observe(hero);
}

/* ── HERO PARALLAX (desktop only, respectful of reduced motion) ─────── */
function initHeroParallax() {
    if (prefersReducedMotion || window.innerWidth < 768) return;
    const content = document.getElementById('hero-content');
    if (!content) return;

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) return;
        requestAnimationFrame(() => {
            const y = window.scrollY;
            const vh = window.innerHeight || 1;
            if (y <= vh) {
                const progress = Math.min(y / vh, 1);
                content.style.transform = `translate3d(0, ${-progress * 48}px, 0)`;
                content.style.opacity   = String(Math.max(0, 1 - progress * 1.6));
            }
            ticking = false;
        });
        ticking = true;
    }, { passive: true });
}

/* ── SCROLL REVEAL ──────────────────────────────────────────────────── */
function initReveal() {
    const targets = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .gold-line');
    if (!targets.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        targets.forEach(el => el.classList.add('visible'));
        return;
    }

    const obs = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                obs.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );
    targets.forEach(el => obs.observe(el));
}

/* ── SERVICE CATEGORY FILTER TABS ───────────────────────────────────── */
function initServiceFilters() {
    const tabs  = document.querySelectorAll('.filter-tab[data-filter]');
    const cards = document.querySelectorAll('#services-grid [data-category]');
    if (!tabs.length || !cards.length) return;

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const filter = tab.dataset.filter;

            tabs.forEach(t => {
                const isActive = t === tab;
                t.classList.toggle('active', isActive);
                t.setAttribute('aria-selected', String(isActive));
            });

            cards.forEach(card => {
                const match = filter === 'todos' || card.dataset.category === filter;
                card.classList.toggle('is-hidden', !match);
            });
        });
    });
}

/* ── QUICK-RESERVE BUTTONS (PRE-SELECT SERVICE & SCROLL TO FORM) ────── */
function initServiceQuickSelect() {
    const buttons = document.querySelectorAll('[data-select-service]');
    const select  = document.getElementById('f-service');
    const nameEl  = document.getElementById('f-name');
    const target  = document.getElementById('agendamento');
    if (!buttons.length || !select || !target) return;

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = btn.dataset.selectService;
            if (val) {
                const matchingOption = Array.from(select.options).find(opt => opt.text.trim() === val.trim());
                if (matchingOption) {
                    select.value = matchingOption.value;
                }
            }
            target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            setTimeout(() => nameEl && nameEl.focus({ preventScroll: true }), 550);
        });
    });
}

/* ── GALLERY SLIDER ─────────────────────────────────────────────────── */
function initGallery() {
    const track = document.getElementById('gallery-track');
    const prev  = document.getElementById('gallery-prev');
    const next  = document.getElementById('gallery-next');
    const dots  = document.querySelectorAll('.gallery-dot');
    if (!track) return;

    const slides = track.querySelectorAll('.gallery-slide');
    const total  = slides.length;
    if (!total) return;

    let current = 0;
    let timer;

    function goTo(idx) {
        current = ((idx % total) + total) % total;
        track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    function startAuto() {
        clearInterval(timer);
        if (!prefersReducedMotion) {
            timer = setInterval(() => {
                if (!document.hidden) goTo(current + 1);
            }, 6000);
        }
    }

    prev && prev.addEventListener('click', () => { goTo(current - 1); startAuto(); });
    next && next.addEventListener('click', () => { goTo(current + 1); startAuto(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); startAuto(); }));

    let touchX = 0;
    track.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) {
            goTo(diff > 0 ? current + 1 : current - 1);
            startAuto();
        }
    }, { passive: true });

    goTo(0);
    startAuto();
}

/* ── SMOOTH SCROLL ──────────────────────────────────────────────────── */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const href = a.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            const navH = document.getElementById('navbar')?.offsetHeight ?? 72;
            const top  = target.getBoundingClientRect().top + window.scrollY - (href === '#hero' ? 0 : navH);
            window.scrollTo({ top, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
    });
}

/* ── WHATSAPP APPOINTMENT FORM ──────────────────────────────────────── */
function initForm() {
    const form     = document.getElementById('appointment-form');
    const feedback = document.getElementById('form-feedback');
    const dateEl   = document.getElementById('f-date');
    if (!form) return;

    // Prevent picking past dates
    if (dateEl) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        dateEl.min = `${yyyy}-${mm}-${dd}`;
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        const data = new FormData(form);
        const name    = String(data.get('name') || '').trim();
        const phone   = String(data.get('phone') || '').trim();
        const service = String(data.get('service') || '').trim();
        const rawDate = String(data.get('date') || '').trim();
        const period  = String(data.get('period') || '').trim();
        const notes   = String(data.get('notes') || '').trim();

        if (!name || !service) {
            if (feedback) {
                feedback.textContent = 'Por favor, informe seu nome e selecione o serviço desejado.';
                feedback.classList.remove('hidden');
            }
            (!name ? document.getElementById('f-name') : document.getElementById('f-service'))?.focus();
            return;
        }

        let formattedDate = '';
        if (rawDate) {
            const parts = rawDate.split('-');
            if (parts.length === 3) formattedDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
        }

        const lines = [
            'Olá! Gostaria de agendar um horário no *Espaço Mariana Ribas*.',
            '',
            `*Nome:* ${name}`,
            phone ? `*Telefone:* ${phone}` : null,
            `*Serviço escolhido:* ${service}`,
            formattedDate ? `*Data preferida:* ${formattedDate}` : null,
            period ? `*Período:* ${period}` : null,
            notes ? `*Observações:* ${notes}` : null,
        ].filter(Boolean);

        const waNumber = form.dataset.whatsapp || '5534991030026';
        const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;

        if (feedback) {
            feedback.textContent = 'Abrindo o WhatsApp com os detalhes do seu agendamento…';
            feedback.classList.remove('hidden');
        }

        window.open(url, '_blank', 'noopener,noreferrer');
    });
}

/* ── MOBILE MENU ────────────────────────────────────────────────────── */
function initMobileMenu() {
    const btn  = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    function closeMenu() {
        menu.classList.remove('open');
        menu.style.maxHeight = '0';
        btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', () => {
        const open = menu.classList.toggle('open');
        menu.style.maxHeight = open ? menu.scrollHeight + 'px' : '0';
        btn.setAttribute('aria-expanded', String(open));
    });

    menu.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
}
