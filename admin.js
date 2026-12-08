/*
 * admin.js — Interaksi halaman Dashboard Admin SportaSpace.
 * Digunakan pada dashboard, halaman kategori, dan halaman transaksi.
 * Tidak membutuhkan library JavaScript tambahan.
 */
(function () {
  'use strict';

  document.documentElement.classList.add('js-enabled');

  const sidebar = document.querySelector('.admin-sidebar');
  const topbar = document.querySelector('.admin-topbar');
  const mobileQuery = window.matchMedia('(max-width: 720px)');

  // Membuat tombol menu dan lapisan latar secara otomatis.
  // Dengan cara ini seluruh halaman admin memakai satu pola navigasi.
  if (sidebar && topbar) {
    if (!sidebar.id) {
      sidebar.id = 'adminSidebar';
    }

    let menuButton = topbar.querySelector('.admin-mobile-menu');
    if (!menuButton) {
      menuButton = document.createElement('button');
      menuButton.type = 'button';
      menuButton.className = 'admin-mobile-menu';
      menuButton.setAttribute('aria-label', 'Buka menu navigasi');
      menuButton.setAttribute('aria-controls', sidebar.id);
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.innerHTML = '<span aria-hidden="true">☰</span>';
      topbar.insertBefore(menuButton, topbar.firstChild);
    }

    let backdrop = document.querySelector('.admin-sidebar-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('button');
      backdrop.type = 'button';
      backdrop.className = 'admin-sidebar-backdrop';
      backdrop.setAttribute('aria-label', 'Tutup menu navigasi');
      backdrop.hidden = true;
      document.body.appendChild(backdrop);
    }

    function bukaMenu() {
      if (!mobileQuery.matches) return;
      sidebar.classList.add('open');
      backdrop.hidden = false;
      document.body.classList.add('admin-menu-open');
      menuButton.setAttribute('aria-expanded', 'true');
      menuButton.setAttribute('aria-label', 'Tutup menu navigasi');
    }

    function tutupMenu() {
      sidebar.classList.remove('open');
      backdrop.hidden = true;
      document.body.classList.remove('admin-menu-open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.setAttribute('aria-label', 'Buka menu navigasi');
    }

    menuButton.addEventListener('click', function () {
      if (sidebar.classList.contains('open')) {
        tutupMenu();
      } else {
        bukaMenu();
      }
    });

    backdrop.addEventListener('click', tutupMenu);

    sidebar.addEventListener('click', function (event) {
      const menuLink = event.target.closest('.side-link, .back-site');
      if (menuLink && mobileQuery.matches) {
        tutupMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && sidebar.classList.contains('open')) {
        tutupMenu();
        menuButton.focus();
      }
    });

    function handleBreakpointChange(event) {
      if (!event.matches) {
        tutupMenu();
      }
    }

    if (typeof mobileQuery.addEventListener === 'function') {
      mobileQuery.addEventListener('change', handleBreakpointChange);
    } else if (typeof mobileQuery.addListener === 'function') {
      mobileQuery.addListener(handleBreakpointChange);
    }
  }

  // Mengirim form filter ketika pilihan status transaksi berubah.
  document.addEventListener('change', function (event) {
    const control = event.target;
    if (!control.matches('[data-auto-submit]')) return;

    const form = control.form;
    if (!form) return;

    if (typeof form.requestSubmit === 'function') {
      form.requestSubmit();
    } else {
      form.submit();
    }
  });

  // Konfirmasi tambahan sebelum form penghapusan dikirim ke server.
  document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    const message = form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
      event.preventDefault();
    }
  });
})();
