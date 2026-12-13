const landingHeader = document.querySelector('[data-landing-header]');
if (landingHeader) {
  const reflectScroll = () => landingHeader.classList.toggle('is-scrolled', window.scrollY > 16);
  window.addEventListener('scroll', reflectScroll, {passive: true});
  reflectScroll();
}

const heroMotion = document.querySelector('[data-hero-motion]');
if (heroMotion) {
  const hero = heroMotion.closest('.landing-hero');
  const enableMotion = () => {
    hero.classList.add('hero-motion');
    heroMotion.hidden = false;
  };
  const enableAfterLoad = () => {
    if ('requestIdleCallback' in window) {
      window.requestIdleCallback(enableMotion, {timeout: 1000});
    } else {
      window.setTimeout(enableMotion, 0);
    }
  };

  if (document.readyState === 'complete') {
    enableAfterLoad();
  } else {
    window.addEventListener('load', enableAfterLoad, {once: true});
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry]) => {
      hero.classList.toggle('hero-motion-offscreen', !entry.isIntersecting);
    });
    observer.observe(hero);
  }

  heroMotion.addEventListener('click', () => {
    const paused = hero.classList.toggle('hero-motion-paused');
    const label = paused ? 'Resume background animation' : 'Pause background animation';
    heroMotion.setAttribute('aria-label', label);
    heroMotion.title = label;
  });
}

const detailPanels = document.querySelectorAll('[data-detail-motion]');
if (detailPanels.length && 'IntersectionObserver' in window) {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(({isIntersecting, target}) => {
      if (!isIntersecting) return;
      observer.unobserve(target);
      if (reducedMotion.matches) return;

      target.classList.add('detail-motion-active');
      const elements = target.querySelectorAll('[data-detail-count]');
      if (!elements.length) return;
      const counters = [...elements].flatMap(element => {
        const final = element.textContent.trim();
        const match = final.match(/^([\d,]+(?:\.\d+)?)(.*)$/);
        if (!match) return [];

        const [, number, suffix] = match;
        const decimals = number.split('.')[1]?.length ?? 0;
        const format = new Intl.NumberFormat('en', {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals,
        });
        return [{element, final, value: Number(number.replaceAll(',', '')), suffix, format}];
      });

      const start = performance.now();
      const tick = now => {
        const progress = reducedMotion.matches ? 1 : Math.min(1, (now - start) / 750);
        const eased = 1 - (1 - progress) ** 3;
        counters.forEach(({element, final, value, suffix, format}) => {
          const displayed = progress === 1 ? final : format.format(value * eased) + suffix;
          if (element.textContent !== displayed) element.textContent = displayed;
        });
        if (progress < 1) window.requestAnimationFrame(tick);
      };
      window.requestAnimationFrame(tick);
    });
  }, {threshold: 0.4});
  detailPanels.forEach(panel => observer.observe(panel));
}

const contactService = document.getElementById('c-service');
document.querySelectorAll('[data-service-interest]').forEach(link => {
  link.addEventListener('click', event => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (contactService) contactService.value = link.dataset.serviceInterest;
  });
});

if (document.querySelector('.software-service-list')) {
  const openLinkedService = () => {
    const target = document.getElementById(window.location.hash.slice(1));
    if (target?.matches('details.software-service')) target.open = true;
  };
  window.addEventListener('hashchange', openLinkedService);
  openLinkedService();
}

const projectFilters = [...document.querySelectorAll('[data-project-filter]')];
const projectCards = [...document.querySelectorAll('[data-project-type]')];
const projectTrack = document.getElementById('portfolio-track');
const projectControls = document.querySelector('[data-project-controls]');

