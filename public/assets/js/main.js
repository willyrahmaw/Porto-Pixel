// "CETAR" Editorial Hero + Scroll-Travelling Portrait to About Section — Willy Rahma Wijaya

document.addEventListener('DOMContentLoaded', () => {
  // 0. Neo-Pixel Editorial Loading Screen
  const pageLoader = document.getElementById('page-loader');
  const loaderBar = document.getElementById('loader-bar');
  const loaderPercent = document.getElementById('loader-percent');

  if (pageLoader) {
    let pct = 15;
    const finishLoader = () => {
      pct = 100;
      if (loaderBar) loaderBar.style.width = '100%';
      if (loaderPercent) loaderPercent.textContent = '100%';
      setTimeout(() => {
        pageLoader.classList.add('is-done');
        setTimeout(() => pageLoader.remove(), 520);
      }, 180);
    };

    const tick = setInterval(() => {
      pct = Math.min(92, pct + Math.floor(Math.random() * 18) + 8);
      if (loaderBar) loaderBar.style.width = `${pct}%`;
      if (loaderPercent) loaderPercent.textContent = `${pct}%`;
      if (pct >= 92) clearInterval(tick);
    }, 90);

    window.addEventListener('load', () => {
      clearInterval(tick);
      finishLoader();
    }, { once: true });

    // Safety fallback so loader never blocks
    setTimeout(() => {
      clearInterval(tick);
      finishLoader();
    }, 1100);
  }

  // 1. Ensure Light Theme Only (Dark Mode Removed)
  document.documentElement.classList.remove('dark');
  localStorage.removeItem('willy_theme');

  // 2. Mobile Menu Toggle
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('menu-icon-open');
  const iconClose = document.getElementById('menu-icon-close');

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
      const isHidden = mobileMenu.classList.toggle('hidden');
      mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
      iconOpen.classList.toggle('hidden', !isHidden);
      iconClose.classList.toggle('hidden', isHidden);
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
        iconOpen.classList.remove('hidden');
        iconClose.classList.add('hidden');
      });
    });
  }

  // 3. Elements for Interactive Portrait Loupe & Scroll UI
  const heroSection = document.getElementById('hero');
  const stage = document.getElementById('portrait-stage');
  const layerPixel = document.getElementById('portrait-pixel-layer');
  const loupeLens = document.getElementById('loupe-lens');
  const navSpyLinks = document.querySelectorAll('.nav-spy');

  const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // =========================================================================
  // MAGNIFYING GLASS ("KACA PEMBESAR") PIXEL LENS CONTROLS (Hero Only)
  // =========================================================================
  if (stage && layerPixel && loupeLens) {
    let isDraggingLens = false;
    let lastLensX = 240;
    let lastLensY = 220;
    const LENS_RADIUS = 88; // Matches 176px .loupe-lens diameter

    function setSmoothClip(enabled) {
      layerPixel.classList.toggle('smooth-clip', enabled);
    }

    function showLensAt(localX, localY, smooth = false) {
      lastLensX = localX;
      lastLensY = localY;
      setSmoothClip(smooth);
      layerPixel.style.clipPath = `circle(${LENS_RADIUS}px at ${localX.toFixed(1)}px ${localY.toFixed(1)}px)`;
      loupeLens.style.left = `${localX.toFixed(1)}px`;
      loupeLens.style.top = `${localY.toFixed(1)}px`;
      loupeLens.style.opacity = '1';
      loupeLens.classList.add('is-active');
    }

    function hideLens(smooth = true) {
      setSmoothClip(smooth);
      layerPixel.style.clipPath = `circle(0px at ${lastLensX.toFixed(1)}px ${lastLensY.toFixed(1)}px)`;
      loupeLens.style.opacity = '0';
      loupeLens.classList.remove('is-active');
    }

    function getLocalCoords(clientX, clientY) {
      const rect = stage.getBoundingClientRect();
      const scaleX = stage.offsetWidth / Math.max(1, rect.width);
      const scaleY = stage.offsetHeight / Math.max(1, rect.height);
      const x = Math.max(0, Math.min(stage.offsetWidth, (clientX - rect.left) * scaleX));
      const y = Math.max(0, Math.min(stage.offsetHeight, (clientY - rect.top) * scaleY));
      return { x, y };
    }

    stage.style.cursor = 'none';

    stage.addEventListener('mouseenter', (e) => {
      if (!canHover) return;
      const { x, y } = getLocalCoords(e.clientX, e.clientY);
      showLensAt(x, y, true);
    });

    stage.addEventListener('mouseleave', () => {
      isDraggingLens = false;
      hideLens(true);
    });

    stage.addEventListener('mousemove', (e) => {
      if (!canHover) return;
      const { x, y } = getLocalCoords(e.clientX, e.clientY);
      showLensAt(x, y, false);
    });

    stage.addEventListener('pointerdown', (e) => {
      isDraggingLens = true;
      const { x, y } = getLocalCoords(e.clientX, e.clientY);
      showLensAt(x, y, true);
    });

    window.addEventListener('pointermove', (e) => {
      if (!isDraggingLens) return;
      const { x, y } = getLocalCoords(e.clientX, e.clientY);
      showLensAt(x, y, false);
    });

    window.addEventListener('pointerup', () => {
      if (isDraggingLens && !canHover) {
        hideLens(true);
      }
      isDraggingLens = false;
    });
  }

  // =========================================================================
  // SCROLL NAVBAR REVEAL & ACTIVE SECTION SPY
  // =========================================================================
  function updateScrollChoreography() {
    // On standalone subpages (!heroSection), navbar stays visible. On Hero, reveals on scroll.
    const mainNavbar = document.getElementById('main-navbar');
    if (mainNavbar) {
      const heroThreshold = heroSection ? heroSection.offsetHeight * 0.45 : 0;
      const showNav = !heroSection || window.scrollY > heroThreshold;
      mainNavbar.classList.toggle('opacity-0', !showNav);
      mainNavbar.classList.toggle('-translate-y-4', !showNav);
      mainNavbar.classList.toggle('pointer-events-none', !showNav);
      if (!showNav && mobileMenu && !mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.add('hidden');
        if (mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
        if (iconOpen) iconOpen.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
      }
    }

    if (!heroSection) return;

    // Update Navbar Active Link (Beranda vs Tentang vs Proyek vs Keahlian vs Jasa vs Cara Kerja vs Klien)
    const sectionIds = ['tentang', 'proyek', 'keahlian', 'jasa', 'cara-kerja', 'klien'];
    let activeSection = 'hero';
    sectionIds.forEach((id) => {
      const el = document.getElementById(id);
      if (el && el.getBoundingClientRect().top <= window.innerHeight * 0.45) {
        activeSection = id;
      }
    });
    navSpyLinks.forEach((link) => {
      const isMatch = link.dataset.nav === activeSection;
      link.classList.toggle('text-rose-600', isMatch);
      link.classList.toggle('dark:text-rose-400', isMatch);
    });
  }

  // Throttle scroll via requestAnimationFrame for silky 60/120fps performance
  let ticking = false;
  window.addEventListener(
    'scroll',
    () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          updateScrollChoreography();
          ticking = false;
        });
        ticking = true;
      }
    },
    { passive: true }
  );

  window.addEventListener('resize', updateScrollChoreography);
  window.addEventListener('load', updateScrollChoreography);
  updateScrollChoreography();

  // =========================================================================
  // HERO TYPING ANIMATION FOR ROLE ("Web Developer" & peers)
  // =========================================================================
  const typedRoleEl = document.getElementById('hero-typed-role');
  if (typedRoleEl && !prefersReducedMotion) {
    let roles = ['Web Developer', 'Full Stack Dev', 'ML Enthusiast'];
    if (typedRoleEl.dataset.roles) {
      try {
        const parsed = JSON.parse(typedRoleEl.dataset.roles);
        if (Array.isArray(parsed) && parsed.length) roles = parsed;
      } catch {}
    }
    let roleIdx = 0;
    let charIdx = roles[0].length;
    let isDeleting = false;

    const tickTyping = () => {
      const currentWord = roles[roleIdx];
      let delay = isDeleting ? 48 : 85;

      if (!isDeleting) {
        charIdx += 1;
        typedRoleEl.textContent = currentWord.slice(0, charIdx);
        if (charIdx >= currentWord.length) {
          isDeleting = true;
          delay = 1800;
        }
      } else {
        charIdx -= 1;
        typedRoleEl.textContent = currentWord.slice(0, charIdx);
        if (charIdx <= 0) {
          isDeleting = false;
          roleIdx = (roleIdx + 1) % roles.length;
          delay = 360;
        }
      }

      setTimeout(tickTyping, delay);
    };

    setTimeout(() => {
      isDeleting = true;
      tickTyping();
    }, 1800);
  }

  // =========================================================================
  // INTERSECTION OBSERVER FOR ABOUT CONTENT ENTRANCE
  // =========================================================================
  const revealEls = document.querySelectorAll('.reveal-on-scroll');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
          }
        });
      },
      { threshold: 0.18 }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // =========================================================================
  // ABOUT METRICS COUNT-UP ANIMATION (24+, 12K+, 99%)
  // =========================================================================
  const statEls = document.querySelectorAll('.count-up-stat');
  if (statEls.length && !prefersReducedMotion) {
    const animateStat = (el) => {
      if (el.dataset.animated === '1') return;
      el.dataset.animated = '1';

      const raw = (el.dataset.target || el.textContent || '').trim();
      const match = raw.match(/^(\d+(?:\.\d+)?)(.*)$/);
      if (!match) return;

      const targetNum = parseFloat(match[1]);
      const suffix = match[2] || '';
      const isFloat = match[1].includes('.');
      const duration = 1200;
      const start = performance.now();

      const step = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = targetNum * eased;
        el.textContent = (isFloat ? current.toFixed(1) : Math.round(current)) + suffix;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = raw;
        }
      };

      el.textContent = '0' + suffix;
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
      const statObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateStat(entry.target);
              statObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.35 }
      );
      statEls.forEach((el) => statObserver.observe(el));
    } else {
      statEls.forEach(animateStat);
    }
  }

  updateScrollChoreography();

  // =========================================================================
  // PORTFOLIO STICKY STACKING DECK, FILTER & PROJECT DETAIL MODAL
  // =========================================================================
  const filterBtns = document.querySelectorAll('.filter-btn');
  const projectCards = Array.from(document.querySelectorAll('.project-card'));

  function getVisibleStackCards() {
    return projectCards.filter((c) => !c.classList.contains('is-hidden'));
  }

  function refreshStackOffsets() {
    const visible = getVisibleStackCards();
    visible.forEach((card, idx) => {
      card.style.setProperty('--stack-top', `${6.25 + idx * 1.25}rem`);
      card.style.setProperty('--stack-top-mobile', `${5.25 + idx * 1.0}rem`);
    });
  }

  function updateStackDepth() {
    if (prefersReducedMotion) return;
    const visible = getVisibleStackCards();
    visible.forEach((card, idx) => {
      const nextCard = visible[idx + 1];
      if (!nextCard) {
        card.style.transform = 'scale(1)';
        return;
      }
      const cardRect = card.getBoundingClientRect();
      const nextRect = nextCard.getBoundingClientRect();
      // Overlap ratio as nextCard slides up over card
      const overlap = Math.max(0, Math.min(1, (cardRect.bottom - nextRect.top) / Math.max(1, cardRect.height)));
      const scale = 1 - overlap * 0.045;
      card.style.transform = `scale(${scale.toFixed(4)})`;
    });
  }

  window.addEventListener(
    'scroll',
    () => {
      window.requestAnimationFrame(updateStackDepth);
    },
    { passive: true }
  );

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;
      filterBtns.forEach((b) => b.classList.toggle('active', b === btn));

      projectCards.forEach((card) => {
        const match = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('is-hidden', !match);
        card.style.transform = 'scale(1)';
      });

      refreshStackOffsets();
      updateStackDepth();
    });
  });

  refreshStackOffsets();
  updateStackDepth();

  const modal = document.getElementById('project-modal');
  const closeModalBtn = document.getElementById('close-project-modal');
  const modalTitle = document.getElementById('modal-project-title');
  const modalCategory = document.getElementById('modal-project-category');
  const modalYear = document.getElementById('modal-project-year');
  const modalDesc = document.getElementById('modal-project-desc');
  const modalFeatures = document.getElementById('modal-project-features');
  const modalStack = document.getElementById('modal-project-stack');
  const modalRepo = document.getElementById('modal-project-repo');

  function closeModal() {
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  }

  if (modal) {
    document.querySelectorAll('.open-project-modal').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        const card = trigger.closest('.project-card');
        if (!card) return;

        modalTitle.textContent = card.dataset.title || '';
        modalCategory.textContent = card.dataset.categoryLabel || '';
        modalYear.textContent = card.dataset.year || '';
        modalDesc.textContent = card.dataset.desc || '';
        modalRepo.href = card.dataset.repo || 'https://github.com';

        modalFeatures.innerHTML = '';
        (card.dataset.features || '').split('|').filter(Boolean).forEach((feat) => {
          const li = document.createElement('li');
          li.className = 'flex items-start gap-2.5';
          li.innerHTML = `<i class="fa-solid fa-circle-check text-rose-500 mt-1 text-xs"></i><span>${feat}</span>`;
          modalFeatures.appendChild(li);
        });

        modalStack.innerHTML = '';
        (card.dataset.stack || '').split(',').filter(Boolean).forEach((tech) => {
          const span = document.createElement('span');
          span.className = 'px-3 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800 font-mono text-xs font-semibold text-zinc-700 dark:text-zinc-300';
          span.textContent = tech.trim();
          modalStack.appendChild(span);
        });

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
      });
    });

    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
      }
    });
  }

  // =========================================================================
  // LINEAR CURSOR SPOTLIGHT
  // =========================================================================
  if (canHover) {
    document.querySelectorAll('.spotlight-card').forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${(e.clientX - rect.left).toFixed(1)}px`);
        card.style.setProperty('--my', `${(e.clientY - rect.top).toFixed(1)}px`);
      });
    });
  }

  // =========================================================================
  // SERVICES INTERACTIVE ACCORDION ROWS
  // =========================================================================
  const serviceRows = document.querySelectorAll('.service-row');
  serviceRows.forEach((row) => {
    const trigger = row.querySelector('.service-trigger');
    if (!trigger) return;

    trigger.addEventListener('click', () => {
      const wasOpen = row.classList.contains('is-open');
      serviceRows.forEach((r) => {
        r.classList.remove('is-open');
        const btn = r.querySelector('.service-trigger');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });

      if (!wasOpen) {
        row.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // =========================================================================
  // SCROLL-LIT LASER SPINE WORKFLOW (1 KLIEN, 1 FOKUS)
  // =========================================================================
  const workflowTimeline = document.getElementById('workflow-timeline');
  const workflowLaserFill = document.getElementById('workflow-laser-fill');
  const workflowSteps = Array.from(document.querySelectorAll('.workflow-step'));
  const workflowNavPills = Array.from(document.querySelectorAll('.workflow-nav-pill'));

  if (workflowTimeline && workflowLaserFill && workflowSteps.length) {
    function updateWorkflowSpine() {
      const timelineRect = workflowTimeline.getBoundingClientRect();
      const triggerY = window.innerHeight * 0.56;

      // Laser fill height from top of timeline to trigger line
      const rawFill = Math.max(0, Math.min(timelineRect.height - 48, triggerY - timelineRect.top));
      workflowLaserFill.style.height = `${rawFill.toFixed(1)}px`;

      // Determine active step closest to / above triggerY
      let activeIdx = 0;
      workflowSteps.forEach((step, idx) => {
        const sRect = step.getBoundingClientRect();
        if (sRect.top <= triggerY + 30) {
          activeIdx = idx;
        }
      });

      workflowSteps.forEach((step, idx) => {
        step.classList.toggle('is-active-step', idx === activeIdx);
      });

      workflowNavPills.forEach((pill, idx) => {
        pill.classList.toggle('is-active-pill', idx === activeIdx);
      });
    }

    window.addEventListener(
      'scroll',
      () => {
        window.requestAnimationFrame(updateWorkflowSpine);
      },
      { passive: true }
    );

    workflowNavPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const idx = Number(pill.dataset.jumpStep || 0);
        const target = workflowSteps[idx];
        if (target) {
          const top = target.getBoundingClientRect().top + window.scrollY - window.innerHeight * 0.28;
          window.scrollTo({ top, behavior: 'smooth' });
        }
      });
    });

    updateWorkflowSpine();
  }

  // =========================================================================
  // FOOTER LIVE INDONESIA LOCAL CLOCK (WIB)
  // =========================================================================
  const footerClock = document.getElementById('footer-wib-clock');
  if (footerClock) {
    function updateWibClock() {
      try {
        const nowStr = new Intl.DateTimeFormat('id-ID', {
          timeZone: 'Asia/Jakarta',
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
          hour12: false
        }).format(new Date());
        footerClock.textContent = nowStr.replace(/\./g, ':');
      } catch (_) {
        const d = new Date();
        footerClock.textContent = d.toTimeString().slice(0, 8);
      }
    }
    updateWibClock();
    setInterval(updateWibClock, 1000);
  }

  // Interactive Cursor-Spotlight Wordmark in Footer
  const footerWordmark = document.getElementById('footer-wordmark');
  if (footerWordmark && canHover) {
    footerWordmark.addEventListener('mousemove', (e) => {
      const rect = footerWordmark.getBoundingClientRect();
      footerWordmark.style.setProperty('--fx', `${(e.clientX - rect.left).toFixed(1)}px`);
      footerWordmark.style.setProperty('--fy', `${(e.clientY - rect.top).toFixed(1)}px`);
    });
  }

  // =========================================================================
  // CLIENT TESTIMONIALS SLIDER (#testimonial-slider)
  // =========================================================================
  const testiSlider = document.getElementById('testimonial-slider');
  const testiPrev = document.getElementById('testi-prev');
  const testiNext = document.getElementById('testi-next');
  const testiDots = document.getElementById('testi-dots');

  if (testiSlider) {
    const slides = Array.from(testiSlider.querySelectorAll('.testimonial-slide'));
    let activeSlide = 0;

    const getStepWidth = () => {
      if (!slides.length) return testiSlider.clientWidth;
      const gap = 24;
      return slides[0].getBoundingClientRect().width + gap;
    };

    const renderDots = () => {
      if (!testiDots) return;
      testiDots.innerHTML = '';
      slides.forEach((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', `Slide ${idx + 1}`);
        dot.className = idx === activeSlide
          ? 'h-2.5 w-7 rounded-full bg-rose-600 transition-all'
          : 'h-2.5 w-2.5 rounded-full bg-zinc-300 hover:bg-rose-400 transition-all';
        dot.addEventListener('click', () => goToSlide(idx));
        testiDots.appendChild(dot);
      });
    };

    const goToSlide = (idx) => {
      if (!slides.length) return;
      activeSlide = (idx + slides.length) % slides.length;
      testiSlider.scrollTo({
        left: activeSlide * getStepWidth(),
        behavior: 'smooth',
      });
      renderDots();
    };

    if (testiPrev) testiPrev.addEventListener('click', () => goToSlide(activeSlide - 1));
    if (testiNext) testiNext.addEventListener('click', () => goToSlide(activeSlide + 1));

    testiSlider.addEventListener('scroll', () => {
      const step = Math.max(1, getStepWidth());
      const current = Math.round(testiSlider.scrollLeft / step);
      if (current !== activeSlide && current >= 0 && current < slides.length) {
        activeSlide = current;
        renderDots();
      }
    }, { passive: true });

    let autoTimer = !prefersReducedMotion
      ? setInterval(() => goToSlide(activeSlide + 1), 5000)
      : null;

    const pauseAuto = () => {
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
      }
    };
    const resumeAuto = () => {
      if (!autoTimer && !prefersReducedMotion) {
        autoTimer = setInterval(() => goToSlide(activeSlide + 1), 5000);
      }
    };

    testiSlider.addEventListener('mouseenter', pauseAuto);
    testiSlider.addEventListener('mouseleave', resumeAuto);
    testiSlider.addEventListener('touchstart', pauseAuto, { passive: true });

    renderDots();
  }
});
