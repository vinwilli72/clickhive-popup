(function () {
  'use strict';
  if (window.ClickHivePopup && window.ClickHivePopup.__ready) { return; }

  var registry = {}, stack = [], NS = 'chpopup:';
  var pending = {};   // popup id -> { t: submit time } while a popup-form signup awaits confirmation
  var bound = {};     // popup id -> conversion listeners attached (they look the popup up by id)
  var DEBUG = /[?&]chpopup_debug=1/.test(window.location.search);
  if (DEBUG && window.console) { console.log('[ClickHivePopup] script loaded'); }

  // ---- Cookie storage -------------------------------------------------
  // chp_<id>      per-popup state {count,last,dismissed,converted}, 1 year
  // chp_<id>_s    session cookie: "shown this browser session"
  // chp_signed_up site-wide: visitor signed up through ANY tracked form, 10 years
  var COOKIE = 'chp_', SIGNED_UP = 'chp_signed_up';
  function cname(id) { return COOKIE + String(id).replace(/[^A-Za-z0-9_-]/g, '_'); }
  function getCookie(name) {
    var m = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[-]/g, '\\-') + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
  }
  function setCookie(name, value, days) {
    var c = name + '=' + encodeURIComponent(value) + '; path=/; SameSite=Lax';
    if (days) { c += '; max-age=' + Math.round(days * 86400); }
    if (window.location.protocol === 'https:') { c += '; Secure'; }
    document.cookie = c;
  }
  function delCookie(name) { document.cookie = name + '=; path=/; max-age=0; SameSite=Lax'; }
  function read(id) { try { return JSON.parse(getCookie(cname(id)) || '{}') || {}; } catch (e) { return {}; } }
  function write(id, d) { setCookie(cname(id), JSON.stringify(d), d.converted ? 3650 : 365); }
  function shownThisSession(id) { return getCookie(cname(id) + '_s') === '1'; }
  function markSession(id) { setCookie(cname(id) + '_s', '1'); }
  function signedUp() { return getCookie(SIGNED_UP) === '1'; }
  function markSignedUp() { setCookie(SIGNED_UP, '1', 3650); }
  // "Hide After Signup" covers every popup ('site') or only the one signed up through ('popup').
  function siteWide(cv) { return !cv || cv.scope !== 'popup'; }

  // ?chpopup_reset=1 clears every ClickHive popup cookie (for testing).
  if (/[?&]chpopup_reset=1/.test(window.location.search)) {
    document.cookie.split('; ').forEach(function (kv) {
      var k = kv.split('=')[0];
      if (k.indexOf(COOKIE) === 0) { delCookie(k); }
    });
  }

  // Query-string gate used by Test mode: "key" or "key=value".
  function urlHas(param) {
    if (!param) { return true; }
    var parts = param.split('='), key = parts[0], val = parts.length > 1 ? parts.slice(1).join('=') : null;
    var q = window.location.search.replace(/^\?/, '').split('&');
    for (var i = 0; i < q.length; i++) {
      var kv = q[i].split('='), k = decodeURIComponent(kv[0] || ''), v = decodeURIComponent((kv[1] || '').replace(/\+/g, ' '));
      if (k === key && (val === null || v === val)) { return true; }
    }
    return false;
  }
  function log(p) { if (p.cfg.debug && window.console) { console.log.apply(console, ['[ClickHivePopup:' + p.cfg.id + ']'].concat([].slice.call(arguments, 1))); } }
  // Dashboard counters: fire-and-forget, never blocks the page.
  var TRACK = window.chpTrack || {};
  function track(id, event) {
    if (!TRACK.url || !TRACK.count) { return; }
    try {
      var body = new URLSearchParams({ id: String(id), event: event });
      if (navigator.sendBeacon && navigator.sendBeacon(TRACK.url, body)) { return; }
      fetch(TRACK.url, { method: 'POST', body: body, keepalive: true, credentials: 'omit' });
    } catch (e) {}
  }
  function emit(p, name) {
    p.el.dispatchEvent(new CustomEvent('chpopup:' + name, { bubbles: true, detail: { id: p.cfg.id } }));
  }
  function why(p) { // returns a reason string when NOT eligible, '' when eligible
    var c = p.cfg, rec = read(c.id);
    if (c.conversion && c.conversion.stop && (rec.converted || (siteWide(c.conversion) && signedUp()))) { return 'already signed up'; }
    if (c.stopAfterClose && rec.dismissed) { return 'dismissed earlier'; }
    if (c.maxDisplays > 0 && (rec.count || 0) >= c.maxDisplays) { return 'max displays reached'; }
    if (c.frequency === 'session') {
      if (shownThisSession(c.id)) { return 'already shown this session'; }
    } else if (c.frequency === 'days' && rec.last && Date.now() - rec.last < c.days * 86400000) { return 'inside frequency window'; }
    return '';
  }
  function eligible(p) { var r = why(p); if (r) { log(p, 'blocked:', r); } return !r; }

  function transitionMs(el) {
    if (!el) {
      return 0;
    }

    var style = getComputedStyle(el);
    var durations = style.transitionDuration.split(',');
    var delays = style.transitionDelay.split(',');

    function ms(value) {
      value = value.trim();
      var n = parseFloat(value) || 0;

      return value.slice(-2) === 'ms'
        ? n
        : n * 1000;
    }

    var longest = 0;

    for (var i = 0; i < durations.length; i++) {
      longest = Math.max(
        longest,
        ms(durations[i]) + ms(delays[i % delays.length])
      );
    }

    return longest;
  }


  /**
   * Smooth modal entrance.
   */
  function open(p, force) {
    if (p.open) {
      return;
    }

    if (!force && !eligible(p)) {
      log(p, 'not eligible');
      return;
    }

    var c = p.cfg;
    var rec = read(c.id);

    // Cancel an unfinished exit.
    clearTimeout(p.hideTimer);

    p.opener = document.activeElement;

    p.el.classList.remove(
      'is-open',
      'is-closing',
      'clickhive-popup--out-fade',
      'clickhive-popup--out-none'
    );

    // Render the modal at its initial invisible state.
    p.el.hidden = false;
    p.el.classList.add('is-opening');

    // Commit the initial styles.
    void p.el.offsetWidth;

    p.open = true;
    stack.push(p);

    // Start transition after the initial frame has rendered.
    p.raf1 = requestAnimationFrame(function () {
      p.raf2 = requestAnimationFrame(function () {
        if (!p.open) {
          return;
        }

        p.el.classList.remove('is-opening');
        p.el.classList.add('is-open');
      });
    });

    if (c.lockScroll) {
      document.documentElement.classList.add(
        'clickhive-popup-lock'
      );
    }

    if (!p.restoring) {
      rec.count = (rec.count || 0) + 1;
      rec.last = Date.now();
      write(c.id, rec);
      markSession(c.id);
    }

    var dialog = p.el.querySelector(
      '.clickhive-popup-dialog'
    );

    if (dialog) {
      dialog.focus();
    }

    if (c.autoClose > 0 && !p.restoring && !pending[c.id]) {
      p.timer = setTimeout(function () {
        if (pending[c.id]) { return; } // never auto-close mid-signup
        close(p, false);
      }, c.autoClose * 1000);
    }

    log(p, p.restoring ? 'reopened after page update' : 'opened');
    emit(p, p.restoring ? 'restored' : 'opened');
    if (!p.restoring) { track(c.id, 'view'); }
  }


  /**
   * Smooth modal exit.
   */
  function close(p, dismissed) {
    if (!p.open) {
      return;
    }

    p.open = false;

    clearTimeout(p.timer);
    cancelAnimationFrame(p.raf1);
    cancelAnimationFrame(p.raf2);

    // Apply selected exit animation.
    if (p.cfg.animOut === 'fade') {
      p.el.classList.add('clickhive-popup--out-fade');
    }

    if (p.cfg.animOut === 'none') {
      p.el.classList.add('clickhive-popup--out-none');
    }

    // Keep display:flex while opacity transitions to zero.
    p.el.classList.add('is-closing');

    p.el.classList.remove(
      'is-open',
      'is-opening'
    );

    var index = stack.indexOf(p);

    if (index !== -1) {
      stack.splice(index, 1);
    }

    if (dismissed !== false) {
      var rec = read(p.cfg.id);
      rec.dismissed = true;
      write(p.cfg.id, rec);
      track(p.cfg.id, 'close');
    }

    var dialog = p.el.querySelector(
      '.clickhive-popup-dialog'
    );

    var backdrop = p.el.querySelector(
      '.clickhive-popup-backdrop'
    );

    // Read the actual CSS transition duration.
    var duration = Math.max(
      transitionMs(dialog),
      transitionMs(backdrop)
    );

    if (p.cfg.animOut === 'none') {
      duration = 0;
    }

    function finish() {
      // Do not hide a modal that reopened.
      if (p.open) {
        return;
      }

      p.el.hidden = true;

      p.el.classList.remove(
        'is-closing',
        'clickhive-popup--out-fade',
        'clickhive-popup--out-none'
      );

      // Restore scrolling after the exit completes.
      if (!stack.some(function (x) {
        return x.cfg.lockScroll;
      })) {
        document.documentElement.classList.remove(
          'clickhive-popup-lock'
        );
      }

      // Restore keyboard focus.
      if (p.opener && p.opener.focus) {
        try {
          p.opener.focus();
        } catch (e) {}
      }
    }

    clearTimeout(p.hideTimer);

    // Wait until the transition has finished before hiding.
    p.hideTimer = setTimeout(
      finish,
      duration ? duration + 40 : 0
    );

    log(p, 'closed');
    emit(p, 'closed');
  }

  // fromPopup: the signup happened in this popup's own form (counted in the
  // dashboard). Signups through other forms only set the cookies.
  function convert(p, fromPopup) {
    if (fromPopup && !p.signupTracked) {
      p.signupTracked = true;
      track(p.cfg.id, 'signup');
    }
    if (!p.converted) {
      p.converted = true;
      var rec = read(p.cfg.id); rec.converted = true; write(p.cfg.id, rec);
      if (siteWide(p.cfg.conversion)) { markSignedUp(); }
      log(p, 'converted');
      emit(p, 'converted');
    }
    // Close Delay: counted from when success is confirmed (thank-you visible).
    // 0 = leave the popup open until the visitor closes it.
    var cv = p.cfg.conversion || {}, delay = Number(cv.delay);
    if (isNaN(delay)) { delay = 5; }
    if (fromPopup && p.open && cv.close && delay > 0 && !p.closeQueued) {
      p.closeQueued = true;
      p.closeTimer = setTimeout(function () { p.closeQueued = false; close(p, false); }, delay * 1000);
    }
  }

  // A submit counts only when the form holds a plausible email address or phone
  // number, so an empty or half-filled form never marks the visitor as signed up.
  function looksLikeSignup(form) {
    if (!form || !form.querySelectorAll) { return false; }
    var fields = form.querySelectorAll('input[type="email"], input[name*="email"], input[name*="Email"]');
    for (var i = 0; i < fields.length; i++) {
      if (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test((fields[i].value || '').trim())) { return true; }
    }
    var phones = form.querySelectorAll('input[type="tel"], input[name*="phone" i]');
    for (var j = 0; j < phones.length; j++) {
      var v = (phones[j].value || '').trim(), digits = v.replace(/\D/g, '');
      if (/^[\d\s().+\-]+$/.test(v) && digits.length >= 10 && digits.length <= 15) { return true; }
    }
    return false;
  }

  function bindTrigger(p) {
    var c = p.cfg, once = function () { return function () { open(p); }; };
    var manualOnly = { click: 1, manual: 1 };
    if (c.testParam && !manualOnly[c.trigger] && !urlHas(c.testParam)) {
      log(p, 'test mode: auto-open needs ?' + c.testParam);
      return;
    }
    switch (c.trigger) {
      case 'delay_scroll':
        // Whichever comes first: N seconds on the page, or scrolling past X%.
        var fired = false, timer;
        var fire = function () {
          if (fired) { return; }
          fired = true; clearTimeout(timer); window.removeEventListener('scroll', onAny);
          open(p);
        };
        var onAny = function () {
          var h = document.documentElement.scrollHeight - window.innerHeight;
          if (h > 0 && (window.scrollY / h) * 100 >= c.scroll) { fire(); }
        };
        timer = setTimeout(fire, c.delay * 1000);
        window.addEventListener('scroll', onAny, { passive: true });
        break;
      case 'load': open(p); break;
      case 'delay': setTimeout(function () { open(p); }, c.delay * 1000); break;
      case 'scroll':
        var onScroll = function () {
          var h = document.documentElement.scrollHeight - window.innerHeight;
          if (h > 0 && (window.scrollY / h) * 100 >= c.scroll) { window.removeEventListener('scroll', onScroll); open(p); }
        };
        window.addEventListener('scroll', onScroll, { passive: true }); onScroll(); break;
      case 'element':
        if (c.element && 'IntersectionObserver' in window) {
          var t; try { t = document.querySelector(c.element); } catch (e) { t = null; }
          if (t) {
            var io = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { io.disconnect(); open(p); } });
            io.observe(t);
          }
        }
        break;
      case 'exit':
        if (window.matchMedia && window.matchMedia('(hover: hover)').matches) {
          var onOut = function (e) { if (e.clientY <= 0 && !e.relatedTarget) { document.removeEventListener('mouseout', onOut); open(p); } };
          document.addEventListener('mouseout', onOut);
        }
        break;
      case 'click':
        if (c.selector) {
          document.addEventListener('click', function (e) { // delegated: handles dynamic elements
            var el; try { el = e.target.closest(c.selector); } catch (err) { return; }
            if (el) { e.preventDefault(); open(p, true); }
          });
        }
        break;
      case 'event':
        if (c.event) { document.addEventListener(c.event, once()); }
        break;
      case 'woo_cart':
        if (window.jQuery) { window.jQuery(document.body).on('added_to_cart', once()); }
        break;
    }
  }

  // ---- Signup confirmation ------------------------------------------------
  // A submit inside a popup only starts "pending". The signup is counted (dashboard,
  // signed-up cookie, Close Delay) once success is CONFIRMED:
  //   - Cornerstone: the page is re-rendered and the new popup no longer has a form,
  //     or the form disappears in place.
  //   - Contact Form 7 / Gravity Forms / WPForms / Fluent Forms: their success events.
  //   - Any form: it is replaced by a message inside the popup.
  //   - The "Signup Event" set in the Inspector.
  //   - Redirects: the form sends the visitor to a different address on this site
  //     (checked on the next page, see resumePending).
  // On an error signal, or when nothing confirms, the popup stays open and nothing is counted.
  var PENDING_MS = 60000;

  function popupFor(node) {
    if (!node || !node.nodeType) { return null; }
    for (var id in registry) {
      if (registry.hasOwnProperty(id) && registry[id].el.isConnected && registry[id].el.contains(node)) { return registry[id]; }
    }
    return null;
  }
  function isPending(id) { return !!(pending[id] && Date.now() - pending[id].t < PENDING_MS); }

  // Remembers a submit across a page load, for forms that redirect. Session storage
  // only: it belongs to this tab and is removed as soon as it is read.
  var STORE = 'chp_pending';
  function pageKey() { return window.location.pathname + window.location.search; }
  function savePending(p) {
    try {
      window.sessionStorage.setItem(STORE, JSON.stringify({
        id: p.cfg.id, t: Date.now(), from: pageKey(), site: siteWide(p.cfg.conversion)
      }));
    } catch (e) {}
  }
  function clearPending() { try { window.sessionStorage.removeItem(STORE); } catch (e) {} }

  // Runs once per page. Landing on a different address after a submit means the form
  // accepted it and redirected. Landing on the same address with the form still there
  // means it was refused. The popup itself doesn't have to exist on this page.
  function resumePending() {
    var s = null;
    try { s = JSON.parse(window.sessionStorage.getItem(STORE) || 'null'); } catch (e) {}
    clearPending();
    if (!s || !s.id || Date.now() - s.t > PENDING_MS) { return; }
    var p = registry[s.id];
    if (s.from === pageKey() && (!p || p.el.querySelector('form'))) {
      if (DEBUG && window.console) { console.log('[ClickHivePopup] page reloaded without a confirmed signup:', s.id); }
      return;
    }
    if (DEBUG && window.console) { console.log('[ClickHivePopup] signup confirmed by redirect:', s.id); }
    var rec = read(s.id); rec.converted = true; write(s.id, rec);
    if (s.site) { markSignedUp(); }
    track(s.id, 'signup');
    if (p) { p.converted = true; p.signupTracked = true; }
    document.dispatchEvent(new CustomEvent('chpopup:converted', { detail: { id: s.id } }));
  }

  function startPending(p, form) {
    var id = p.cfg.id;
    pending[id] = { t: Date.now() };
    savePending(p);
    clearTimeout(p.timer);           // cancel Auto Close while the visitor is signing up
    log(p, 'form submitted - waiting for confirmation');
    emit(p, 'submitted');
    watchInPlace(p, form);
    watchDocument();
    clearTimeout(p.pendingTimer);
    p.pendingTimer = setTimeout(function () {
      if (isPending(id) || pending[id]) {
        delete pending[id]; clearPending();
        var cur = registry[id];
        if (cur) { stopInPlace(cur); log(cur, 'no confirmation received - popup stays open, signup not counted'); }
      }
    }, PENDING_MS);
  }
  function succeed(p, how) {
    var id = p.cfg.id;
    delete pending[id]; clearPending();
    stopInPlace(p);
    log(p, 'signup confirmed: ' + how);
    convert(p, p.open);
  }
  function fail(p, how) {
    delete pending[p.cfg.id]; clearPending();
    stopInPlace(p);
    clearTimeout(p.closeTimer); p.closeQueued = false;
    log(p, 'signup NOT confirmed (' + how + ') - popup stays open');
    emit(p, 'failed');
  }

  // Forms that update inside the popup (no page reload).
  function watchInPlace(p, form) {
    stopInPlace(p);
    if (!window.MutationObserver) { return; }
    p.inPlace = new MutationObserver(function () {
      if (!isPending(p.cfg.id)) { stopInPlace(p); return; }
      if (form && !p.el.contains(form) && !p.el.querySelector('form')) { succeed(p, 'form replaced by a message'); return; }
      var errs = form && form.getAttribute && form.getAttribute('data-cs-form-errors');
      if (errs && errs !== '[]' && errs !== '') { fail(p, 'Cornerstone form errors'); }
    });
    p.inPlace.observe(p.el, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-cs-form-errors'] });
  }
  function stopInPlace(p) { if (p && p.inPlace) { p.inPlace.disconnect(); p.inPlace = null; } }

  // Cornerstone AJAX forms re-render the page and swap in a NEW copy of the popup.
  var docObs = null, scanQueued = false;
  function watchDocument() {
    if (docObs || !window.MutationObserver) { return; }
    docObs = new MutationObserver(function () {
      if (scanQueued) { return; }
      scanQueued = true;
      setTimeout(function () { scanQueued = false; scan(); }, 30);
    });
    docObs.observe(document.documentElement, { childList: true, subtree: true });
  }
  function stopDocument() { if (docObs) { docObs.disconnect(); docObs = null; } }

  function retire(old) {
    clearTimeout(old.timer); clearTimeout(old.hideTimer); clearTimeout(old.closeTimer); clearTimeout(old.pendingTimer);
    cancelAnimationFrame(old.raf1); cancelAnimationFrame(old.raf2);
    stopInPlace(old);
    old.open = false;
    var i = stack.indexOf(old); if (i !== -1) { stack.splice(i, 1); }
    if (!stack.some(function (x) { return x.cfg.lockScroll; })) {
      document.documentElement.classList.remove('clickhive-popup-lock');
    }
  }

  function scan() {
    // Old copies removed by the page update.
    for (var id in registry) {
      if (registry.hasOwnProperty(id) && !registry[id].el.isConnected) { retire(registry[id]); registry[id].gone = true; }
    }
    [].forEach.call(document.querySelectorAll('[data-clickhive-popup]'), function (el) {
      if (el.__chp) { return; }
      var cfg; try { cfg = JSON.parse(el.getAttribute('data-clickhive-popup')); } catch (e) { return; }
      if (!cfg || !cfg.id) { return; }
      var old = registry[cfg.id];
      if (old && !old.gone) { return; }                     // a live copy already exists
      if (old) { delete registry[cfg.id]; }
      init(el, true);                                       // quiet: no auto-open triggers again
      var p = registry[cfg.id];
      if (!p || !isPending(cfg.id)) { return; }
      // Show the updated popup straight away, without a second fade-in or view count.
      p.el.classList.add('clickhive-popup--instant');
      p.restoring = true; open(p, true); p.restoring = false;
      setTimeout(function () { p.el.classList.remove('clickhive-popup--instant'); }, 600);
      if (p.el.querySelector('form')) { fail(p, 'form shown again after submit'); }
      else { succeed(p, 'Cornerstone page update'); }
    });
    var any = false; for (var k in pending) { if (pending.hasOwnProperty(k) && isPending(k)) { any = true; } }
    if (!any) { stopDocument(); }
  }

  function bindConversion(p) {
    var id = p.cfg.id;
    if (bound[id]) { return; }
    bound[id] = true;
    var cvOf = function () { var cur = registry[id]; return (cur && cur.cfg.conversion) || {}; };
    // Native submit, capture phase: runs even when the form's script cancels it for AJAX.
    document.addEventListener('submit', function (e) {
      var cur = registry[id], cv = cvOf(), f = e.target;
      if (!cur || !f) { return; }
      if (cv.forms && cur.el.contains(f)) {
        if (looksLikeSignup(f) && cur.open) { startPending(cur, f); }
        return;
      }
      var outside = false;
      if (cv.external) { try { outside = !!(f.matches && f.matches(cv.external)); } catch (err) { outside = false; } }
      if (outside && looksLikeSignup(f)) { log(cur, 'other form submitted'); convert(cur, false); }
    }, true);
    if (cv0(id).event) {
      document.addEventListener(cv0(id).event, function () { var cur = registry[id]; if (cur) { succeed(cur, 'custom event ' + cv0(id).event); } });
    }
  }
  function cv0(id) { return (registry[id] && registry[id].cfg.conversion) || {}; }

  // Form plugins: success / error signals, routed to the popup that holds the form.
  function onPlugin(target, ok, how) {
    var p = popupFor(target);
    if (!p || !(p.cfg.conversion || {}).forms) { return; }
    if (ok) { succeed(p, how); } else { fail(p, how); }
  }
  // Contact Form 7 (native events on the form wrapper)
  document.addEventListener('wpcf7mailsent', function (e) { onPlugin(e.target, true, 'Contact Form 7'); });
  ['wpcf7invalid', 'wpcf7mailfailed', 'wpcf7spam'].forEach(function (n) {
    document.addEventListener(n, function (e) { onPlugin(e.target, false, 'Contact Form 7: ' + n); });
  });
  // Gravity Forms, WPForms, Fluent Forms (jQuery events)
  var jqBound = false;
  function bindJQuery() {
    var $ = window.jQuery;
    if (jqBound || !$) { return; }
    jqBound = true;
    $(document).on('gform_confirmation_loaded', function (ev, formId) {
      var w = document.getElementById('gform_confirmation_wrapper_' + formId) || document.getElementById('gform_confirmation_message_' + formId);
      onPlugin(w, true, 'Gravity Forms');
    });
    $(document).on('gform_post_render', function (ev, formId) {
      var w = document.getElementById('gform_wrapper_' + formId);
      if (w && w.querySelector('.gform_validation_errors, .validation_error, .gfield_error')) { onPlugin(w, false, 'Gravity Forms validation'); }
    });
    $(document).on('wpformsAjaxSubmitSuccess', function (ev) { onPlugin(ev.target, true, 'WPForms'); });
    $(document).on('wpformsAjaxSubmitFailed wpformsAjaxSubmitError', function (ev) { onPlugin(ev.target, false, 'WPForms: ' + ev.type); });
    $(document).on('fluentform_submission_success', function (ev) { onPlugin(ev.target, true, 'Fluent Forms'); });
    $(document).on('fluentform_submission_failed', function (ev) { onPlugin(ev.target, false, 'Fluent Forms'); });
  }
  bindJQuery();
  window.addEventListener('load', bindJQuery);

  function init(el, quiet) {
    if (el.__chp) { return; }
    var cfg; try { cfg = JSON.parse(el.getAttribute('data-clickhive-popup')); } catch (e) { return; }
    if (!cfg || !cfg.id || registry[cfg.id]) { return; } // duplicate ids ignored
    // Keep overlays out of transformed/clipped Cornerstone content wrappers.
    // Only frontend popups carry data-clickhive-popup; editor previews stay in place
    // so the builder can still select/edit their child elements.
    if (el.parentNode !== document.body) { document.body.appendChild(el); }
    if (DEBUG) { cfg.debug = true; }
    var p = { el: el, cfg: cfg, open: false };
    el.__chp = p; registry[cfg.id] = p;
    var downTarget = null;
    el.addEventListener('mousedown', function (e) { downTarget = e.target; });
    el.addEventListener('click', function (e) {
      if (e.target.closest('[data-clickhive-popup-close]')) { close(p); return; }
      if (!cfg.backdropClose) { return; }
      if (e.target.closest('.clickhive-popup-dialog')) { return; }          // click inside the dialog
      var dragFromDialog = downTarget && downTarget.closest && downTarget.closest('.clickhive-popup-dialog');
      downTarget = null;
      if (dragFromDialog) { return; }                                 // text selection drag ended outside
      log(p, 'backdrop click');
      close(p);
    });
    bindConversion(p);
    if (!quiet) { bindTrigger(p); }
  }

  document.addEventListener('keydown', function (e) {
    var top = stack[stack.length - 1];
    if (!top) { return; }
    if (e.key === 'Escape' && top.cfg.escape) { close(top); return; }
    if (e.key === 'Tab') {
      var f = top.el.querySelectorAll('a[href],button,input,select,textarea,[tabindex]:not([tabindex="-1"])');
      if (!f.length) { e.preventDefault(); return; }
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // Leaving through a link is not a redirect: don't count it as a signup.
  document.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('a[href]')) { clearPending(); }
  }, true);

  // Data-attribute triggers: <a data-clickhive-popup-open="my-popup">
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('[data-clickhive-popup-open]');
    if (a) { var p = registry[a.getAttribute('data-clickhive-popup-open')]; if (p) { e.preventDefault(); open(p, true); } }
  });

  function boot() {
    var nodes = document.querySelectorAll('[data-clickhive-popup]');
    [].forEach.call(nodes, function (n) { init(n, true); });
    resumePending(); // before the triggers, so a new signup isn't shown the popup again
    for (var id in registry) { if (registry.hasOwnProperty(id)) { bindTrigger(registry[id]); } }
    bindJQuery();
    if (DEBUG && window.console) { console.log('[ClickHivePopup] popups found:', nodes.length, Object.keys(registry)); }
    var forced = (window.location.search.match(/[?&]chpopup_open=([\w-]+)/) || [])[1];
    if (forced && registry[forced]) { open(registry[forced], true); }
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }

  window.ClickHivePopup = {
    __ready: true,
    open: function (id) { var p = registry[String(id)]; if (p) { open(p, true); return true; } return false; },
    close: function (id) { var p = registry[String(id)]; if (p) { close(p); return true; } return false; },
    isOpen: function (id) { var p = registry[String(id)]; return !!(p && p.open); },
    convert: function (id) { var p = registry[String(id)]; if (p) { convert(p, p.open); return true; } return false; }
  };
})();
