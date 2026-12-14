// Instituto Giovanna Ari — Lightweight Interactive Module (Zero Framework Overhead)

const WHATSAPP_NUMBER = '5534988936676';

// 1. Sticky Header Scroll Elevation
const siteHeader = document.getElementById('siteHeader');
if (siteHeader) {
  const onScroll = () => {
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 18);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// 2. Mobile Navigation Drawer
const navToggle = document.getElementById('navToggle');
const mobileDrawer = document.getElementById('mobileDrawer');

if (navToggle && mobileDrawer) {
  const closeDrawer = () => {
    mobileDrawer.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
  };

  navToggle.addEventListener('click', () => {
    const isOpen = mobileDrawer.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
  });

  mobileDrawer.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeDrawer);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDrawer();
  });
}

// 3. Category Filter Helper (Services & Portfolio)
function setupFilter(tabsContainerId, itemsContainerId) {
  const tabsWrap = document.getElementById(tabsContainerId);
  const itemsWrap = document.getElementById(itemsContainerId);
  if (!tabsWrap || !itemsWrap) return;

  const tabs = Array.from(tabsWrap.querySelectorAll('.filter-tab'));
  const items = Array.from(itemsWrap.children);

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.filter || 'todos';
      tabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', String(active));
      });

      items.forEach((item) => {
        const match = target === 'todos' || item.dataset.category === target;
        item.classList.toggle('is-hidden', !match);
        if (match) {
          item.classList.add('is-visible');
        }
      });
    });
  });
}

setupFilter('serviceFilters', 'servicesGrid');
setupFilter('portfolioFilters', 'portfolioGrid');

// 4. Custom Salon Reel Video Controls
const reelVideo = document.getElementById('salonReelVideo');
const reelPlayOverlay = document.getElementById('reelPlayOverlay');
const reelTogglePlay = document.getElementById('reelTogglePlay');
const reelToggleMute = document.getElementById('reelToggleMute');
const jumpToReelBtn = document.getElementById('jumpToReelBtn');

if (reelVideo && reelPlayOverlay && reelTogglePlay && reelToggleMute) {
  const ICON_PLAY =
    '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>';
  const ICON_PAUSE =
    '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>';
  const ICON_MUTED =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" /><line x1="23" y1="9" x2="17" y2="15" /><line x1="17" y1="9" x2="23" y2="15" /></svg>';
  const ICON_UNMUTED =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" /><path d="M15.54 8.46a5 5 0 0 1 0 7.07" /><path d="M19.07 4.93a10 10 0 0 1 0 14.14" /></svg>';

  const syncPlayUI = () => {
    const playing = !reelVideo.paused && !reelVideo.ended;
    reelPlayOverlay.classList.toggle('is-playing', playing);
    reelTogglePlay.innerHTML = playing ? ICON_PAUSE : ICON_PLAY;
    reelTogglePlay.setAttribute('aria-label', playing ? 'Pausar vídeo' : 'Reproduzir vídeo');
  };

  const syncMuteUI = () => {
    reelToggleMute.innerHTML = reelVideo.muted ? ICON_MUTED : ICON_UNMUTED;
    reelToggleMute.setAttribute('aria-label', reelVideo.muted ? 'Ativar som' : 'Silenciar vídeo');
  };

  const togglePlayback = () => {
    if (reelVideo.paused) {
      reelVideo.play().catch(() => {});
    } else {
      reelVideo.pause();
    }
  };

  reelPlayOverlay.addEventListener('click', () => {
    reelVideo.muted = false;
    syncMuteUI();
    reelVideo.play().catch(() => {
      reelVideo.muted = true;
      syncMuteUI();
      reelVideo.play().catch(() => {});
    });
  });

  reelVideo.addEventListener('click', togglePlayback);
  reelTogglePlay.addEventListener('click', togglePlayback);
  reelToggleMute.addEventListener('click', () => {
    reelVideo.muted = !reelVideo.muted;
    syncMuteUI();
  });

  reelVideo.addEventListener('play', syncPlayUI);
  reelVideo.addEventListener('pause', syncPlayUI);

  if (jumpToReelBtn) {
    jumpToReelBtn.addEventListener('click', () => {
      const experienceSection = document.getElementById('experiencia');
      if (experienceSection) {
        experienceSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
      setTimeout(() => {
        reelVideo.play().catch(() => {});
      }, 450);
    });
  }

  // Pause video automatically when scrolled out of view to save CPU & battery
  if ('IntersectionObserver' in window) {
    const videoObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting && !reelVideo.paused) {
            reelVideo.pause();
          }
        });
      },
      { threshold: 0.15 }
    );
    videoObserver.observe(reelVideo);
  }
}

