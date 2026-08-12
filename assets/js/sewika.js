/* ==========================================================================
   Sewika Packers and Movers — site behaviour
   --------------------------------------------------------------------------
   Plain browser JavaScript, no jQuery. Bootstrap's own bundle already handles
   the navbar collapse, dropdowns, modal, accordion and carousel, so the only
   things here are the pieces Bootstrap does not provide:

     1. Sticky header shadow
     2. Stat counters that roll up when scrolled into view
     3. Reveal-on-scroll
     4. Hero quote form submit

   Every block is independent — if one element is missing from a page, the
   rest still run.
   ========================================================================== */
(function () {
  'use strict';

  /* Users who asked their OS to reduce motion get the end state immediately. */
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;


  /* 1. Sticky header ------------------------------------------------------
     Adds a shadow once the page is scrolled, so the header separates from
     the content underneath it.                                            */
  var header = document.querySelector('.sw-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('sw-stuck', window.scrollY > 8);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }


  /* 2. Stat counters ------------------------------------------------------
     Markup: <span class="sw-count" data-count-to="12500">0</span>
     Counts from 0 to data-count-to the first time it becomes visible.      */
  var counters = document.querySelectorAll('.sw-count');

  var runCounter = function (el) {
    var target = parseFloat(el.getAttribute('data-count-to')) || 0;
    var duration = 1600;
    var started = null;

    var tick = function (now) {
      if (started === null) started = now;
      var progress = Math.min((now - started) / duration, 1);
      // ease-out: fast at first, settling at the end
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(target * eased).toLocaleString('en-IN');
      if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
  };

  if (counters.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      // No animation — just show the final numbers.
      counters.forEach(function (el) {
        var target = parseFloat(el.getAttribute('data-count-to')) || 0;
        el.textContent = target.toLocaleString('en-IN');
      });
    } else {
      var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          runCounter(entry.target);
          counterObserver.unobserve(entry.target);   // only ever runs once
        });
      }, { threshold: 0.4 });

      counters.forEach(function (el) { counterObserver.observe(el); });
    }
  }


  /* 3. Reveal on scroll ---------------------------------------------------
     Markup: add class "sw-reveal" to anything that should fade up.
     Replaces the AOS library, which cost a CSS + JS request for this one
     effect.                                                                */
  var reveals = document.querySelectorAll('.sw-reveal');

  if (reveals.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      reveals.forEach(function (el) { el.classList.add('sw-in'); });
    } else {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('sw-in');
          revealObserver.unobserve(entry.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

      reveals.forEach(function (el) { revealObserver.observe(el); });
    }
  }


  /* 4. Quote forms --------------------------------------------------------
     Used by both the hero form and the "Get a Quote" modal. A form opts in
     with  data-sw-quote-form  and carries its own endpoint in data-action,
     so no PHP is needed in this file.

     The endpoint (contacts/booking, unchanged) replies with:
       "1"   saved
       "0"   the insert failed
       HTML  a ready-made alert block when validation rejected the input     */
  document.querySelectorAll('[data-sw-quote-form]').forEach(function (form) {
    var result = form.querySelector('[data-sw-quote-result]');
    var submit = form.querySelector('[type="submit"]');

    var say = function (html) { if (result) result.innerHTML = html; };

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      say('<div class="alert alert-info py-2 mb-0">Sending your request…</div>');
      if (submit) submit.disabled = true;

      fetch(form.getAttribute('data-action'), {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (response) { return response.text(); })
        .then(function (text) {
          var reply = text.trim();

          if (reply === '1') {
            form.reset();
            say('<div class="alert alert-success py-2 mb-0">' +
                'Thank you. We have your request and will call you shortly.' +
                '</div>');
          } else if (reply === '0') {
            say('<div class="alert alert-danger py-2 mb-0">' +
                'We could not save your request. Please call us instead.' +
                '</div>');
          } else {
            say(reply);
          }
        })
        .catch(function () {
          say('<div class="alert alert-danger py-2 mb-0">' +
              'Network error. Please check your connection and try again.' +
              '</div>');
        })
        .finally(function () {
          if (submit) submit.disabled = false;
        });
    });
  });


  /* 5. Address autocomplete ----------------------------------------------
     Wraps the existing places/autocomplete and places/details endpoints.

     Markup contract:
       <div class="sw-autocomplete" data-sw-autocomplete="mf1">
         <input id="mf1_input">
         <div class="sw-suggestions" id="mf1_suggestions"></div>
       </div>
       <input type="hidden" id="mf1city">      <!-- filled on select -->
       <input type="hidden" id="mf1state">
       <input type="hidden" id="mf1_address">

     If the lookup fails the field still works as free text, so the form is
     never blocked by the Places API being unavailable.                     */
  document.querySelectorAll('[data-sw-autocomplete]').forEach(function (wrap) {
    var prefix = wrap.getAttribute('data-sw-autocomplete');
    var form   = wrap.closest('form');
    if (!form) return;

    var input = document.getElementById(prefix + '_input');
    var box   = document.getElementById(prefix + '_suggestions');
    var searchUrl  = form.getAttribute('data-autocomplete-url');
    var detailsUrl = form.getAttribute('data-place-details-url');
    if (!input || !box || !searchUrl) return;

    var timer = null;

    var note = function (message) {
      box.innerHTML = '<div class="sw-suggestion-note">' + message + '</div>';
    };

    var choose = function (placeId, label) {
      box.innerHTML = '';
      input.value = label;
      // Fall back to the typed label if the details lookup gives us nothing.
      document.getElementById(prefix + '_address').value = label;

      if (!detailsUrl || !placeId) return;

      var body = new FormData();
      body.append('id', placeId);

      fetch(detailsUrl, { method: 'POST', body: body })
        .then(function (r) { return r.json(); })
        .then(function (place) {
          var city = '', state = '';

          (place.addressComponents || []).forEach(function (c) {
            var types = c.types || [];
            if (!city && (types.indexOf('locality') > -1 ||
                          types.indexOf('administrative_area_level_2') > -1 ||
                          types.indexOf('postal_town') > -1 ||
                          types.indexOf('sublocality') > -1)) {
              city = c.longText;
            }
            if (types.indexOf('administrative_area_level_1') > -1) {
              state = c.longText;
            }
          });

          if (place.formattedAddress) {
            input.value = place.formattedAddress;
            document.getElementById(prefix + '_address').value = place.formattedAddress;
          }
          if (city)  document.getElementById(prefix + 'city').value = city;
          if (state) document.getElementById(prefix + 'state').value = state;
        })
        .catch(function () { /* free text already stored — nothing to do */ });
    };

    input.addEventListener('input', function () {
      var q = input.value.trim();
      clearTimeout(timer);

      // Whatever they typed is the value until they pick a suggestion.
      document.getElementById(prefix + 'city').value = q;

      if (q.length < 3) { box.innerHTML = ''; return; }

      note('Searching…');

      timer = setTimeout(function () {
        var body = new FormData();
        body.append('q', q);

        fetch(searchUrl, { method: 'POST', body: body })
          .then(function (r) { return r.json(); })
          .then(function (list) {
            box.innerHTML = '';
            if (!Array.isArray(list) || !list.length) {
              note('No matches — you can type the address yourself.');
              return;
            }
            list.forEach(function (item) {
              var btn = document.createElement('button');
              btn.type = 'button';
              btn.innerHTML = '<i class="fas fa-location-dot"></i><span></span>';
              btn.querySelector('span').textContent = item.text;
              btn.addEventListener('click', function () { choose(item.id, item.text); });
              box.appendChild(btn);
            });
          })
          .catch(function () {
            note('Address lookup is unavailable — please type it in.');
          });
      }, 300);
    });

    // Close the list when focus moves away from this field.
    document.addEventListener('click', function (e) {
      if (!wrap.contains(e.target)) box.innerHTML = '';
    });
  });

})();
