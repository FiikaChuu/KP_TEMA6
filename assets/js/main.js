/**
 * KP TEMA 1 — Modern Oceanic Sans Interactive Scripts
 */
(function () {
  'use strict';

  /* 1. Sticky Header Scroll State */
  const header = document.getElementById('ws-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 2. Accessible Desktop Dropdowns */
  const dropdownItems = document.querySelectorAll('[data-dropdown]');
  dropdownItems.forEach((item) => {
    const btn = item.querySelector('button');
    if (!btn) return;
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const willOpen = !item.classList.contains('is-open');
      dropdownItems.forEach((other) => {
        other.classList.remove('is-open');
        const ob = other.querySelector('button');
        if (ob) ob.setAttribute('aria-expanded', 'false');
      });
      if (willOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-dropdown]')) {
      dropdownItems.forEach((item) => {
        item.classList.remove('is-open');
        const btn = item.querySelector('button');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    }
  });

  /* 3. Mobile Off-Canvas Drawer (M2) */
  const drawer = document.getElementById('ws-mobile-drawer');
  const backdrop = document.getElementById('ws-drawer-backdrop');
  const openDrawer = () => {
    if (!drawer || !backdrop) return;
    drawer.classList.add('is-open');
    backdrop.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('drawer-open');
  };
  const closeDrawer = () => {
    if (!drawer || !backdrop) return;
    drawer.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('drawer-open');
  };

  document.querySelectorAll('[data-drawer-open]').forEach((el) => {
    el.addEventListener('click', openDrawer);
  });
  document.querySelectorAll('[data-drawer-close]').forEach((el) => {
    el.addEventListener('click', closeDrawer);
  });

  document.querySelectorAll('[data-acc-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const parent = btn.closest('.ws-drawer-acc');
      if (parent) parent.classList.toggle('is-open');
    });
  });

  /* Drawer Quick NISN Checker */
  const drawerNisnForm = document.getElementById('ws-drawer-nisn-form');
  if (drawerNisnForm) {
    drawerNisnForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const val = (document.getElementById('ws-drawer-nisn-val')?.value || '').trim();
      const out = document.getElementById('ws-drawer-nisn-out');
      if (out && /^\d{10}$/.test(val)) {
        const span = out.querySelector('span');
        if (span) span.textContent = `NISN ${val} · LULUS TP 2025/2026 · Unduh SKL ↓`;
        showToast(`Status kelulusan NISN ${val}: DINYATAKAN LULUS.`);
      } else {
        showToast('Masukkan 10 digit NISN yang valid.');
      }
    });
  }

  /* 4. Toast Notification Helper */
  let toastTimer = null;
  function showToast(msg) {
    const toast = document.getElementById('ws-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3200);
  }
  window.wsShowToast = showToast;

  document.querySelectorAll('[data-toast]').forEach((el) => {
    el.addEventListener('click', (e) => {
      if (el.getAttribute('href') === '#') e.preventDefault();
      showToast(el.getAttribute('data-toast'));
    });
  });

  /* 5. Shared Modals (Video Profil & Gallery Lightbox) */
  const videoModal = document.getElementById('ws-video-modal');
  const lbModal = document.getElementById('ws-lightbox-modal');

  const closeAllModals = () => {
    [videoModal, lbModal].forEach((m) => {
      if (m) {
        m.classList.remove('is-open');
        m.setAttribute('aria-hidden', 'true');
      }
    });
    document.body.classList.remove('modal-open');
  };

  document.querySelectorAll('[data-open-video]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!videoModal) return;
      videoModal.classList.add('is-open');
      videoModal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach((btn) => {
    btn.addEventListener('click', closeAllModals);
  });

  [videoModal, lbModal].forEach((m) => {
    if (!m) return;
    m.addEventListener('click', (e) => {
      if (e.target === m) closeAllModals();
    });
  });

  /* Smooth crossfade helper for image switching */
  const crossfadeImage = (imgEl, nextSrc, nextAlt) => {
    if (!imgEl || !nextSrc) return;
    if (imgEl.getAttribute('src') === nextSrc) return;
    imgEl.classList.add('is-swapping');
    window.setTimeout(() => {
      const done = () => imgEl.classList.remove('is-swapping');
      imgEl.onload = done;
      imgEl.onerror = done;
      imgEl.src = nextSrc;
      if (typeof nextAlt === 'string') imgEl.alt = nextAlt;
      if (imgEl.complete) {
        requestAnimationFrame(done);
      }
    }, 120);
  };

  /* Photo Album Lightbox */
  let lbItems = [];
  let lbIndex = 0;

  const renderLightbox = (animateSwap = false) => {
    if (!lbItems.length) return;
    const item = lbItems[lbIndex];
    const img = document.getElementById('ws-lb-img');
    const title = document.getElementById('ws-lb-title');
    const caption = document.getElementById('ws-lb-caption');
    const counter = document.getElementById('ws-lb-counter');
    if (img) {
      if (animateSwap) {
        crossfadeImage(img, item.src, item.title);
      } else {
        img.classList.remove('is-swapping');
        img.src = item.src;
        img.alt = item.title;
      }
    }
    if (title) title.textContent = item.title;
    if (caption) caption.textContent = item.caption || '';
    if (counter) counter.textContent = `${lbIndex + 1} / ${lbItems.length}`;
  };

  const galleryTriggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));
  if (galleryTriggers.length && lbModal) {
    lbItems = galleryTriggers.map((el) => ({
      src: el.getAttribute('data-lightbox-src'),
      title: el.getAttribute('data-lightbox-title') || 'Dokumentasi SMAN 1 Namakota',
      caption: el.getAttribute('data-lightbox-caption') || '',
    }));

    galleryTriggers.forEach((el, idx) => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        lbIndex = idx;
        renderLightbox(false);
        lbModal.classList.add('is-open');
        lbModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
      });
    });

    document.getElementById('ws-lb-prev')?.addEventListener('click', () => {
      lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
      renderLightbox(true);
    });

    document.getElementById('ws-lb-next')?.addEventListener('click', () => {
      lbIndex = (lbIndex + 1) % lbItems.length;
      renderLightbox(true);
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeDrawer();
      closeAllModals();
    }
    if (lbModal && lbModal.classList.contains('is-open')) {
      if (e.key === 'ArrowRight') {
        lbIndex = (lbIndex + 1) % lbItems.length;
        renderLightbox(true);
      } else if (e.key === 'ArrowLeft') {
        lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
        renderLightbox(true);
      }
    }
  });

  /* 6. Generic Filter Pills + Search Input Engine (Smooth Fade-Out / Fade-In) */
  document.querySelectorAll('[data-filter-group]').forEach((groupEl) => {
    const targetId = groupEl.getAttribute('data-filter-group');
    const container = document.getElementById(targetId);
    if (!container) return;

    const buttons = groupEl.querySelectorAll('[data-filter]');
    const searchInput = document.querySelector(`[data-search-target="${targetId}"]`);
    const emptyEl = document.getElementById(`${targetId}-empty`);
    let activeCat = 'all';
    let filterTimer = null;

    const applyFilter = (immediate = false) => {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      const items = Array.from(container.querySelectorAll('[data-cat]'));
      window.clearTimeout(filterTimer);

      const toHide = [];
      const toShow = [];

      items.forEach((item) => {
        const cats = (item.getAttribute('data-cat') || '').toLowerCase().split(/\s+/);
        const text = (item.textContent || '').toLowerCase();
        const catOk = activeCat === 'all' || cats.includes(activeCat);
        const searchOk = !q || text.includes(q);
        if (catOk && searchOk) {
          toShow.push(item);
        } else {
          toHide.push(item);
        }
      });

      const finishSwap = () => {
        toHide.forEach((item) => {
          item.style.display = 'none';
          item.classList.remove('is-filter-hiding');
          item.style.transitionDelay = '';
        });

        let newlyShown = 0;
        toShow.forEach((item) => {
          const wasHidden = item.style.display === 'none';
          if (wasHidden) {
            item.classList.add('is-filter-hiding');
            item.style.display = '';
          }
          if (wasHidden && !immediate) {
            const delay = Math.min(newlyShown * 25, 150);
            newlyShown++;
            item.style.transitionDelay = `${delay}ms`;
          } else {
            item.style.transitionDelay = '';
          }
        });

        void container.offsetWidth;

        toShow.forEach((item) => {
          item.classList.remove('is-filter-hiding');
          if (item.style.transitionDelay) {
            window.setTimeout(() => {
              item.style.transitionDelay = '';
            }, 340);
          }
        });

        if (emptyEl) {
          emptyEl.style.display = toShow.length === 0 ? 'block' : 'none';
        }
      };

      const visibleToHide = toHide.filter((item) => item.style.display !== 'none');
      if (immediate || visibleToHide.length === 0) {
        finishSwap();
      } else {
        visibleToHide.forEach((item) => {
          item.style.transitionDelay = '';
          item.classList.add('is-filter-hiding');
        });
        filterTimer = window.setTimeout(finishSwap, 150);
      }
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-filter');
        if (val === 'calendar-toggle') {
          const calCard = document.getElementById('ws-home-calendar');
          if (calCard) calCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
          showToast('Menampilkan Kalender Akademik Juli 2026.');
          return;
        }
        activeCat = val;
        buttons.forEach((b) => {
          if (b.getAttribute('data-filter') !== 'calendar-toggle') {
            b.classList.toggle('is-active', b === btn);
          }
        });
        applyFilter(false);
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', () => applyFilter(true));
    }
  });

  /* 7. Interactive Mini Calendar Notes (Beranda & Agenda) */
  document.querySelectorAll('[data-cal-note]').forEach((cell) => {
    cell.addEventListener('click', () => {
      const note = cell.getAttribute('data-cal-note');
      const target = document.getElementById('ws-cal-note-text');
      if (target && note) target.textContent = note;
    });
  });

  /* 8. Facility Detail Thumbnail Switcher (P17 — Smooth Crossfade) */
  const mainDetailImg = document.getElementById('ws-detail-main-img');
  if (mainDetailImg) {
    const thumbs = document.querySelectorAll('.ws-detail-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        if (src) crossfadeImage(mainDetailImg, src);
        thumbs.forEach((t) => t.classList.toggle('is-active', t === btn));
      });
    });
  }

  /* 9. Staggered Scroll Reveal Animation */
  const reveals = Array.from(document.querySelectorAll('.reveal-up'));
  if ('IntersectionObserver' in window && reveals.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        let batchIdx = 0;
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const el = entry.target;
            const delay = Math.min(batchIdx * 45, 180);
            batchIdx++;
            if (delay > 0) {
              el.style.transitionDelay = `${delay}ms`;
            }
            el.classList.add('is-visible');
            window.setTimeout(() => {
              el.style.transitionDelay = '';
            }, delay + 520);
            observer.unobserve(el);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }
})();