// 5. Accessible Portfolio Lightbox
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightboxImg');
const lightboxCaption = document.getElementById('lightboxCaption');
const lightboxClose = document.getElementById('lightboxClose');
const lightboxPrev = document.getElementById('lightboxPrev');
const lightboxNext = document.getElementById('lightboxNext');
const portfolioItems = Array.from(document.querySelectorAll('#portfolioGrid .portfolio-item'));

if (lightbox && lightboxImg && lightboxCaption && portfolioItems.length) {
  let visibleItems = [];
  let currentIndex = 0;

  const renderLightbox = () => {
    const active = visibleItems[currentIndex];
    if (!active) return;
    lightboxImg.src = active.dataset.full || '';
    lightboxImg.alt = active.dataset.caption || 'Portfólio Instituto Giovanna Ari';
    lightboxCaption.textContent = active.dataset.caption || '';
  };

  const openLightbox = (clickedItem) => {
    visibleItems = portfolioItems.filter((el) => !el.classList.contains('is-hidden'));
    currentIndex = Math.max(0, visibleItems.indexOf(clickedItem));
    renderLightbox();
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  };

  const closeLightbox = () => {
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
  };

  const stepLightbox = (delta) => {
    if (!visibleItems.length) return;
    currentIndex = (currentIndex + delta + visibleItems.length) % visibleItems.length;
    renderLightbox();
  };

  portfolioItems.forEach((item) => {
    item.setAttribute('tabindex', '0');
    item.setAttribute('role', 'button');
    item.addEventListener('click', () => openLightbox(item));
    item.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openLightbox(item);
      }
    });
  });

  lightboxClose?.addEventListener('click', closeLightbox);
  lightboxPrev?.addEventListener('click', () => stepLightbox(-1));
  lightboxNext?.addEventListener('click', () => stepLightbox(1));

  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });

  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('is-open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') stepLightbox(-1);
    if (e.key === 'ArrowRight') stepLightbox(1);
  });
}

// 6. WhatsApp Express Booking Form
const bookingForm = document.getElementById('whatsappBookingForm');
if (bookingForm) {
  bookingForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = (document.getElementById('clientName')?.value || '').trim();
    const service = document.getElementById('serviceSelect')?.value || 'Atendimento';
    const period = document.getElementById('periodSelect')?.value || '';
    const notes = (document.getElementById('clientNotes')?.value || '').trim();

    const lines = [
      `Olá, Instituto Giovanna Ari! Meu nome é *${name}*.`,
      `Gostaria de agendar: *${service}*.`,
      period ? `Melhor período: *${period}*.` : '',
      notes ? `Observações: ${notes}` : '',
      'Vim pelo site oficial.',
    ].filter(Boolean);

    const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(lines.join('\n'))}`;
    window.open(url, '_blank', 'noopener,noreferrer');
  });
}

// 7. Smooth Scroll-Reveal Observer
const revealEls = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window && revealEls.length) {
  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
  );
  revealEls.forEach((el) => observer.observe(el));
} else {
  revealEls.forEach((el) => el.classList.add('is-visible'));
}
