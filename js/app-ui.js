/* ThePhoneCriminal — Lightweight Progressive Enhancement UI Helpers */
(function () {
  'use strict';

  // 1. Show / Hide Password Toggle
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;
    var input = document.getElementById(btn.getAttribute('data-toggle-password'));
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    var eye = btn.querySelector('.icon-eye');
    var eyeOff = btn.querySelector('.icon-eye-off');
    if (eye && eyeOff) {
      eye.style.display = isHidden ? 'none' : 'block';
      eyeOff.style.display = isHidden ? 'block' : 'none';
    }
  });

  // 2. Alert Dismiss Buttons
  document.addEventListener('click', function (e) {
    var closeBtn = e.target.closest('.tpc-alert-close');
    if (!closeBtn) return;
    var alertEl = closeBtn.closest('.tpc-alert');
    if (alertEl) alertEl.remove();
  });

  // 3. Native <dialog> fallback for browsers without Invoker Commands / closedby
  document.addEventListener('click', function (e) {
    var openTrigger = e.target.closest('[command="show-modal"][commandfor]');
    if (openTrigger && !('commandForElement' in HTMLButtonElement.prototype)) {
      var target = document.getElementById(openTrigger.getAttribute('commandfor'));
      if (target && typeof target.showModal === 'function') {
        e.preventDefault();
        target.showModal();
      }
      return;
    }

    var closeTrigger = e.target.closest('[command="close"][commandfor]');
    if (closeTrigger && !('commandForElement' in HTMLButtonElement.prototype)) {
      var closeTarget = document.getElementById(closeTrigger.getAttribute('commandfor'));
      if (closeTarget && typeof closeTarget.close === 'function') {
        e.preventDefault();
        closeTarget.close();
      }
    }
  });

  if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
    var isOutside = function (ev, dialog) {
      var r = dialog.getBoundingClientRect();
      return ev.clientX < r.left || ev.clientX > r.right || ev.clientY < r.top || ev.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach(function (dialog) {
      var pressedOutside = false;
      dialog.addEventListener('pointerdown', function (ev) {
        pressedOutside = isOutside(ev, dialog);
      });
      dialog.addEventListener('pointerup', function (ev) {
        if (pressedOutside && isOutside(ev, dialog)) dialog.close();
      });
    });
  }

  // 4. Sync aria-invalid / aria-describedby with :user-invalid post-interaction state
  if (typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)')) {
    var linkError = function (el, shown) {
      var errorId = el.getAttribute('data-error');
      if (!errorId) return;
      var current = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter(function (id) {
        return id && id !== errorId;
      });
      if (shown) current.push(errorId);
      if (current.length) el.setAttribute('aria-describedby', current.join(' '));
      else el.removeAttribute('aria-describedby');
    };

    var syncAria = function (el) {
      if (!el || !el.matches || !el.matches('input, select, textarea')) return;
      var invalid = el.matches(':user-invalid');
      el.setAttribute('aria-invalid', invalid ? 'true' : 'false');
      linkError(el, invalid);
    };

    document.querySelectorAll('input, select, textarea').forEach(function (el) {
      if (!el.hasAttribute('aria-invalid')) el.setAttribute('aria-invalid', 'false');
    });
    document.addEventListener('blur', function (e) { syncAria(e.target); }, true);
    document.addEventListener('input', function (e) {
      if (e.target.hasAttribute && e.target.hasAttribute('aria-invalid')) syncAria(e.target);
    });
    document.addEventListener('change', function (e) { syncAria(e.target); }, true);
    document.addEventListener('invalid', function (e) { syncAria(e.target); }, true);
  }
})();
