/* AZLTK saytı: menyu, geri sayım, şəkil baxışı */
(function () {
  'use strict';
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* Mobil menyu */
  var hdr = document.querySelector('[data-hdr]');
  var burger = document.querySelector('[data-burger]');
  if (hdr && burger) {
    burger.addEventListener('click', function () {
      var open = hdr.classList.toggle('is-open');
      document.body.classList.toggle('nav-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  $$('[data-subtoggle]').forEach(function (b) {
    b.addEventListener('click', function () { b.parentNode.classList.toggle('is-sub-open'); });
  });

  /* Əsas hissənin fon şəkilləri növbə ilə dəyişir */
  $$('[data-hero-bg]').forEach(function (bg) {
    var imgs = $$('img', bg), cur = 0;
    if (imgs.length < 2) return;
    setInterval(function () {
      imgs[cur].classList.remove('is-active');
      cur = (cur + 1) % imgs.length;
      imgs[cur].classList.add('is-active');
    }, 6000);
  });

  /* Geri sayım */
  $$('[data-countdown]').forEach(function (cd) {
    var t = Date.parse(cd.getAttribute('data-countdown'));
    if (!t) return;
    var el = {}; ['d', 'h', 'm', 's'].forEach(function (k) { el[k] = cd.querySelector('[data-cd="' + k + '"]'); });
    var grid = cd.querySelector('.cd__grid'), done = cd.querySelector('.cd__done');
    var pad = function (n, l) { n = String(n); while (n.length < l) n = '0' + n; return n; };
    var timer;
    var tick = function () {
      var s = Math.floor((t - Date.now()) / 1000);
      if (s <= 0) {
        if (grid) grid.hidden = true;
        if (done) done.hidden = false;
        clearInterval(timer); return;
      }
      el.d.textContent = String(Math.floor(s / 86400));
      el.h.textContent = pad(Math.floor(s % 86400 / 3600), 2);
      el.m.textContent = pad(Math.floor(s % 3600 / 60), 2);
      el.s.textContent = pad(s % 60, 2);
    };
    tick(); timer = setInterval(tick, 1000);
  });

  /* Şəkil baxışı (posterlər) */
  var lb = document.querySelector('[data-lb]');
  var items = $$('[data-lb-src]');
  if (lb && items.length) {
    var img = lb.querySelector('[data-lb-img]'), cur = 0;
    var show = function (i) {
      cur = (i + items.length) % items.length;
      img.src = items[cur].getAttribute('data-lb-src');
      img.alt = (items[cur].querySelector('img') || {}).alt || '';
    };
    var close = function () { lb.hidden = true; document.body.classList.remove('lb-open'); };
    items.forEach(function (b, i) {
      b.addEventListener('click', function () { show(i); lb.hidden = false; document.body.classList.add('lb-open'); });
    });
    lb.querySelector('[data-lb-close]').addEventListener('click', close);
    lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(cur - 1); });
    lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(cur + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(cur - 1);
      if (e.key === 'ArrowRight') show(cur + 1);
    });
    var x0 = null;
    lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1));
      x0 = null;
    });
  }
})();
