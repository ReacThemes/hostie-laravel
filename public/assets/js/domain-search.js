/*
 * Live domain search: shows availability and price right under every "register a domain" form,
 * using the read-only endpoint installed on your WHMCS (whmcs-files/hostie_domain_check.php).
 * "Add to cart" puts the domain in the WHMCS cart (hostie_domain_add.php) and opens its domain step. If the endpoint cannot be reached, the form works as before
 * and sends the visitor to the WHMCS cart.
 */
(function () {
  'use strict';

  var script = document.currentScript;
  var API = script && script.getAttribute('data-api');
  var CART = script && script.getAttribute('data-cart');
  var ADD = script && script.getAttribute('data-add'); // adds the domain to the WHMCS cart directly
  if (!API || !CART || !window.fetch) return;

  var SUGGEST = 5; // other extensions to check for the same name
  var pricesPromise = null;

  function getJSON(url) {
    return fetch(url, { credentials: 'omit' }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (body) {
        body._status = r.status;
        return body;
      });
    });
  }

  function prices() {
    if (!pricesPromise) {
      pricesPromise = getJSON(API + '?prices=1').then(function (p) {
        if (!p.tlds) throw new Error('no prices');
        return p;
      });
      pricesPromise.catch(function () { pricesPromise = null; });
    }
    return pricesPromise;
  }

  function money(cur, amount) {
    var n = Number(amount);
    var txt = isFinite(n) ? n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : amount;
    return (cur.prefix || '') + txt;
  }

  function addUrl(domain) {
    return ADD ? ADD + '?domain=' + encodeURIComponent(domain) : cartUrl(domain);
  }

  function cartUrl(domain) {
    return CART + (CART.indexOf('?') === -1 ? '?' : '&') + 'a=add&domain=register&query=' + encodeURIComponent(domain);
  }

  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }

  function row(domain, target) {
    var r = el('div', 'dsr-row is-loading');
    var name = el('div', 'dsr-name');
    name.appendChild(el('span', 'dsr-domain', domain));
    var badge = el('span', 'dsr-badge', 'Checking…');
    name.appendChild(badge);
    var right = el('div', 'dsr-right');
    var price = el('span', 'dsr-price');
    var btn = el('a', 'dsr-btn', 'Add to cart');
    btn.href = addUrl(domain);
    btn.target = target || '_self';
    if (btn.target === '_blank') btn.rel = 'noopener';
    right.appendChild(price);
    right.appendChild(btn);
    r.appendChild(name);
    r.appendChild(right);
    r._set = function (res, cur) {
      r.classList.remove('is-loading');
      if (res.error) {
        r.classList.add('is-unknown');
        badge.textContent = res.error === 'rate_limited' ? 'Try again shortly' : 'Could not check';
        btn.textContent = 'Check in store';
        btn.href = cartUrl(domain);
        return;
      }
      var label = res.years > 1 ? res.years + ' years' : 'year';
      if (res.available) {
        r.classList.add('is-available');
        badge.textContent = 'Available';
        price.innerHTML = '';
        price.appendChild(document.createTextNode(money(cur, res.price)));
        price.appendChild(el('small', null, ' / ' + label));
      } else {
        r.classList.add('is-taken');
        badge.textContent = 'Taken';
        btn.remove();
      }
    };
    return r;
  }

  function panelFor(form) {
    var panel = form._dsr;
    if (!panel) {
      panel = el('div', 'dsr');
      panel.setAttribute('aria-live', 'polite');
      var anchor = form;
      form.parentNode.insertBefore(panel, anchor.nextSibling);
      form._dsr = panel;
    }
    panel.innerHTML = '';
    return panel;
  }

  function message(panel, text, domain, target) {
    var m = el('div', 'dsr-msg');
    m.appendChild(el('span', null, text));
    if (domain) {
      var a = el('a', 'dsr-link', 'Search in our store');
      a.href = cartUrl(domain);
      a.target = target || '_self';
      m.appendChild(a);
    }
    panel.appendChild(m);
  }

  function check(domain) {
    return getJSON(API + '?domain=' + encodeURIComponent(domain)).catch(function () {
      return { error: 'network' };
    });
  }

  function search(form, query) {
    var target = form.getAttribute('target') || '_self';
    var panel = panelFor(form);
    var main = row(query, target);
    panel.appendChild(main);

    return Promise.all([prices(), check(query)]).then(function (both) {
      var p = both[0], res = both[1];
      var sld = res.sld || query.split('.')[0];

      if (res._status === 422 && res.error === 'invalid_domain') {
        panel.innerHTML = '';
        message(panel, 'Please type a domain name using letters, numbers and dashes, for example mybrand.com.');
        return;
      }
      if (res.error === 'tld_not_offered') {
        panel.innerHTML = '';
        message(panel, 'We don\'t sell ' + res.tld + ' domains yet. Here are other options for "' + sld + '":');
      } else if (res.error === 'rate_limited') {
        panel.innerHTML = '';
        message(panel, 'You have searched a lot in a short time. Please wait a few minutes, or search in our store.', query, target);
        return;
      } else {
        main.querySelector('.dsr-domain').textContent = res.domain || query;
        if (res.domain) main.querySelector('.dsr-btn').href = addUrl(res.domain);
        main._set(res, p.currency);
        main.classList.add('is-main');
      }

      var mainTld = res.tld || '';
      var others = Object.keys(p.tlds).filter(function (t) { return t !== mainTld; }).slice(0, SUGGEST);
      if (!others.length) return;
      panel.appendChild(el('div', 'dsr-head', 'More options'));
      others.forEach(function (t) {
        var d = sld + t;
        var r = row(d, target);
        panel.appendChild(r);
        check(d).then(function (x) { r._set(x, p.currency); });
      });
    });
  }

  document.querySelectorAll('form').forEach(function (form) {
    var type = form.querySelector('input[name="domain"]');
    var input = form.querySelector('input[name="query"]');
    if (!type || type.value !== 'register' || !input) return;

    form.addEventListener('submit', function (e) {
      var q = input.value.trim().toLowerCase();
      if (!q) return;
      // A TLD picked in the form's dropdown is used when the visitor typed only a name
      var sel = form.querySelector('select');
      if (q.indexOf('.') === -1 && sel && /^\.[a-z.]+$/.test(sel.value)) q += sel.value;

      e.preventDefault();
      var btn = form.querySelector('[type="submit"]');
      if (btn) btn.disabled = true;
      search(form, q).catch(function () {
        // endpoint unreachable: behave like before and open the WHMCS cart
        form.submit();
      }).then(function () {
        if (btn) btn.disabled = false;
      });
    });
  });
})();
