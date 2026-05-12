(function () {
  'use strict';

  var footerYear = document.getElementById('footer-year');
  if (footerYear) {
    footerYear.textContent = String(new Date().getFullYear());
  }

  var params = new URLSearchParams(window.location.search);
  var contactState = params.get('contact');
  if (contactState === 'ok' || contactState === 'err' || contactState === 'config') {
    var mount = document.getElementById('contact-flash-mount');
    if (mount) {
      var text =
        contactState === 'ok'
          ? 'Teşekkürler! Mesajınız alındı. En kısa sürede dönüş yapacağım.'
          : contactState === 'config'
            ? 'İletişim sunucusu yapılandırılmamış (WEB3FORMS_ACCESS_KEY). Vercel ortam değişkenini ekleyin veya bariscandasci1@gmail.com ile yazın.'
            : 'Gönderim tamamlanamadı. Lütfen bilgileri kontrol edip tekrar deneyin veya doğrudan e-posta ile ulaşın.';
      var typeClass = contactState === 'ok' ? 'alert-success' : 'alert-error';
      var div = document.createElement('div');
      div.className = 'alert ' + typeClass;
      div.setAttribute('role', 'status');
      div.textContent = text;
      mount.appendChild(div);
    }
    params.delete('contact');
    var hash = window.location.hash || '';
    var qs = params.toString();
    var clean = window.location.pathname + (qs ? '?' + qs : '') + hash;
    window.history.replaceState(null, '', clean);
  }

  var navToggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.nav');
  var navLinks = document.querySelectorAll('.nav-list a');

  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    navLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.matchMedia('(max-width: 640px)').matches) {
          nav.classList.remove('is-open');
          navToggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduced && 'IntersectionObserver' in window) {
    var els = document.querySelectorAll('.fade-in');
    var obs = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add('is-visible');
            obs.unobserve(e.target);
          }
        });
      },
      { rootMargin: '0px 0px -40px 0px', threshold: 0.12 }
    );
    els.forEach(function (el) {
      obs.observe(el);
    });
  } else {
    document.querySelectorAll('.fade-in').forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  var contactForm = document.querySelector(
    'form.form-grid[action*="/api/contact"], form.form-grid[action*="contact.php"]'
  );
  if (contactForm) {
    contactForm.addEventListener('submit', function () {
      var submitBtn = contactForm.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Gönderiliyor…';
      }
    });
  }
})();
