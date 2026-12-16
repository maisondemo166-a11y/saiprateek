
import '../css/app.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const pageMotionDisabled = document.body.dataset.motion === 'off';

const blurStaggerElements = document.querySelectorAll('[data-animation="blur-stagger"]');

blurStaggerElements.forEach((element) => {
  let wordIndex = 0;

  [...element.childNodes].forEach((node) => {
    if (node.nodeType !== Node.TEXT_NODE || !node.textContent.trim()) return;

    const fragment = document.createDocumentFragment();
    const parts = node.textContent.split(/(\s+)/);

    parts.forEach((part) => {
      if (!part) return;
      if (/^\s+$/.test(part)) {
        fragment.append(document.createTextNode(part));
        return;
      }

      const word = document.createElement('span');
      word.className = 'blur-stagger-word';
      word.style.setProperty('--word-index', wordIndex);
      word.textContent = part;
      fragment.append(word);
      wordIndex += 1;
    });

    node.replaceWith(fragment);
  });

  requestAnimationFrame(() => element.classList.add('is-stagger-ready'));
});

const counters = document.querySelectorAll('[data-counter]');

const runCounter = (counter) => {
  if (counter.dataset.counterStarted === 'true') return;

  counter.dataset.counterStarted = 'true';
  const target = Number(counter.dataset.counter || 0);
  const suffix = counter.dataset.counterSuffix || '';

  if (reduceMotion.matches) {
    counter.textContent = `${target}${suffix}`;
    return;
  }

  const duration = 3200;
  const start = performance.now();

  const update = (now) => {
    const progress = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    counter.textContent = `${Math.round(target * eased)}${suffix}`;

    if (progress < 1) requestAnimationFrame(update);
  };

  counter.textContent = `0${suffix}`;
  requestAnimationFrame(update);
};

if ('IntersectionObserver' in window && !reduceMotion.matches) {
  const counterObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      runCounter(entry.target);
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.65 });

  counters.forEach((counter) => counterObserver.observe(counter));
} else {
  counters.forEach(runCounter);
}

if (!pageMotionDisabled) {
  document.querySelectorAll(
    'main article, #projects img, [data-project-gallery] img, #testimonials [data-testimonial-slider] > div',
  ).forEach((element) => {
    if (!element.closest('[data-horizontal-scroll]') && !element.closest('#services-grid') && !element.closest('#testimonials')) {
      element.setAttribute('data-animation', 'flip');
    }
  });

  document.querySelectorAll('main a, main button').forEach((element) => element.classList.add('motion-button'));
}

const aboutScroll = document.querySelector('[data-horizontal-scroll]');

if (aboutScroll) {
  const track = aboutScroll.querySelector('[data-about-track]');
  const cards = [...aboutScroll.querySelectorAll('.about-stat-card')];

  cards.forEach((card) => {
    card.addEventListener('click', () => {
      const isPreviewed = card.classList.contains('is-previewed');
      cards.forEach((item) => item.classList.remove('is-previewed'));
      card.classList.toggle('is-previewed', !isPreviewed);
    });
  });

  const gsapMedia = gsap.matchMedia();

  gsapMedia.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
    const getScrollDistance = () => Math.max(0, track.scrollWidth - window.innerWidth);

    const horizontalTimeline = gsap.timeline({
      scrollTrigger: {
        trigger: aboutScroll,
        start: 'top top',
        end: () => `+=${Math.max(window.innerHeight, getScrollDistance() * 1.55)}`,
        pin: true,
        scrub: 1.1,
        anticipatePin: 1,
        invalidateOnRefresh: true,
        snap: cards.length > 0 ? {
          snapTo: [0, 0.29, 0.59, 0.88, 1],
          duration: { min: 0.25, max: 0.7 },
          delay: 0.08,
          ease: 'power1.inOut',
        } : false,
      },
    });

    horizontalTimeline
      .to(track, {
        x: () => -getScrollDistance(),
        duration: 0.88,
        ease: 'none',
      })
      .to({}, { duration: 0.12 });

    return () => {
      horizontalTimeline.scrollTrigger?.kill();
      horizontalTimeline.kill();
    };
  });

  window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
}

const setupHorizontalSlider = (sliderSelector, previousSelector, nextSelector) => {
  const slider = document.querySelector(sliderSelector);
  const previous = document.querySelector(previousSelector);
  const next = document.querySelector(nextSelector);

  if (!slider || !previous || !next) return;

  const getVisibleCard = () => [...slider.children].find((card) => getComputedStyle(card).display !== 'none');

  const updateControls = () => {
    const maximumScroll = Math.max(0, slider.scrollWidth - slider.clientWidth);
    previous.disabled = slider.scrollLeft <= 1;
    next.disabled = slider.scrollLeft >= maximumScroll - 1;
  };

  const scroll = (direction) => {
    const firstCard = getVisibleCard();
    const gap = Number.parseFloat(getComputedStyle(slider).columnGap) || 0;
    const distance = (firstCard?.getBoundingClientRect().width || slider.clientWidth) + gap;

    slider.scrollBy({
      left: direction * distance,
      behavior: reduceMotion.matches || pageMotionDisabled ? 'auto' : 'smooth',
    });
  };

  previous.addEventListener('click', () => scroll(-1));
  next.addEventListener('click', () => scroll(1));
  slider.addEventListener('scroll', updateControls, { passive: true });
  window.addEventListener('resize', updateControls);
  updateControls();
};