if (projectTrack && projectControls) {
  const previous = projectControls.querySelector('[data-project-step="-1"]');
  const next = projectControls.querySelector('[data-project-step="1"]');
  const motion = projectControls.querySelector('[data-project-motion]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let paused = false;
  let inView = false;
  let hovered = window.matchMedia('(hover: hover)').matches && projectTrack.matches(':hover');
  let touching = false;
  let touchTimeout;
  let frame = 0;
  let lastTime = 0;
  let position = 0;
  let end = 0;

  const updateEdges = () => {
    previous.disabled = projectTrack.scrollLeft < 2;
    next.disabled = end - projectTrack.scrollLeft < 2;
  };

  const animate = time => {
    if (lastTime) {
      position += Math.min(time - lastTime, 50) * .035;
      if (position > end) position = 0;
      projectTrack.scrollTo({left: position, behavior: 'instant'});
    }
    lastTime = time;
    frame = window.requestAnimationFrame(animate);
  };

  const refreshMotion = () => {
    const focus = document.activeElement;
    const keyboardOnTrack = projectTrack.contains(focus) && focus.matches(':focus-visible');
    const shouldMove = inView && end >= 2 && !paused && !hovered && !touching
      && !reducedMotion.matches && !document.hidden && !keyboardOnTrack
      && focus !== previous && focus !== next;

    if (shouldMove && !frame) {
      position = projectTrack.scrollLeft;
      lastTime = 0;
      frame = window.requestAnimationFrame(animate);
    } else if (!shouldMove && frame) {
      window.cancelAnimationFrame(frame);
      frame = 0;
    }
  };

  const updateControls = () => {
    end = projectTrack.scrollWidth - projectTrack.clientWidth;
    projectControls.hidden = end < 2;
    motion.hidden = reducedMotion.matches;
    updateEdges();
    refreshMotion();
  };

  const move = direction => {
    const cards = projectCards.filter(card => !card.hidden);
    const start = cards[0].offsetLeft;
    const stops = [...cards.map(card => Math.min(card.offsetLeft - start, end)), end];
    const current = projectTrack.scrollLeft;
    if (direction < 0) stops.reverse();
    const left = stops.find(stop => (stop - current) * direction > 2);
    if (left !== undefined) {
      projectTrack.scrollTo({left, behavior: reducedMotion.matches ? 'instant' : 'smooth'});
    }
  };

  projectTrack.classList.add('project-track-enhanced');
  document.querySelector('[data-project-filters]')?.removeAttribute('hidden');
  projectFilters.forEach(button => {
    button.addEventListener('click', () => {
      const filter = button.dataset.projectFilter;
      projectFilters.forEach(option => option.setAttribute('aria-pressed', String(option === button)));
      projectCards.forEach(card => {
        card.hidden = filter !== 'all' && card.dataset.projectType !== filter;
      });
      projectTrack.scrollTo({left: 0, behavior: 'instant'});
      position = 0;
      updateControls();
    });
  });

  previous.addEventListener('click', () => move(-1));
  next.addEventListener('click', () => move(1));
  motion.addEventListener('click', () => {
    paused = !paused;
    projectControls.classList.toggle('is-paused', paused);
    motion.setAttribute('aria-label', paused ? 'Resume project scrolling' : 'Pause project scrolling');
    refreshMotion();
  });

  projectTrack.addEventListener('pointerenter', event => {
    if (event.pointerType === 'touch') return;
    hovered = true;
    refreshMotion();
  });
  projectTrack.addEventListener('pointerleave', event => {
    if (event.pointerType === 'touch') return;
    hovered = false;
    refreshMotion();
  });
  projectTrack.addEventListener('touchstart', () => {
    window.clearTimeout(touchTimeout);
    touching = true;
    refreshMotion();
  }, {passive: true});
  const endTouch = () => {
    touchTimeout = window.setTimeout(() => {
      touching = false;
      refreshMotion();
    }, 900);
  };
  projectTrack.addEventListener('touchend', endTouch, {passive: true});
  projectTrack.addEventListener('touchcancel', endTouch, {passive: true});
  for (const element of [projectTrack, projectControls]) {
    element.addEventListener('focusin', refreshMotion);
    element.addEventListener('focusout', () => queueMicrotask(refreshMotion));
  }
  projectTrack.addEventListener('scroll', updateEdges, {passive: true});
  document.addEventListener('visibilitychange', refreshMotion);
  window.addEventListener('resize', updateControls);
  reducedMotion.addEventListener('change', updateControls);
  updateControls();

  if ('IntersectionObserver' in window) {
    const visibility = new IntersectionObserver(([entry]) => {
      inView = entry.isIntersecting;
      refreshMotion();
    }, {threshold: 0.15});
    visibility.observe(projectTrack);
  }
}

document.querySelectorAll('[data-project-gallery]').forEach(gallery => {
  const slides = [...gallery.querySelectorAll('[data-gallery-slide]')];
  const count = gallery.querySelector('[data-gallery-count]');
  let current = 0;

  gallery.querySelector('[data-gallery-controls]').hidden = false;
  gallery.querySelectorAll('[data-gallery-step]').forEach(button => {
    button.addEventListener('click', () => {
      slides[current].hidden = true;
      current = (current + Number(button.dataset.galleryStep) + slides.length) % slides.length;
      slides[current].hidden = false;
      count.value = `${current + 1} / ${slides.length}`;
    });
  });
});
/* ===== Step 1: scroll progress + reveal on scroll ===== */
const scrollBar = document.querySelector('[data-scroll-progress]');
if (scrollBar) {
  const updateProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    scrollBar.style.transform = `scaleX(${max > 0 ? Math.min(1, window.scrollY / max) : 0})`;
  };
  window.addEventListener('scroll', updateProgress, {passive: true});
  window.addEventListener('resize', updateProgress);
  updateProgress();
}

