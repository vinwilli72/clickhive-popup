/* Cornerstone-only editor preview. Visibility is controlled directly by the
 * attr-designated data-chp-preview-enabled attribute + fail-closed CSS.
 * This script adds dismiss (backdrop / close / Escape) and accessibility only.
 * It never controls the public popup and never blocks editor canvas clicks.
 */
(function () {
  'use strict';

  var selector = '.clickhive-popup.clickhive-popup--editor';
  var watched = 'data-chp-preview-enabled';

  function isEnabled(popup) {
    var v = popup.getAttribute(watched);
    return v === '1' || v === 'true';
  }

  function isVisible(popup) {
    return isEnabled(popup) && !popup.classList.contains('clickhive-popup--preview-dismissed');
  }

  function sync(popup) {
    if (!popup || !popup.matches || !popup.matches(selector)) { return; }
    // Toggling Off clears a previous local dismissal. Returning On reopens.
    if (!isEnabled(popup)) {
      popup.classList.remove('clickhive-popup--preview-dismissed');
    }
    var visible = isVisible(popup);
    var dialog = popup.querySelector('.clickhive-popup-dialog');
    if (dialog) {
      dialog.setAttribute('aria-hidden', visible ? 'false' : 'true');
      dialog.setAttribute('aria-modal', 'false'); // In-flow editor preview only.
      if ('inert' in dialog) { dialog.inert = !visible; }
    }
  }

  function syncAll() {
    var popups = document.querySelectorAll(selector);
    for (var i = 0; i < popups.length; i++) { sync(popups[i]); }
  }

  function dismiss(popup) {
    if (!popup || !isVisible(popup)) { return; }
    popup.classList.add('clickhive-popup--preview-dismissed');
    sync(popup);
  }

  // Capture click but do not stop clicks elsewhere on the editor canvas.
  // This lets the same click select another Section after dismissing preview.
  function onPointer(event) {
    var target = event.target;
    if (!target || !target.closest) { return; }
    var open = document.querySelectorAll(selector);
    for (var i = 0; i < open.length; i++) {
      var popup = open[i];
      if (!isVisible(popup)) { continue; }
      var insideDialog = target.closest('.clickhive-popup-dialog');
      if (insideDialog && popup.contains(insideDialog)) {
        if (target.closest('[data-clickhive-popup-close]')) {
          event.preventDefault();
          dismiss(popup);
        }
        continue;
      }
      // Backdrop or elsewhere in the iframe => dismiss without consuming click.
      dismiss(popup);
    }
  }
  // window + mousedown as well: Cornerstone's preview can consume document-level click events.
  window.addEventListener('mousedown', onPointer, true);
  window.addEventListener('click', onPointer, true);

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') { return; }
    var popups = document.querySelectorAll(selector);
    var dismissed = false;
    for (var i = 0; i < popups.length; i++) {
      if (!isVisible(popups[i])) { continue; }
      dismiss(popups[i]);
      dismissed = true;
    }
    if (dismissed) { event.preventDefault(); }
  }, true);

  // Cornerstone may update attributes without requesting new markup.
  // Observe the actual attribute as well as replacements of preview nodes.
  if (typeof MutationObserver !== 'undefined') {
    var observer = new MutationObserver(function (changes) {
      var shouldSyncAll = false;
      for (var i = 0; i < changes.length; i++) {
        var change = changes[i];
        if (change.type === 'attributes') { sync(change.target); }
        else if (change.type === 'childList') { shouldSyncAll = true; }
      }
      if (shouldSyncAll) { syncAll(); }
    });
    var root = document.documentElement || document.body;
    if (root) {
      observer.observe(root, {
        subtree: true,
        childList: true,
        attributes: true,
        attributeFilter: [watched]
      });
    }
  }

  window.addEventListener('cs-preview-render', syncAll);
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncAll);
  } else {
    syncAll();
  }
})();