setupHorizontalSlider('[data-testimonial-slider]', '[data-testimonial-prev]', '[data-testimonial-next]');
setupHorizontalSlider('[data-team-slider]', '[data-team-prev]', '[data-team-next]');

const projectGallery = document.querySelector('[data-project-gallery]');

if (projectGallery) {
  const tabs = [...projectGallery.querySelectorAll('[data-gallery-tab]')];
  const panels = [...projectGallery.querySelectorAll('[data-gallery-panel]')];

  const selectProject = (selectedTab, moveFocus = false) => {
    tabs.forEach((tab) => {
      const isSelected = tab === selectedTab;

      tab.setAttribute('aria-selected', String(isSelected));
      tab.tabIndex = isSelected ? 0 : -1;
    });

    panels.forEach((panel) => {
      panel.hidden = panel.id !== selectedTab.getAttribute('aria-controls');
    });

    if (moveFocus) selectedTab.focus();
  };

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => selectProject(tab));
    tab.addEventListener('keydown', (event) => {
      if (!['ArrowDown', 'ArrowUp', 'ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(event.key)) return;

      event.preventDefault();
      let nextIndex = index;
      if (event.key === 'Home') nextIndex = 0;
      if (event.key === 'End') nextIndex = tabs.length - 1;
      if (event.key === 'ArrowDown' || event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
      if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
      selectProject(tabs[nextIndex], true);
    });
  });

  const lightbox = document.querySelector('[data-gallery-lightbox]');

  if (lightbox) {
    const lightboxImage = lightbox.querySelector('[data-gallery-lightbox-image]');
    const lightboxProject = lightbox.querySelector('[data-gallery-lightbox-project]');
    const lightboxCaption = lightbox.querySelector('[data-gallery-lightbox-caption]');
    const lightboxCounter = lightbox.querySelector('[data-gallery-lightbox-counter]');
    const closeButton = lightbox.querySelector('[data-gallery-lightbox-close]');
    const previousButton = lightbox.querySelector('[data-gallery-lightbox-prev]');
    const nextButton = lightbox.querySelector('[data-gallery-lightbox-next]');
    let activeImages = [];
    let activeImageIndex = 0;
    let previouslyFocusedElement = null;

    const showLightboxImage = (index) => {
      if (!activeImages.length) return;

      activeImageIndex = (index + activeImages.length) % activeImages.length;
      const trigger = activeImages[activeImageIndex];
      const hasMultipleImages = activeImages.length > 1;

      lightboxImage.src = trigger.dataset.gallerySrc || '';
      lightboxImage.alt = trigger.dataset.galleryAlt || '';
      lightboxProject.textContent = trigger.dataset.galleryProject || '';
      lightboxCaption.textContent = trigger.dataset.galleryAlt || '';
      lightboxCounter.textContent = `${activeImageIndex + 1} / ${activeImages.length}`;
      previousButton.disabled = !hasMultipleImages;
      nextButton.disabled = !hasMultipleImages;
    };

    projectGallery.querySelectorAll('[data-gallery-image]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        const panel = trigger.closest('[data-gallery-panel]');
        activeImages = [...panel.querySelectorAll('[data-gallery-image]')];
        previouslyFocusedElement = trigger;
        showLightboxImage(activeImages.indexOf(trigger));
        document.documentElement.classList.add('gallery-lightbox-open');
        lightbox.showModal();
        closeButton.focus();
      });
    });

    previousButton.addEventListener('click', () => showLightboxImage(activeImageIndex - 1));
    nextButton.addEventListener('click', () => showLightboxImage(activeImageIndex + 1));
    closeButton.addEventListener('click', () => lightbox.close());

    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) lightbox.close();
    });

    lightbox.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        showLightboxImage(activeImageIndex - 1);
      }

      if (event.key === 'ArrowRight') {
        event.preventDefault();
        showLightboxImage(activeImageIndex + 1);
      }
    });

    lightbox.addEventListener('close', () => {
      document.documentElement.classList.remove('gallery-lightbox-open');
      lightboxImage.src = '';
      previouslyFocusedElement?.focus();
    });
  }

}

const parallaxSections = [...document.querySelectorAll('[data-parallax-section]')];

if (parallaxSections.length && !reduceMotion.matches && !pageMotionDisabled) {
  let parallaxFrame = null;

  const updateParallaxBackgrounds = () => {
    parallaxFrame = null;

    parallaxSections.forEach((section) => {
      const background = section.querySelector('[data-parallax-background]');
      if (!background) return;

      const bounds = section.getBoundingClientRect();
      if (bounds.bottom < 0 || bounds.top > window.innerHeight) return;

      const sectionCenter = bounds.top + (bounds.height / 2);
      const viewportCenter = window.innerHeight / 2;
      const offset = Math.max(-72, Math.min(72, (viewportCenter - sectionCenter) * 0.16));
      background.style.transform = `translate3d(0, ${offset}px, 0) scale(1.08)`;
    });
  };

  const requestParallaxUpdate = () => {
    if (parallaxFrame !== null) return;
    parallaxFrame = window.requestAnimationFrame(updateParallaxBackgrounds);
  };

  window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
  window.addEventListener('resize', requestParallaxUpdate);
  requestParallaxUpdate();
}

