(function () {
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = document.getElementById('heroDots');
  let slideIndex = 0;

  function showSlide(index) {
    if (!slides.length || !dots) return;
    slideIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, itemIndex) => slide.classList.toggle('active', itemIndex === slideIndex));
    Array.from(dots.children).forEach((dot, itemIndex) => {
      dot.classList.toggle('active', itemIndex === slideIndex);
    });
  }

  if (dots) {
    slides.forEach((_, index) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = index === 0 ? 'active' : '';
      button.addEventListener('click', () => showSlide(index));
      dots.appendChild(button);
    });
  }

  if (slides.length > 1) {
    window.setInterval(() => showSlide(slideIndex + 1), 5200);
  }

  const header = document.getElementById('siteHeader');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('solid', window.scrollY > 40);
    });
  }

  const menuButton = document.getElementById('menuBtn');
  const mainNav = document.getElementById('mainNav');
  const navBackdrop = document.getElementById('navBackdrop');
  function setPublicNavOpen(isOpen) {
    if (!menuButton || !mainNav) return;

    mainNav.classList.toggle('open', isOpen);
    menuButton.classList.toggle('is-open', isOpen);
    menuButton.setAttribute('aria-expanded', String(isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'بستن منو' : 'باز کردن منو');
    header?.classList.toggle('menu-open', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }

  function updatePublicNavActiveLink() {
    if (!mainNav) return;

    const activeHash = window.location.hash.slice(1);
    const isSectionLinkActive = ['about', 'contact'].includes(activeHash);

    mainNav.querySelectorAll('[data-public-hash-link]').forEach((link) => {
      link.classList.toggle('active', link.dataset.publicHashLink === activeHash);
    });

    const homeLink = mainNav.querySelector('[data-public-home-link]');
    if (homeLink) {
      homeLink.classList.toggle('active', homeLink.dataset.publicRouteActive === 'true' && !isSectionLinkActive);
    }
  }

  updatePublicNavActiveLink();
  window.addEventListener('hashchange', updatePublicNavActiveLink);
  document.addEventListener('livewire:navigated', updatePublicNavActiveLink);

  if (menuButton && mainNav) {
    menuButton.addEventListener('click', () => {
      setPublicNavOpen(!mainNav.classList.contains('open'));
    });

    mainNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setPublicNavOpen(false));
    });

    navBackdrop?.addEventListener('click', () => setPublicNavOpen(false));
    window.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') setPublicNavOpen(false);
    });
    document.addEventListener('livewire:navigated', () => setPublicNavOpen(false));
  }

  function closeFilterModal() {
    const filterModalVeil = document.getElementById('filterModalVeil');
    if (!filterModalVeil) return;
    filterModalVeil.classList.remove('show');
    filterModalVeil.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.addEventListener('click', (event) => {
    if (event.target.closest('#openAdvancedFilter')) {
      const filterModalVeil = document.getElementById('filterModalVeil');
      if (!filterModalVeil) return;
      filterModalVeil.classList.add('show');
      filterModalVeil.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      return;
    }

    if (event.target.closest('#filterModalClose') || event.target.id === 'filterModalVeil') closeFilterModal();
  });

  window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeFilterModal();
  });

  const detailVeil = document.getElementById('propertyDetailsModal');
  const detailClose = detailVeil && detailVeil.querySelector('.property-detail-close');
  function closeDetails(){
    if (!detailVeil) return;
    detailVeil.classList.remove('show');
    detailVeil.setAttribute('aria-hidden','true');
    document.body.style.overflow='';
  }
  document.querySelectorAll('.detail-modal-trigger').forEach((trigger)=>trigger.addEventListener('click',(event)=>{
    event.preventDefault();
    if (!detailVeil) return;
    detailVeil.classList.add('show');
    detailVeil.setAttribute('aria-hidden','false');
    document.body.style.overflow='hidden';
  }));
  if (detailClose) detailClose.addEventListener('click', closeDetails);
  if (detailVeil) detailVeil.addEventListener('click',(event)=>{if(event.target===detailVeil) closeDetails();});
  window.addEventListener('keydown',(event)=>{if(event.key==='Escape') closeDetails();});

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- scroll progress bar ---------- */
  const progressBar = document.getElementById('scrollProgress');
  function updateProgress() {
    if (!progressBar) return;
    const doc = document.documentElement;
    const scrollable = doc.scrollHeight - doc.clientHeight;
    const pct = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
    progressBar.style.width = pct + '%';
  }
  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();

  /* ---------- scroll-to-top button ---------- */
  const scrollTopBtn = document.getElementById('scrollTop');
  if (scrollTopBtn) {
    window.addEventListener('scroll', () => {
      scrollTopBtn.classList.toggle('show', window.scrollY > 480);
    }, { passive: true });
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }

  /* ---------- scroll reveal ---------- */
  const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
  if (revealEls.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('in-view'));
    } else {
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.16, rootMargin: '0px 0px -60px 0px' });
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* ---------- animated stat counters ---------- */
  const persianDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
  function toPersianDigits(number) {
    return String(number).replace(/\d/g, (digit) => persianDigits[Number(digit)]);
  }
  const counters = Array.from(document.querySelectorAll('.stat b[data-count]'));
  if (counters.length) {
    const runCounter = (el) => {
      const target = Number(el.getAttribute('data-count')) || 0;
      const suffix = el.getAttribute('data-suffix') || '';
      if (reduceMotion) {
        el.textContent = toPersianDigits(target) + suffix;
        return;
      }
      const duration = 1400;
      const start = performance.now();
      function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = Math.round(target * eased);
        el.textContent = toPersianDigits(value) + suffix;
        if (progress < 1) window.requestAnimationFrame(tick);
      }
      window.requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            counterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });
      counters.forEach((el) => counterObserver.observe(el));
    } else {
      counters.forEach(runCounter);
    }
  }

  /* ---------- card tilt effect ---------- */
  if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.property-card[data-tilt]').forEach((card) => {
      const maxTilt = 7;
      card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const px = (event.clientX - rect.left) / rect.width;
        const py = (event.clientY - rect.top) / rect.height;
        const ry = (px - 0.5) * maxTilt * 2;
        const rx = (0.5 - py) * maxTilt * 2;
        card.style.setProperty('--rx', rx + 'deg');
        card.style.setProperty('--ry', ry + 'deg');
        card.style.setProperty('--mx', px * 100 + '%');
        card.style.setProperty('--my', py * 100 + '%');
        card.classList.add('tilting');
      });
      card.addEventListener('mouseleave', () => {
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
        card.classList.remove('tilting');
      });
    });
  }

  /* ---------- hero cursor glow ---------- */
  const heroSection = document.querySelector('.hero');
  const heroGlow = document.getElementById('heroGlow');
  if (heroSection && heroGlow && !reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    heroSection.addEventListener('mousemove', (event) => {
      const rect = heroSection.getBoundingClientRect();
      heroGlow.style.setProperty('--gx', (event.clientX - rect.left) + 'px');
      heroGlow.style.setProperty('--gy', (event.clientY - rect.top) + 'px');
    });
  }

  /* ---------- magnetic buttons ---------- */
  if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.btn, .nav-cta, .more, .quick-search button').forEach((btn) => {
      const strength = 12;
      btn.addEventListener('mousemove', (event) => {
        const rect = btn.getBoundingClientRect();
        const relX = (event.clientX - rect.left) / rect.width - 0.5;
        const relY = (event.clientY - rect.top) / rect.height - 0.5;
        btn.style.transform = `translate(${relX * strength}px, ${relY * strength}px)`;
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
      });
    });
  }

  /* ---------- click ripple ---------- */
  document.querySelectorAll('.btn, .nav-cta, .more, .quick-search button').forEach((btn) => {
    btn.addEventListener('click', (event) => {
      const rect = btn.getBoundingClientRect();
      const ripple = document.createElement('span');
      const size = Math.max(rect.width, rect.height) * 1.6;
      ripple.className = 'ripple';
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = (event.clientX - rect.left - size / 2) + 'px';
      ripple.style.top = (event.clientY - rect.top - size / 2) + 'px';
      btn.appendChild(ripple);
      ripple.addEventListener('animationend', () => ripple.remove());
    });
  });
})();