const revealMotionOk = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (revealMotionOk && 'IntersectionObserver' in window) {
  const groups = [
    ['.section-heading', null],
    ['.about-copy', 'left'],
    ['.work-grid > *', null],
    ['.service-card', null],
    ['.technology-item', null],
    ['.blog-grid > *', null],
    ['.contact-layout > *', null],
    ['.home-about-copy', 'left'],
    ['.home-about-media', 'right'],
    ['.home-service-card', null],
    ['.how-step', null],
    ['.faq-intro', 'left'],
    ['.faq-item', null],
    ['#team .content-card, #team article', null],
    ['#testimonials article, #testimonials blockquote', null],
  ];

  groups.forEach(([selector, direction]) => {
    document.querySelectorAll(selector).forEach((element, index) => {
      if (element.closest('#portfolio-track') || element.hasAttribute('data-reveal')) return;
      element.setAttribute('data-reveal', direction || '');
      element.style.setProperty('--reveal-delay', `${(index % 4) * 90}ms`);
    });
  });

  document.documentElement.classList.add('js-reveal');

  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-revealed');
      revealObserver.unobserve(entry.target);
      // after it has faded in, release the element so hover effects can move it freely
      window.setTimeout(() => entry.target.removeAttribute('data-reveal'), 1100);
    });
  }, {threshold: 0.12, rootMargin: '0px 0px -6% 0px'});

  document.querySelectorAll('[data-reveal]').forEach(element => revealObserver.observe(element));
}
const heroB = document.querySelector('[data-hero-b]');
if (heroB) {
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      heroB.classList.toggle('hero-b-paused', !entry.isIntersecting);
    }).observe(heroB);
  }

  const heroTilt = heroB.querySelector('[data-hero-tilt]');
  if (heroTilt
    && window.matchMedia('(hover: hover)').matches
    && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const scene = heroTilt.querySelector('.hb-scene');
    let targetX = 0, targetY = 0, currentX = 0, currentY = 0, frame = 0;

    const ease = () => {
      currentX += (targetX - currentX) * .04;
      currentY += (targetY - currentY) * .04;
      scene.style.setProperty('--px', currentX.toFixed(3));
      scene.style.setProperty('--py', currentY.toFixed(3));
      const moving = Math.abs(targetX - currentX) > .001 || Math.abs(targetY - currentY) > .001;
      frame = moving ? requestAnimationFrame(ease) : 0;
    };
    const start = () => { if (!frame) frame = requestAnimationFrame(ease); };

    heroB.addEventListener('pointermove', event => {
      const box = heroB.getBoundingClientRect();
      targetX = ((event.clientX - box.left) / box.width - .5) * 2;
      targetY = ((event.clientY - box.top) / box.height - .5) * 2;
      start();
    });
    heroB.addEventListener('pointerleave', () => { targetX = 0; targetY = 0; start(); });
  }
}