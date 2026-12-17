/* CORE.JS - Shared UI behavior only. Business data belongs to Laravel/Blade. */
(function () {
  'use strict';

  function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    var icon = document.querySelector('#themeToggle i');
    if (icon) {
      icon.className = document.body.classList.contains('dark-mode') ? 'fas fa-sun' : 'fas fa-moon';
    }
  }

  function handleLogout() {
    if (confirm('آیا از خروج مطمئن هستید؟')) {
      alert('خروج توسط Backend/Laravel مدیریت خواهد شد.');
    }
  }

  function initSidebarAndHeader() {
    var themeBtn = document.getElementById('themeToggle');
    if (themeBtn) themeBtn.addEventListener('click', toggleDarkMode);

    var hamburger = document.getElementById('hamburgerBtn');
    if (hamburger) {
      hamburger.addEventListener('click', function () {
        var sidebar = document.getElementById('sidebar');
        var main = document.getElementById('mainContent');
        if (sidebar) sidebar.classList.toggle('open');
        if (main) main.classList.toggle('expanded');
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    var dateEl = document.getElementById('currentDate');
    if (dateEl) {
      dateEl.textContent = new Date().toLocaleDateString('fa-IR', {
        year: 'numeric', month: 'numeric', day: 'numeric'
      });
    }
    initSidebarAndHeader();
  });

  window.handleLogout = handleLogout;
})();
