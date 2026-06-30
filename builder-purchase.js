/* ============================================================================
 * Rogaloff Award Decal Builder — purchase flow (BigCommerce era)
 * ----------------------------------------------------------------------------
 * Replaces the retired self-hosted cart/payment/shipping JS. New pipeline:
 *
 *     build rack  →  compute price  →  render image (save-image)
 *                 →  assemble v1.1 envelope  →  builder/cart/inject
 *                 →  redirect to BigCommerce hosted checkout
 *
 * BigCommerce now owns cart, tax, shipping, payment and orders. This module
 * creates NO order and collects NO payment. The only customer input it may
 * take is an OPTIONAL alternate delivery email for digital orders.
 *
 * It reads the same localStorage the existing builder already writes:
 *   racks        : [ribbon_id, ...]            (integers)
 *   rack_images  : [{ id, ribbon_Qnique_Id, file_name, group,
 *                     medal_image, medal_image_id, image_order }, ...]
 *   deviceData   : [{ device_id, ribbon_id, branch_id, device_file_name }, ...]
 *   selectedSize : size_id                      (physical decal only; else null)
 *
 * Configuration is injected from the Blade via window.RB_CONFIG (see below).
 * ========================================================================== */
(function (window, document) {
  'use strict';

  // ---- Config (set in the Blade before this script loads) ------------------
  var CFG = window.RB_CONFIG || {};
  var API_BASE = (CFG.apiBase || '').replace(/\/+$/, '');     // e.g. https://app.rogaloff.com/api
  var BUILDER_VERSION = CFG.builderVersion || 'award-decal-2.0';
  var EMBEDDED = !!CFG.embedded;                              // true when inside the BC iframe
  var PRODUCT = {
    'physical-decal':  { type: 'ribbon-bar-decal',   id: CFG.physicalProductId || 112 },
    'digital-download':{ type: 'ribbon-bar-digital', id: CFG.digitalProductId  || 113 }
  };
  var CSRF = function () {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  };

  // ---- Small helpers -------------------------------------------------------
  function ls(key) {
    try { return JSON.parse(localStorage.getItem(key)); } catch (e) { return null; }
  }
  function showLoader(on) {
    var l = document.querySelector('.loader');
    if (l) l.style.display = on ? '' : 'none';
  }
  function fail(msg) {
    showLoader(false);
    window.alert(msg || 'Something went wrong. Please try again.');
  }

  // ---- Build the configuration.items[] from local state --------------------
  // rack_images is the richest source; deviceData is matched in by ribbon_id.
  // ribbon_name / parent_id / is_striped are not captured client-side today —
  // they are passed as null and resolved server-side at cart/inject from the
  // ribbons table (documented in CHANGES.md).
  function buildItems() {
    var images = ls('rack_images') || [];
    var devices = ls('deviceData') || [];
    var deviceByRibbon = {};
    devices.forEach(function (d) { if (d && d.ribbon_id != null) deviceByRibbon[String(d.ribbon_id)] = d; });

    return images.map(function (img, i) {
      var device = null;
      if (img.medal_image_id) {
        var d = deviceByRibbon[String(img.id)] || {};
        device = {
          device_id: d.device_id != null ? d.device_id : null,
          unique_id: img.medal_image_id,
          file_name: img.medal_image || (d.device_file_name || null)
        };
      }
      return {
        position: (img.image_order != null ? img.image_order : i),
        ribbon_id: img.id != null ? img.id : null,
        ribbon_unique_id: img.ribbon_Qnique_Id != null ? img.ribbon_Qnique_Id : null,
        ribbon_name: null,        // resolved server-side
        parent_id: null,          // resolved server-side
        is_striped: null,         // resolved server-side
        file_name: img.file_name != null ? img.file_name : null,
        device: device
      };
    });
  }

  // ---- Render the rack to an image and upload it (new {url,mimeType}) -------
  // Reuses the existing proxy-image + html2canvas approach. `transparent`
  // controls PNG (transparent) vs JPEG (white background).
  function renderImage(transparent) {
    return new Promise(function (resolve, reject) {
      var content = document.querySelector('.screenshot-div');
      if (!content || typeof window.html2canvas !== 'function') {
        return reject(new Error('Renderer unavailable.'));
      }
      // Route any cross-origin ribbon images through the proxy so the canvas
      // does not become tainted.
      var imgs = content.querySelectorAll('.selectedRibbon-container img');
      var loads = Array.prototype.map.call(imgs, function (img) {
        return new Promise(function (res, rej) {
          try {
            var proxied = API_BASE + '/proxy-image/' + btoa(img.src);
            var probe = new Image();
            probe.crossOrigin = 'anonymous';
            probe.onload = function () { img.src = proxied; res(); };
            probe.onerror = function () { rej(new Error('image load failed')); };
            probe.src = proxied;
          } catch (e) { rej(e); }
        });
      });

      Promise.all(loads).then(function () {
        return window.html2canvas(content, {
          useCORS: true,
          scale: 4,
          backgroundColor: transparent ? null : 'white',
          allowTaint: false
        });
      }).then(function (canvas) {
        var mime = transparent ? 'image/png' : 'image/jpeg';
        var dataUrl = canvas.toDataURL(mime, 1.0);
        // Upload to builder/save-image → { success, url, mimeType }
        return fetch(API_BASE + '/builder/save-image', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF() },
          body: JSON.stringify({ image: dataUrl, is_transparent: transparent ? 1 : 0 })
        });
      }).then(function (r) { return r.json(); })
        .then(function (j) {
          if (!j || !j.success || !j.url) throw new Error((j && j.message) || 'Render failed.');
          resolve({ url: j.url, mimeType: j.mimeType });
        })
        .catch(reject);
    });
  }

  // ---- Price (Option B: builder/price — DB-driven, creates no order) -------
  function computePrice(route) {
    var body = {
      racks: ls('racks') || [],
      medals: ls('deviceData') || [],
      selectedSize: route === 'physical-decal' ? (localStorage.getItem('selectedSize') || null) : null,
      qty: 1
    };
    return fetch(API_BASE + '/builder/price', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF() },
      body: JSON.stringify(body)
    }).then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || !j.pricing) throw new Error((j && j.error) || 'Could not price this order.');
        return j.pricing;
      });
  }

  // ---- Assemble the v1.1 envelope ------------------------------------------
  function buildEnvelope(route, pricing, render, emailOverride) {
    var prod = PRODUCT[route];
    var branchId = (document.getElementById('branchID') || {}).value || null;
    var branchName = (document.getElementById('branchName') || {}).value
      || (document.querySelector('.selected-branch-name') || {}).textContent || null;

    return {
      schema_version: '1.1',
      domain: 'ribbon-bar',
      builder: 'award-decal',
      fulfilment_route: route,
      product_type: prod.type,
      bc_product_id: prod.id,
      pricing: {
        currency: pricing.currency || 'AUD',
        computed_total: pricing.computed_total,
        tax_treatment: 'inclusive',
        unit_basis: pricing.unit_basis,
        breakdown: pricing.breakdown
      },
      render: {
        image_url: render.url,
        mime_type: render.mimeType,
        transparent: route === 'digital-download',
        width_mm: null
      },
      delivery: {
        method: route === 'digital-download' ? 'download' : 'post',
        default_recipient: 'bc-order-email',
        email_override: route === 'digital-download' ? (emailOverride || null) : null
      },
      configuration: {
        branch_id: branchId,
        branch_name: branchName ? String(branchName).trim() : null,
        items: buildItems()
      },
      meta: {
        builder_version: BUILDER_VERSION,
        created_at: new Date().toISOString()
      }
    };
  }

  // ---- Inject into BigCommerce and redirect to checkout --------------------
  function injectAndRedirect(envelope) {
    return fetch(API_BASE + '/builder/cart/inject', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF() },
      body: JSON.stringify(envelope)
    }).then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || !j.checkout_redirect_url) {
          throw new Error((j && j.message) || 'Could not start checkout.');
        }
        redirectToCheckout(j.checkout_redirect_url);
      });
  }

  // When embedded in the BC Stencil theme via iframe, the redirect must break
  // OUT of the iframe to the storefront's hosted checkout. postMessage lets the
  // parent page handle it; standalone falls back to top-level navigation.
  function redirectToCheckout(url) {
    if (EMBEDDED && window.parent && window.parent !== window) {
      window.parent.postMessage({ type: 'rogaloff:checkout', url: url }, CFG.parentOrigin || '*');
    } else {
      window.top.location.href = url;
    }
  }

  // ---- Public entry point --------------------------------------------------
  // route: 'physical-decal' | 'digital-download'
  function proceedToCheckout(route) {
    var racks = ls('racks') || [];
    if (!racks.length) { return fail('Please add at least one ribbon before checking out.'); }

    if (route === 'physical-decal' && !localStorage.getItem('selectedSize')) {
      return fail('Please select a decal size before checking out.');
    }

    // Terms gate (physical decal).
    if (route === 'physical-decal') {
      var tcp = document.getElementById('tc-physical');
      if (tcp && !tcp.checked) { return fail('Please accept the Terms and Conditions to continue.'); }
    }

    // Optional alternate delivery email + Terms gate (digital only).
    var emailOverride = null;
    if (route === 'digital-download') {
      var tc = document.getElementById('tc');
      if (tc && !tc.checked) { return fail('Please accept the Terms and Conditions to continue.'); }
      var el = document.getElementById('customer_email');
      var v = el ? el.value.trim() : '';
      if (v) {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { return fail('Please enter a valid email address.'); }
        emailOverride = v;
      }
    }

    showLoader(true);
    var transparent = route === 'digital-download';

    computePrice(route)
      .then(function (pricing) {
        return renderImage(transparent).then(function (render) {
          return buildEnvelope(route, pricing, render, emailOverride);
        });
      })
      .then(injectAndRedirect)
      .catch(function (err) { fail(err && err.message ? err.message : 'Checkout failed. Please try again.'); });
  }

  // ---- Live price preview --------------------------------------------------
  function formatPricePreview(route, pricing) {
    var b = pricing.breakdown || {};
    var total = '$' + pricing.computed_total + ' ' + (pricing.currency || 'AUD');
    var rc = b.ribbon_count || 0, mc = b.medal_count || 0;
    var detail;
    if (route === 'physical-decal') {
      detail = (b.size_label ? b.size_label + ' decal' : 'Decal') +
               ' · ' + rc + ' ribbon' + (rc === 1 ? '' : 's');
    } else {
      detail = rc + ' ribbon' + (rc === 1 ? '' : 's') +
               (mc ? ' + ' + mc + ' badge' + (mc === 1 ? '' : 's') : '');
    }
    return '<span class="rm-price-preview__total">' + total + '</span>' +
           '<span class="rm-price-preview__gst"> inc. GST</span>' +
           '<span class="rm-price-preview__detail">' + detail + '</span>';
  }

  // Compute and render the price into a target element. Safe to call often.
  function refreshPrice(route, selector) {
    var el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if (!el) return;
    var racks = ls('racks') || [];
    if (!racks.length) { el.innerHTML = ''; return; }
    if (route === 'physical-decal' && !localStorage.getItem('selectedSize')) {
      el.innerHTML = '<span class="rm-price-preview__hint">Select a size to see the price</span>';
      return;
    }
    el.innerHTML = '<span class="rm-price-preview__hint">Calculating&hellip;</span>';
    computePrice(route)
      .then(function (pricing) { el.innerHTML = formatPricePreview(route, pricing); })
      .catch(function () { el.innerHTML = '<span class="rm-price-preview__hint">Price unavailable</span>'; });
  }

  // Wire the preview to the size selector and the modal-open events. Bootstrap 5
  // dispatches native 'shown.bs.modal' events, so no jQuery dependency here.
  document.addEventListener('DOMContentLoaded', function () {
    var sizeSel = document.getElementById('size-selector');
    if (sizeSel) {
      sizeSel.addEventListener('change', function () {
        refreshPrice('physical-decal', '#rm-price-physical');
      });
    }
    var physModal = document.getElementById('selectRibbonBar');
    if (physModal) {
      physModal.addEventListener('shown.bs.modal', function () {
        refreshPrice('physical-decal', '#rm-price-physical');
      });
    }
    var digiModal = document.getElementById('emailModal');
    if (digiModal) {
      digiModal.addEventListener('shown.bs.modal', function () {
        refreshPrice('digital-download', '#rm-price-digital');
      });
    }
  });

  // ---- Digital Terms & Conditions modal -----------------------------------
  function openTerms() { var m = document.getElementById('rm-terms-modal'); if (m) m.style.display = 'flex'; }
  function closeTerms() { var m = document.getElementById('rm-terms-modal'); if (m) m.style.display = 'none'; }
  function acceptTerms() { var tc = document.getElementById('tc'); if (tc) tc.checked = true; closeTerms(); }

  // ---- Physical Decal Terms & Conditions modal ----------------------------
  function openTermsPhysical() { var m = document.getElementById('rm-terms-modal-physical'); if (m) m.style.display = 'flex'; }
  function closeTermsPhysical() { var m = document.getElementById('rm-terms-modal-physical'); if (m) m.style.display = 'none'; }
  function acceptTermsPhysical() { var tc = document.getElementById('tc-physical'); if (tc) tc.checked = true; closeTermsPhysical(); }

  window.RogaloffBuilder = window.RogaloffBuilder || {};
  window.RogaloffBuilder.proceedToCheckout = proceedToCheckout;
  window.RogaloffBuilder.computePrice = computePrice;   // raw price call
  window.RogaloffBuilder.refreshPrice = refreshPrice;   // live preview
  window.RogaloffBuilder.buildEnvelope = buildEnvelope; // exposed for testing
  window.RogaloffBuilder.openTerms = openTerms;
  window.RogaloffBuilder.closeTerms = closeTerms;
  window.RogaloffBuilder.acceptTerms = acceptTerms;
  window.RogaloffBuilder.openTermsPhysical = openTermsPhysical;
  window.RogaloffBuilder.closeTermsPhysical = closeTermsPhysical;
  window.RogaloffBuilder.acceptTermsPhysical = acceptTermsPhysical;

})(window, document);
