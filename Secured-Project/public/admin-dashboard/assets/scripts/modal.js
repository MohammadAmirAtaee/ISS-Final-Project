/* MODAL.JS - UI behavior only. Business data belongs to HTML/Blade and Laravel. */
(function () {
  'use strict';

  function openModal(target) {
    var id = typeof target === 'string' ? target : (target && target.getAttribute('data-modal-target'));
    var overlay = document.getElementById(id || 'modalOverlay');
    if (!overlay) return;
    overlay.classList.add('open');
  }

  function closeModal(target) {
    var overlay = target ? document.getElementById(target) : document.getElementById('modalOverlay');
    if (overlay) overlay.classList.remove('open');
  }

  function setGroupEnabled(group, enabled) {
    if (!group) return;
    group.querySelectorAll('input, select, textarea, button').forEach(function (el) {
      // Do not disable the UI-only links/buttons that are not submitted.
      if (el.type === 'button' || el.tagName === 'BUTTON') return;
      el.disabled = !enabled;
    });
    group.setAttribute('aria-hidden', enabled ? 'false' : 'true');
  }

  function toggleFields(value) {
    var houseEl = document.getElementById('house-fields');
    var shopEl = document.getElementById('shop-fields');
    var isShop = value === 'shop';

    if (houseEl) {
      houseEl.style.display = isShop ? 'none' : '';
      setGroupEnabled(houseEl, !isShop);
    }
    if (shopEl) {
      shopEl.style.display = isShop ? '' : 'none';
      setGroupEnabled(shopEl, isShop);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-modal-target]').forEach(function (button) {
      button.addEventListener('click', function () { openModal(this); });
    });

    document.querySelectorAll('[data-modal-close]').forEach(function (button) {
      button.addEventListener('click', function () {
        var overlay = this.closest('.modal-overlay');
        if (overlay) overlay.classList.remove('open');
      });
    });

    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
      overlay.addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('open');
      });
    });

    var typeSelect = document.getElementById('type-select');
    if (typeSelect) {
      typeSelect.addEventListener('change', function () { toggleFields(this.value); });
      toggleFields(typeSelect.value);
    }
  });

  window.openModal = openModal;
  window.closeModal = closeModal;
})();
