/* AZLTK saytı: menyu, slayder, geri sayım, məzmun qutusu */
(function () {
  'use strict';
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* Mobil menyu */
  var burger = document.querySelector('[data-burger]');
  if (burger) {
    burger.addEventListener('click', function () {
      var nav = burger.closest('.nav');
      var open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  $$('[data-subtoggle]').forEach(function (b) {
    b.addEventListener('click', function () { b.parentNode.classList.toggle('is-sub-open'); });
  });

  /* Menyu yapışanda kölgə */
  var nav = document.querySelector('[data-nav]');
  if (nav) {
    var onScroll = function () { nav.classList.toggle('is-stuck', nav.getBoundingClientRect().top <= 0 && window.scrollY > 0); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  /* Slayder */
  $$('[data-slider]').forEach(function (sl) {
    var items = $$('.slider__item', sl), dots = $$('[data-dot]', sl), cur = 0, timer;
    if (items.length < 2) return;
    var go = function (i) {
      items[cur].classList.remove('is-active'); if (dots[cur]) dots[cur].classList.remove('is-active');
      cur = (i + items.length) % items.length;
      items[cur].classList.add('is-active'); if (dots[cur]) dots[cur].classList.add('is-active');
    };
    var play = function () { clearInterval(timer); timer = setInterval(function () { go(cur + 1); }, 5000); };
    dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.getAttribute('data-dot')); play(); }); });
    var x0 = null;
    sl.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    sl.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) { go(cur + (dx < 0 ? 1 : -1)); play(); }
      x0 = null;
    });
    sl.addEventListener('mouseenter', function () { clearInterval(timer); });
    sl.addEventListener('mouseleave', play);
    play();
  });

  /* Geri sayım */
  $$('[data-countdown]').forEach(function (cd) {
    var t = Date.parse(cd.getAttribute('data-countdown'));
    if (!t) return;
    var el = {}; ['d', 'h', 'm', 's'].forEach(function (k) { el[k] = cd.querySelector('[data-cd="' + k + '"]'); });
    var pad = function (n, l) { n = String(n); while (n.length < l) n = '0' + n; return n; };
    var tick = function () {
      var s = Math.max(0, Math.floor((t - Date.now()) / 1000));
      el.d.textContent = pad(Math.floor(s / 86400), 3);
      el.h.textContent = pad(Math.floor(s % 86400 / 3600), 2);
      el.m.textContent = pad(Math.floor(s % 3600 / 60), 2);
      el.s.textContent = pad(s % 60, 2);
    };
    tick(); setInterval(tick, 1000);
  });

  /* Məzmun qutusunu yığ / aç */
  $$('[data-box-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var box = b.closest('[data-box]');
      var c = box.classList.toggle('is-collapsed');
      b.setAttribute('aria-expanded', c ? 'false' : 'true');
    });
  });
})();
