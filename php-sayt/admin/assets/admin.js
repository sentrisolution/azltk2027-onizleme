/* Admin panel skriptləri */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var A = window.ADMIN || {};

  /* Təsdiq dialoqları */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-confirm]');
    if (b && !confirm(b.getAttribute('data-confirm'))) { e.preventDefault(); e.stopPropagation(); }
    var bb = e.target.closest('[data-confirm-bulk]');
    if (bb) {
      var sel = bb.form.querySelector('select[name="bulk"]');
      if (sel && sel.value === 'delete' && !confirm('Seçilən qeydlər silinsin?')) e.preventDefault();
    }
  }, true);

  /* Hamısını seç */
  $$('.js-check-all').forEach(function (c) {
    c.addEventListener('change', function () {
      $$('input[name="ids[]"]', c.closest('form')).forEach(function (x) { x.checked = c.checked; });
    });
  });

  /* Dil tabları */
  var setLang = function (l) {
    $$('[data-lang-tab]').forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-lang-tab') === l); });
    document.body.classList.toggle('show-all-langs', l === 'all');
    $$('.fld[data-lang]').forEach(function (f) { f.classList.toggle('is-lang-visible', f.getAttribute('data-lang') === l); });
    try { localStorage.setItem('adminLang', l); } catch (e) {}
  };
  if ($('[data-lang-tab]')) {
    var saved = 'az';
    try { saved = localStorage.getItem('adminLang') || 'az'; } catch (e) {}
    setLang(saved);
    $$('[data-lang-tab]').forEach(function (b) { b.addEventListener('click', function () { setLang(b.getAttribute('data-lang-tab')); }); });
  }

  /* Parametr tabları */
  var tabs = $$('[data-tab]');
  if (tabs.length) {
    var showTab = function (t) {
      tabs.forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-tab') === t); });
      $$('[data-pane]').forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-pane') === t); });
      var h = $('#settingsTab'); if (h) h.value = t;
    };
    tabs.forEach(function (b) { b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); history.replaceState(null, '', '#' + b.getAttribute('data-tab')); }); });
    var hash = location.hash.slice(1);
    if (hash && $('[data-tab="' + hash + '"]')) showTab(hash);
  }

  /* Slug avtomatik */
  var slugify = function (s) {
    var map = { 'ə': 'e', 'ı': 'i', 'İ': 'i', 'ş': 's', 'ç': 'c', 'ğ': 'g', 'ö': 'o', 'ü': 'u', 'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'е': 'e', 'ё': 'e', 'ж': 'zh', 'з': 'z', 'и': 'i', 'й': 'y', 'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o', 'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u', 'ф': 'f', 'х': 'kh', 'ц': 'ts', 'ч': 'ch', 'ш': 'sh', 'щ': 'sch', 'ъ': '', 'ы': 'y', 'ь': '', 'э': 'e', 'ю': 'yu', 'я': 'ya' };
    return s.toLowerCase().split('').map(function (c) { return map[c] !== undefined ? map[c] : c; }).join('').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
  };
  $$('.js-slug').forEach(function (inp) {
    var src = document.getElementById(inp.getAttribute('data-from'));
    if (!src) return;
    var touched = inp.value !== '';
    inp.addEventListener('input', function () { touched = inp.value !== ''; inp.value = slugify(inp.value).replace(/-$/, '') + (inp.value.slice(-1) === '-' ? '-' : ''); });
    src.addEventListener('input', function () { if (!touched) inp.value = slugify(src.value); });
  });

  /* İkon seçici */
  $$('.icon-pick').forEach(function (w) {
    var h = $('input', w);
    $$('button', w).forEach(function (b) {
      b.addEventListener('click', function () {
        $$('button', w).forEach(function (x) { x.classList.remove('is-active'); });
        b.classList.add('is-active'); h.value = b.getAttribute('data-icon');
      });
    });
  });

  /* Link seçici */
  $$('.js-link-select').forEach(function (s) {
    var inp = document.getElementById(s.getAttribute('data-target'));
    s.addEventListener('change', function () {
      if (s.value) { inp.value = s.value; inp.readOnly = true; }
      else { if (inp.value.charAt(0) === '@') inp.value = ''; inp.readOnly = false; inp.focus(); }
    });
  });

  /* Şəkil / fayl sahələri */
  $$('.upl').forEach(function (w) {
    var path = $('.upl__path', w), prev = $('.upl__prev', w), file = $('input[type=file]', w), isImg = w.getAttribute('data-type') === 'image';
    var render = function (src, local) {
      if (!src) { prev.innerHTML = '<span class="ph"></span>'; return; }
      if (isImg || /\.(jpe?g|png|gif|webp|svg)$/i.test(src)) prev.innerHTML = '<img src="' + src + '" alt="">';
      else prev.innerHTML = '<a href="' + src + '" target="_blank">' + src.split('/').pop() + '</a>';
    };
    var url = function (p) { return /^(https?:)?\/\//.test(p) ? p : A.base + '/' + p.replace(/^\//, ''); };
    file.addEventListener('change', function () {
      if (!file.files[0]) return;
      if (/^image\//.test(file.files[0].type)) render(URL.createObjectURL(file.files[0]));
      else prev.innerHTML = '<span class="ph">' + file.files[0].name + '</span>';
      path.value = '';
      path.placeholder = 'Yadda saxladıqda yüklənəcək: ' + file.files[0].name;
    });
    path.addEventListener('change', function () { render(path.value ? url(path.value) : ''); });
    $('.js-upl-clear', w).addEventListener('click', function () { path.value = ''; file.value = ''; render(''); });
    $('.js-media-pick', w).addEventListener('click', function () {
      openMedia(isImg ? 'image' : '', function (m) { path.value = m.path; file.value = ''; render(m.url); });
    });
  });

  /* Media seçici */
  var modal = $('#mediaModal'), grid = $('#mediaGrid'), search = $('#mediaSearch'), pickCb = null, pickType = '';
  var loadMedia = function () {
    fetch(A.media + '&type=' + pickType + '&q=' + encodeURIComponent(search.value), { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (rows) {
        grid.innerHTML = rows.length ? '' : '<p class="muted">Fayl tapılmadı.</p>';
        rows.forEach(function (m) {
          var b = document.createElement('button'); b.type = 'button'; b.title = m.path;
          b.innerHTML = /\.(jpe?g|png|gif|webp|svg)$/i.test(m.path) ? '<img src="' + m.url + '" loading="lazy" alt="">' : '<span>' + m.name + '</span>';
          b.addEventListener('click', function () { if (pickCb) pickCb(m); modal.close(); });
          grid.appendChild(b);
        });
      });
  };
  var openMedia = function (type, cb) { pickCb = cb; pickType = type; search.value = ''; modal.showModal(); loadMedia(); };
  if (search) { var tmo; search.addEventListener('input', function () { clearTimeout(tmo); tmo = setTimeout(loadMedia, 250); }); }

  /* Kopyala */
  $$('.js-copy').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = b.getAttribute('data-copy');
      (navigator.clipboard ? navigator.clipboard.writeText(v) : Promise.reject()).then(function () { b.title = 'Kopyalandı!'; }, function () { prompt('Yol:', v); });
    });
  });

  /* Tərcümə filtri */
  var trf = $('#trFilter');
  if (trf) trf.addEventListener('input', function () {
    var q = trf.value.toLowerCase();
    $$('#trTable tbody tr:not(.tr-group)').forEach(function (tr) {
      var txt = tr.textContent.toLowerCase() + $$('textarea', tr).map(function (t) { return t.value.toLowerCase(); }).join(' ');
      tr.style.display = txt.indexOf(q) > -1 ? '' : 'none';
    });
  });

  /* HTML redaktor (Jodit) */
  if (window.Jodit) {
    $$('textarea.js-editor').forEach(function (ta) {
      var mini = ta.classList.contains('js-editor-mini');
      Jodit.make(ta, {
        language: 'en',
        height: mini ? 220 : 460,
        minHeight: 160,
        toolbarAdaptive: true,
        askBeforePasteHTML: false,
        askBeforePasteFromWord: false,
        defaultActionOnPaste: 'insert_clear_html',
        cleanHTML: { fillEmptyParagraph: false },
        buttons: mini
          ? ['bold', 'italic', 'underline', '|', 'ul', 'ol', '|', 'link', '|', 'undo', 'redo']
          : ['source', '|', 'paragraph', 'bold', 'italic', 'underline', 'strikethrough', '|', 'ul', 'ol', 'outdent', 'indent', '|', 'left', 'center', 'right', '|', 'link', 'image', 'video', 'table', 'hr', 'quote', '|', 'eraser', 'undo', 'redo', 'fullsize'],
        uploader: {
          url: A.upload,
          format: 'json',
          filesVariableName: function () { return 'file'; },
          prepareData: function (fd) { fd.append('_csrf', A.csrf); return fd; },
          isSuccess: function (r) { return r.success; },
          getMessage: function (r) { return r.message || ''; },
          process: function (r) { return { files: r.url ? [r.url] : [], path: '', baseurl: '', error: r.success ? 0 : 1, msg: r.message || '', isImages: [!!r.isImage] }; }
        },
        controls: { paragraph: { list: { p: 'Paraqraf', h2: 'Başlıq 2', h3: 'Başlıq 3', h4: 'Başlıq 4', blockquote: 'Sitat' } } }
      });
    });
  }

  /* Saxlanılmamış dəyişiklik xəbərdarlığı */
  var ef = $('#editForm');
  if (ef) {
    var dirty = false;
    ef.addEventListener('input', function () { dirty = true; });
    ef.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  }
})();
