(function () {
  'use strict';
  var cfg = window.chpAdmin || {};
  if (!cfg.root) { return; }

  function post(path, body) {
    return fetch(cfg.root + path, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce },
      body: JSON.stringify(body || {})
    }).then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.json(); });
  }

  // Feature card switches: save immediately.
  document.querySelectorAll('[data-chp-setting]').forEach(function (input) {
    input.addEventListener('change', function () {
      var card = input.closest('.chp-card'), status = card && card.querySelector('[data-chp-status]');
      var on = input.checked;
      input.disabled = true;
      post('settings', { key: input.getAttribute('data-chp-setting'), value: on })
        .then(function () {
          card.classList.toggle('is-on', on);
          if (status) { status.classList.remove('is-error'); status.textContent = on ? 'On' : 'Off'; }
          if (input.getAttribute('data-chp-setting') === 'enabled') { window.location.reload(); }
        })
        .catch(function () {
          input.checked = !on;
          if (status) { status.classList.add('is-error'); status.textContent = (cfg.i18n && cfg.i18n.error) || 'Error'; }
        })
        .then(function () { input.disabled = false; });
    });
  });

  // Reset stats.
  var reset = document.querySelector('[data-chp-reset]');
  if (reset) {
    reset.addEventListener('click', function () {
      if (!window.confirm((cfg.i18n && cfg.i18n.confirmReset) || 'Reset all stats?')) { return; }
      reset.disabled = true;
      post('reset').then(function () { window.location.reload(); }).catch(function () { reset.disabled = false; });
    });
  }
})();
