/* ============================================================
   Admin Panel — Minimal Interactions
   هیچ داده‌ای پردازش نمی‌شود؛ فقط UI.
   ============================================================ */

(function () {
  'use strict';

  /* ---------- Sidebar Toggle (Mobile) ---------- */
  const sidebar = document.getElementById('adminSidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');

  if (sidebar && sidebarToggle) {
    sidebarToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
      if (
        window.innerWidth <= 900 &&
        sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        e.target !== sidebarToggle
      ) {
        sidebar.classList.remove('open');
      }
    });
  }

  /* ---------- Tabs ---------- */
  const tabs = document.querySelectorAll('.tab');
  const panels = document.querySelectorAll('.tab-panel');

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const targetId = tab.dataset.tab;

      tabs.forEach((t) => t.classList.toggle('active', t === tab));
      panels.forEach((p) => p.classList.toggle('active', p.id === targetId));

      // ذخیره تب فعال در URL (بدون بارگذاری مجدد)
      if (history.replaceState) {
        history.replaceState(null, '', '#' + targetId);
      }
    });
  });

  // باز کردن تب فعال از URL
  const hash = window.location.hash.replace('#', '');
  if (hash) {
    const activeTab = document.querySelector(`.tab[data-tab="${hash}"]`);
    if (activeTab) activeTab.click();
  }

  /* ---------- Alert Close ---------- */
  document.querySelectorAll('.alert-close').forEach((btn) => {
    btn.addEventListener('click', () => {
      const alert = btn.closest('.alert');
      if (alert) alert.style.display = 'none';
    });
  });

  /* ---------- Image Preview (فقط پیش‌نمایش سمت کلاینت) ---------- */
  function bindPreview(inputId, previewContainerId) {
    const input = document.getElementById(inputId);
    const container = document.getElementById(previewContainerId);
    if (!input || !container) return;

    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file || !file.type.startsWith('image/')) return;

      const reader = new FileReader();
      reader.onload = (e) => {
        container.innerHTML = '';
        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'پیش‌نمایش';
        container.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  }

  bindPreview('brandLogoInput', 'logoPreview');
  bindPreview('brandFaviconInput', 'faviconPreview');

  /* ---------- Remove Logo (فقط UI) ---------- */
  const removeLogoBtn = document.getElementById('removeLogoBtn');
  const logoPreview = document.getElementById('logoPreview');
  if (removeLogoBtn && logoPreview) {
    removeLogoBtn.addEventListener('click', () => {
      // BACKEND: اینجا باید فیلد مخفی برای حذف لوگو ست کنی
      // مثلاً: <input type="hidden" name="remove_logo" value="1">
      logoPreview.innerHTML = '<span style="display:flex;align-items:center;justify-content:center;height:100%;color:#8b98a8;font-size:12px;font-weight:800">بدون لوگو</span>';
    });
  }

  /* ---------- Remove Slide (فقط UI) ---------- */
  document.querySelectorAll('.slide-remove').forEach((btn) => {
    btn.addEventListener('click', () => {
      const slide = btn.closest('.slide-item');
      if (slide) slide.remove();
      // BACKEND: برای حذف واقعی از سرور، یک فیلد مخفی با slug اسلاید لازم است
    });
  });

  /* ---------- Track Unsaved Changes ---------- */
  const settingsForm = document.getElementById('settingsForm');
  const saveBar = document.querySelector('.save-bar');

  if (settingsForm && saveBar) {
    let dirty = false;

    settingsForm.addEventListener('input', () => {
      if (!dirty) {
        dirty = true;
        saveBar.style.transform = 'translateY(0)';
        saveBar.style.opacity = '1';
      }
    });

    settingsForm.addEventListener('submit', () => {
      dirty = false;
    });

    settingsForm.addEventListener('reset', () => {
      dirty = false;
      saveBar.style.opacity = '.55';
    });
  }

})();