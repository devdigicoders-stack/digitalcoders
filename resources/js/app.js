import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  // Mobile Header Navigation Menu Toggle
  const menuBtn = document.getElementById('mobile-menu-btn');
  const mobileNav = document.getElementById('mobile-nav');

  if (menuBtn && mobileNav) {
    menuBtn.addEventListener('click', () => {
      const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
      menuBtn.setAttribute('aria-expanded', !isExpanded);
      mobileNav.classList.toggle('hidden');
    });

    // Close menu when clicking backdrop/outside or pressing Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !mobileNav.classList.contains('hidden')) {
        menuBtn.setAttribute('aria-expanded', 'false');
        mobileNav.classList.add('hidden');
        menuBtn.focus();
      }
    });
  }

  // Header Scroll Observer for Pill shadow enhancement
  const headerPill = document.querySelector('#site-header > div');
  if (headerPill) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 20) {
        headerPill.classList.add('shadow-xl');
      } else {
        headerPill.classList.remove('shadow-xl');
      }
    });
  }

  // Accessible FAQ Accordion Toggle
  const accordionButtons = document.querySelectorAll('.faq-accordion-btn');
  accordionButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const accordionItem = btn.closest('.accordion-item');
      const isExpanded = btn.getAttribute('aria-expanded') === 'true';

      // Close all other accordion items for clean accordion UX
      document.querySelectorAll('.accordion-item').forEach((item) => {
        if (item !== accordionItem) {
          item.classList.remove('active');
          const otherBtn = item.querySelector('.faq-accordion-btn');
          if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        }
      });

      // Toggle current item
      btn.setAttribute('aria-expanded', !isExpanded);
      accordionItem.classList.toggle('active', !isExpanded);
    });
  });

  // Smooth Scroll Reveal Animations via IntersectionObserver
  const revealElements = document.querySelectorAll('.reveal-on-scroll');
  if ('IntersectionObserver' in window && revealElements.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -50px 0px' }
    );

    revealElements.forEach((el) => observer.observe(el));
  } else {
    // Fallback if IntersectionObserver is unsupported
    revealElements.forEach((el) => el.classList.add('is-visible'));
  }
});
