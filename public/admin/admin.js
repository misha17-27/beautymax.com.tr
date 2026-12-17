'use strict';
/* Small progressive enhancements for the admin panel (CSP: no inline scripts). */
document.addEventListener('DOMContentLoaded', function () {
  // Mobile sidebar
  var toggle = document.querySelector('[data-menu-toggle]');
  if (toggle) {
    toggle.addEventListener('click', function () {
      document.body.classList.toggle('nav-open');
    });
    document.addEventListener('click', function (e) {
      if (document.body.classList.contains('nav-open') && !e.target.closest('.sidebar') && !e.target.closest('[data-menu-toggle]')) {
        document.body.classList.remove('nav-open');
      }
    });
  }

  // Confirm destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Live preview for chosen images
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var box = document.getElementById(input.getAttribute('data-preview'));
      if (!box || !input.files || !input.files[0]) return;
      var img = box.querySelector('img') || document.createElement('img');
      img.alt = '';
      img.src = URL.createObjectURL(input.files[0]);
      box.classList.remove('empty');
      box.appendChild(img);
    });
  });

  // Auto-fill slug from the name on new products
  var name = document.querySelector('[data-slug-source]');
  var slug = document.querySelector('[data-slug-target]');
  if (name && slug && slug.value === '') {
    name.addEventListener('input', function () {
      if (slug.dataset.touched) return;
      slug.value = 'beautymax-' + name.value.toLowerCase()
        .replace(/ə/g, 'e').replace(/ı/g, 'i').replace(/ş/g, 's').replace(/ç/g, 'c').replace(/ğ/g, 'g').replace(/ö/g, 'o').replace(/ü/g, 'u')
        .replace(/\+/g, '-plus').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
    slug.addEventListener('input', function () { slug.dataset.touched = '1'; });
  }

  // Media library: click a path to copy it
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy');
      var done = function () {
        btn.classList.add('copied');
        var old = btn.textContent;
        btn.textContent = document.body.dataset.copied || 'Скопировано';
        setTimeout(function () { btn.textContent = old; btn.classList.remove('copied'); }, 1300);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done, function () { window.prompt(document.body.dataset.copyPrompt || 'Скопируйте путь:', text); });
      } else {
        window.prompt(document.body.dataset.copyPrompt || 'Скопируйте путь:', text);
      }
    });
  });

  // Site texts: filter the list while typing
  var search = document.querySelector('[data-texts-search]');
  if (search) {
    search.addEventListener('input', function () {
      var q = search.value.trim().toLowerCase();
      document.querySelectorAll('[data-text-row]').forEach(function (row) {
        var field = row.querySelector('input[type=text], textarea');
        var hay = (field ? field.value : '') + ' ' + row.textContent;
        row.hidden = q !== '' && hay.toLowerCase().indexOf(q) === -1;
      });
    });
    search.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
  }

  // Warn about unsaved changes
  var dirty = false;
  document.querySelectorAll('form[data-track-changes]').forEach(function (form) {
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
  });
  window.addEventListener('beforeunload', function (e) {
    if (dirty) { e.preventDefault(); e.returnValue = ''; }
  });
});