const revealElements = pageMotionDisabled
  ? []
  : [...document.querySelectorAll('main > section:not(#home-banner), main article')]
    .filter((element) => !element.closest('[data-horizontal-scroll]') && !element.closest('#testimonials') && !element.matches('[data-parallax-section]'));

if (reduceMotion.matches || !('IntersectionObserver' in window)) {
  revealElements.forEach((element) => element.classList.add('is-revealed'));
} else {
  document.documentElement.classList.add('has-reveal-animations');

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      entry.target.classList.add('is-revealed');
      observer.unobserve(entry.target);
    });
  }, {
    rootMargin: '0px 0px -8% 0px',
    threshold: 0.08,
  });

  revealElements.forEach((element, index) => {
    element.classList.add('reveal-on-scroll');
    element.style.setProperty('--reveal-delay', `${(index % 3) * 70}ms`);
    revealObserver.observe(element);
  });
}

const backToTop = document.querySelector('[data-back-to-top]');

if (backToTop) {
  const updateBackToTop = () => {
    const isVisible = window.scrollY > 400;
    backToTop.classList.toggle('is-visible', isVisible);
    backToTop.setAttribute('aria-hidden', String(!isVisible));
    backToTop.tabIndex = isVisible ? 0 : -1;
  };

  backToTop.addEventListener('click', (event) => {
    event.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: reduceMotion.matches || pageMotionDisabled ? 'auto' : 'smooth',
    });
  });

  window.addEventListener('scroll', updateBackToTop, { passive: true });
  updateBackToTop();
}

const enquiryDialog = document.querySelector('[data-enquiry-dialog]');
const enquiryOpen = document.querySelector('[data-enquiry-open]');
const enquiryClose = document.querySelector('[data-enquiry-close]');
const enquiryForm = document.querySelector('[data-enquiry-form]');
const enquiryStatus = document.querySelector('[data-enquiry-status]');

if (enquiryDialog && enquiryOpen && enquiryClose && enquiryForm) {
  let previouslyFocusedElement = null;

  const closeEnquiry = () => {
    enquiryDialog.close();
  };

  enquiryOpen.addEventListener('click', () => {
    previouslyFocusedElement = document.activeElement;
    enquiryDialog.showModal();
  });

  enquiryClose.addEventListener('click', closeEnquiry);
  enquiryDialog.addEventListener('close', () => previouslyFocusedElement?.focus());
  enquiryDialog.addEventListener('click', (event) => {
    if (event.target === enquiryDialog) closeEnquiry();
  });

  enquiryForm.addEventListener('submit', (event) => {
    event.preventDefault();

    const formData = new FormData(enquiryForm);
    const name = String(formData.get('full_name') || '');
    const phone = String(formData.get('phone') || '');
    const email = String(formData.get('email') || '');
    const service = String(formData.get('service') || '');
    const message = String(formData.get('message') || '');
    const subject = `Construction enquiry from ${name}`;
    const body = [
      `Name: ${name}`,
      `Phone: ${phone}`,
      `Email: ${email}`,
      `Service: ${service}`,
      '',
      'Project details:',
      message || 'Not provided',
    ].join('\n');

    window.location.href = `mailto:saiprateekconstructions@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;

    if (enquiryStatus) {
      enquiryStatus.textContent = 'Your email app has been opened with the enquiry details.';
      enquiryStatus.classList.remove('hidden');
    }
  });
}

const contactForm = document.querySelector('[data-contact-form]');

if (contactForm) {
  const submitButton = contactForm.querySelector('[data-contact-submit]');
  const status = contactForm.querySelector('[data-contact-status]');

  contactForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (!contactForm.reportValidity()) return;

    submitButton.disabled = true;
    submitButton.textContent = 'Sending…';
    status.className = 'mt-4 rounded-lg bg-slate-100 px-4 py-3 text-center text-base font-semibold text-slate-700';
    status.textContent = 'Sending your enquiry…';

    try {
      const response = await fetch(contactForm.action, {
        method: 'POST',
        body: new FormData(contactForm),
        headers: { Accept: 'application/json' },
      });
      const result = await response.json();

      status.className = response.ok
        ? 'mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-center text-base font-semibold text-emerald-800'
        : 'mt-4 rounded-lg bg-red-50 px-4 py-3 text-center text-base font-semibold text-red-800';
      status.textContent = result.message || 'Unable to send your enquiry.';

      if (response.ok) contactForm.reset();
    } catch (error) {
      status.className = 'mt-4 rounded-lg bg-red-50 px-4 py-3 text-center text-base font-semibold text-red-800';
      status.textContent = 'We could not send your enquiry. Please call +91 80797 77555.';
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = 'Send Message';
    }
  });
}