/* ==========================================================================
   10. AERO-PRISM 3D SPATIAL ENGINE (60FPS CURSOR TRACKING, EXPLODED LAYERS & CARD TILT)
   ========================================================================== */
(function () {
  'use strict';
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isTouch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;

  /* A. Interactive 3D Hero Spatial Diorama + 4 Layer Explorer Modes */
  const stageWrap = document.getElementById('ap3d-stage-wrap');
  const stage = document.getElementById('ap3d-stage');
  const slabImg = document.getElementById('ap3d-slab-img');
  const slabTag = document.getElementById('ap3d-slab-tag');
  const slabMetric = document.getElementById('ap3d-slab-metric');
  const modeBtns = document.querySelectorAll('[data-3d-mode]');

  if (stageWrap && stage) {
    let baseRx = 9;
    let baseRy = -15;
    let targetRx = baseRx;
    let targetRy = baseRy;
    let curRx = baseRx;
    let curRy = baseRy;
    let rafId = null;

    const tick = () => {
      curRx += (targetRx - curRx) * 0.12;
      curRy += (targetRy - curRy) * 0.12;
      stage.style.setProperty('--rx', curRx.toFixed(2) + 'deg');
      stage.style.setProperty('--ry', curRy.toFixed(2) + 'deg');
      if (Math.abs(targetRx - curRx) > 0.04 || Math.abs(targetRy - curRy) > 0.04) {
        rafId = requestAnimationFrame(tick);
      } else {
        rafId = null;
      }
    };

    const kick = () => {
      if (!rafId) rafId = requestAnimationFrame(tick);
    };

    if (!prefersReduced && !isTouch) {
      stageWrap.addEventListener('pointermove', (e) => {
        const rect = stageWrap.getBoundingClientRect();
        const nx = (e.clientX - rect.left) / rect.width - 0.5;
        const ny = (e.clientY - rect.top) / rect.height - 0.5;
        targetRy = baseRy + nx * 24;
        targetRx = baseRx - ny * 18;
        stage.style.setProperty('--gx', Math.round((nx + 0.5) * 100) + '%');
        stage.style.setProperty('--gy', Math.round((ny + 0.5) * 100) + '%');
        kick();
      });
      stageWrap.addEventListener('pointerleave', () => {
        targetRx = baseRx;
        targetRy = baseRy;
        kick();
      });
    }

    modeBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        modeBtns.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        const mode = btn.getAttribute('data-3d-mode');
        const img = btn.getAttribute('data-3d-img');
        const tag = btn.getAttribute('data-3d-tag');
        const metric = btn.getAttribute('data-3d-metric');
        baseRx = parseFloat(btn.getAttribute('data-3d-rx') || '9');
        baseRy = parseFloat(btn.getAttribute('data-3d-ry') || '-15');
        targetRx = baseRx;
        targetRy = baseRy;
        stage.classList.toggle('is-exploded', mode === 'exploded');
        if (slabImg && img && slabImg.getAttribute('src') !== img) {
          slabImg.classList.add('is-swapping');
          window.setTimeout(() => {
            slabImg.src = img;
            slabImg.classList.remove('is-swapping');
          }, 120);
        }
        if (slabTag && tag) slabTag.textContent = tag;
        if (slabMetric && metric) slabMetric.textContent = metric;
        kick();
      });
    });
  }

  /* B. Universal 3D Perspective Card Tilt + Specular Sheen */
  if (!prefersReduced && !isTouch) {
    const tiltTargets = document.querySelectorAll('[data-tilt-3d], .ws-news-card, .ws-gallery-overlay-card');
    tiltTargets.forEach((card) => {
      card.classList.add('ap3d-tilt-ready');
      card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width;
        const y = (e.clientY - r.top) / r.height;
        const rx = (0.5 - y) * 9;
        const ry = (x - 0.5) * 11;
        card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-4px)`;
      });
      card.addEventListener('pointerleave', () => {
        card.style.transform = '';
      });
    });
  }
})();
