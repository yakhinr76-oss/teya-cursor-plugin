// Bundled to assets/dist/main.js
(function () {
  'use strict';

  var cfg = window.zhirafUfa || {};
  var CONSENT_KEY = 'zhiraf_cookie_consent';
  var pendingGoals = [];

  function qs(sel, ctx) {
    return (ctx || document).querySelector(sel);
  }
  function qsa(sel, ctx) {
    return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
  }

  function metrikaId() {
    var meta = window.zhirafMetrika || {};
    if (!meta.id) return null;
    var n = parseInt(meta.id, 10);
    return n ? n : null;
  }

  function flushPendingGoals() {
    if (!metrikaId() || typeof window.ym !== 'function') return;
    while (pendingGoals.length) {
      var item = pendingGoals.shift();
      try {
        window.ym(metrikaId(), 'reachGoal', item.name, item.params || {});
      } catch (e) { /* ignore */ }
    }
  }

  window.zhirafTrack = function zhirafTrack(eventName, params) {
    params = params || {};
    var id = metrikaId();
    if (id && typeof window.ym === 'function') {
      try {
        window.ym(id, 'reachGoal', eventName, params);
      } catch (e) { /* ignore */ }
    } else if (id && localStorage.getItem(CONSENT_KEY)) {
      pendingGoals.push({ name: eventName, params: params });
    }
    if (typeof window.gtag === 'function') {
      try {
        window.gtag('event', eventName, params);
      } catch (e) { /* ignore */ }
    }
  };

  document.addEventListener('zhiraf:cookie-accepted', function () {
    setTimeout(flushPendingGoals, 1500);
  });
  if (localStorage.getItem(CONSENT_KEY)) {
    setInterval(function () {
      if (window.zhirafMetrika && window.zhirafMetrika.ready) {
        flushPendingGoals();
      }
    }, 500);
  }

  function phonePlacement(el) {
    if (el.closest('.site-header') || el.classList.contains('header-phone')) return 'header';
    if (el.closest('#sticky-mobile-cta')) return 'sticky';
    if (el.closest('#home-guarantees-bar')) return 'trust';
    if (el.closest('.site-footer')) return 'footer';
    if (el.closest('.site-main--contacts')) return 'contacts';
    return 'other';
  }

  function quizOpenGoal(btn) {
    var ctx = btn.getAttribute('data-cta-context');
    if (ctx) {
      window.zhirafTrack(ctx, {
        hotel: btn.getAttribute('data-tour-hotel') || '',
        context: ctx,
      });
      return;
    }
    if (btn.closest('.site-header')) {
      window.zhirafTrack('cta_header_quiz_open');
      return;
    }
    if (btn.closest('.hero-premium')) {
      window.zhirafTrack('cta_hero_quiz_open');
      return;
    }
    if (btn.closest('#sticky-mobile-cta')) {
      window.zhirafTrack('cta_sticky_quiz_open');
      return;
    }
    if (btn.closest('.site-footer')) {
      window.zhirafTrack('cta_footer_quiz_open');
      return;
    }
    var panel = btn.closest('.audience-tabs__panel');
    if (panel) {
      window.zhirafTrack('cta_audience_quiz_open', {
        segment: panel.getAttribute('data-audience-panel') || 'unknown',
      });
      return;
    }
    if (btn.closest('#lead-action')) {
      window.zhirafTrack('cta_lead_section_quiz_open');
      return;
    }
    if (btn.closest('#life-scenarios')) {
      window.zhirafTrack(btn.getAttribute('data-cta-context') || 'scenario_quiz_open');
      return;
    }
    if (btn.closest('.how-it-works')) {
      window.zhirafTrack('cta_section_quiz_open', { section: 'how-it-works' });
      return;
    }
    if (document.body.classList.contains('page-template-page-tour') || btn.closest('.tour-hub')) {
      window.zhirafTrack('cta_tour_hub_quiz_open');
      return;
    }
    if (document.body.classList.contains('page-template-page-o-nas')) {
      window.zhirafTrack('cta_about_quiz_open');
      return;
    }
    window.zhirafTrack('cta_section_quiz_open', { section: 'other' });
  }

  function messengerChannel(el) {
    var ch = el.getAttribute('data-channel');
    if (ch) return ch;
    var href = (el.getAttribute('href') || '').toLowerCase();
    if (href.indexOf('vk.com') !== -1) return 'vk';
    if (href.indexOf('t.me') !== -1 || href.indexOf('telegram') !== -1) return 'telegram';
    if (href.indexOf('wa.me') !== -1 || href.indexOf('whatsapp') !== -1) return 'whatsapp';
    return 'unknown';
  }

  document.addEventListener('click', function (e) {
    // Any tel: link on the site (header, footer, contacts page, cards) counts as phone_click.
    var phone = e.target.closest('a[href^="tel:"]');
    if (phone) {
      window.zhirafTrack('phone_click', { placement: phonePlacement(phone) });
      return;
    }
    var email = e.target.closest('a[data-track="email"]');
    if (email) {
      window.zhirafTrack('email_click', { placement: email.closest('.site-footer') ? 'footer' : 'other' });
      return;
    }
    var blog = e.target.closest('a[data-track="blog_teaser"]');
    if (blog) {
      window.zhirafTrack('blog_teaser_click');
      return;
    }
    var messenger = e.target.closest('a[data-track="messenger"]');
    if (!messenger) {
      var maybe = e.target.closest('a[href*="vk.com"], a[href*="t.me"], a[href*="wa.me"], a[href*="whatsapp"]');
      if (maybe && !maybe.getAttribute('data-track')) messenger = maybe;
    }
    if (messenger) {
      var hotelId = messenger.getAttribute('data-uon-hotel-id') || '';
      window.zhirafTrack('messenger_click', {
        channel: messengerChannel(messenger),
        hotel_id: hotelId
      });
      if (hotelId && cfg.ajaxUrl) {
        try {
          var intent = new FormData();
          intent.append('action', 'zhiraf_hotel_intent');
          intent.append('nonce', cfg.nonce || '');
          intent.append('uon_hotel_id', hotelId);
          intent.append('hotel_name', messenger.getAttribute('data-hotel-name') || '');
          intent.append('channel', messengerChannel(messenger));
          if (navigator.sendBeacon) {
            navigator.sendBeacon(cfg.ajaxUrl, intent);
          }
        } catch (err) {}
      }
    }
  });

  qsa('.dest-premium-card, .dest-card').forEach(function (card) {
    card.addEventListener('click', function () {
      var country = card.getAttribute('data-dest') || 'unknown';
      window.zhirafTrack('dest_card_click', { country: country });
    });
  });

  /* Mobile nav — is-open на ul.primary-menu (см. _mobile-responsiveness.scss) */
  var toggle = qs('.nav-toggle');
  var menuWrap = qs('#primary-menu-wrap');
  var menuList = menuWrap ? qs('.primary-menu', menuWrap) : null;
  if (toggle && menuList) {
    toggle.addEventListener('click', function () {
      var open = menuList.classList.toggle('is-open');
      if (menuWrap) {
        menuWrap.classList.toggle('is-open', open);
      }
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* Destination filter (tabs or legacy chips) */
  function bindDestFilter(bar, tabSelector) {
    var tabs = qsa(tabSelector, bar);
    var section = bar.closest('.destinations') || bar.parentElement;
    var cards = qsa('.dest-card, .dest-premium-card', section);
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (c) { c.classList.remove('is-active'); });
        tab.classList.add('is-active');
        var filter = tab.getAttribute('data-filter');
        cards.forEach(function (card) {
          var dest = card.getAttribute('data-dest');
          var show = filter === 'all' || dest === filter;
          card.classList.toggle('is-hidden', !show);
        });
      });
    });
  }
  qsa('.dest-tabs').forEach(function (bar) { bindDestFilter(bar, '.tab-btn'); });
  qsa('.ai-meal-tabs').forEach(function (bar) {
    var tabs = qsa('.tab-btn', bar);
    var section = bar.closest('.section') || bar.parentElement;
    var cards = qsa('.tour-card', section);
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (c) { c.classList.remove('is-active'); });
        tab.classList.add('is-active');
        var filter = tab.getAttribute('data-filter');
        cards.forEach(function (card) {
          var dest = card.getAttribute('data-dest') || '';
          var show = filter === 'all';
          if (!show && filter === 'islands') {
            show = dest === 'tailand' || dest === 'vietnam';
          } else if (!show) {
            show = dest === filter;
          }
          card.classList.toggle('is-hidden', !show);
        });
      });
    });
  });
  qsa('.chip-filter').forEach(function (bar) {
    if (bar.classList.contains('chip-filter--offers')) {
      return;
    }
    bindDestFilter(bar, '.chip');
  });

  /* Tour price filter tabs */
  function bindTourFilter(bar) {
    var tabs = qsa('[data-tour-filter]', bar);
    var section = bar.closest('.section--unified-catalog') || bar.closest('.section--hot-tours') || bar.closest('.section--dest-tours') || bar.parentElement;
    var wraps = qsa('.dest-tour-card-wrap', section);
    var cards = qsa('.tour-card', section);
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (c) {
          c.classList.remove('is-active');
          c.setAttribute('aria-selected', 'false');
        });
        tab.classList.add('is-active');
        tab.setAttribute('aria-selected', 'true');
        var filter = tab.getAttribute('data-tour-filter');
        function applyFilter(card) {
          var dest = card.getAttribute('data-dest') || '';
          if (filter === 'all') {
            return card.getAttribute('data-catalog-all') === '1';
          }
          if (filter === 'rossiya-domestic') {
            return dest === 'rossiya' || dest === 'abkhaziya';
          }
          var region = card.getAttribute('data-tour-region') || '';
          return dest === filter || (region && region === filter);
        }
        if (wraps.length) {
          wraps.forEach(function (wrap) {
            var card = qs('.tour-card', wrap) || wrap;
            wrap.classList.toggle('is-hidden', !applyFilter(card));
          });
		} else {
          cards.forEach(function (card) {
            card.classList.toggle('is-hidden', !applyFilter(card));
          });
        }
      });
    });
    var activeTab = tabs.filter(function (t) { return t.classList.contains('is-active'); })[0] || tabs[0];
    if (activeTab) {
      activeTab.click();
    }
  }
  qsa('.tour-tabs, .dest-tour-tabs').forEach(function (bar) {
    if (bar.id === 'tour-tabs') {
      return;
    }
    bindTourFilter(bar);
  });

  /* Homepage unified catalog: #tour-tabs + #tours-grid (data-filter / data-category) */
  function initHomeUnifiedCatalog() {
    var tabsContainer = document.getElementById('tour-tabs');
    var grid = document.getElementById('tours-grid');
    if (!tabsContainer || !grid) {
      return;
    }
    var cards = qsa('.tour-card', grid);
    if (!cards.length) {
      return;
    }
    var fadeMs = 200;

    function setActiveTab(activeBtn) {
      qsa('.tab-btn', tabsContainer).forEach(function (btn) {
        var on = btn === activeBtn;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    }

    function cardMatches(card, filter) {
      if (filter === 'all') {
        return card.getAttribute('data-catalog-all') === '1';
      }
      return card.getAttribute('data-category') === filter;
    }

    function showCard(card) {
      card.style.display = '';
      requestAnimationFrame(function () {
        card.style.opacity = '1';
        card.style.transform = 'scale(1)';
      });
    }

    function hideCard(card) {
      card.style.opacity = '0';
      card.style.transform = 'scale(0.97)';
      window.setTimeout(function () {
        if (card.style.opacity === '0') {
          card.style.display = 'none';
        }
      }, fadeMs);
    }

    function filterCards(filter) {
      cards.forEach(function (card) {
        if (cardMatches(card, filter)) {
          showCard(card);
        } else {
          hideCard(card);
        }
      });
      var capture = qs('[data-catalog-capture]', grid);
      if (capture) {
        capture.style.display = '';
        capture.style.opacity = '1';
        capture.style.transform = 'scale(1)';
      }
    }

    tabsContainer.addEventListener('click', function (e) {
      var clickedBtn = e.target.closest('.tab-btn');
      if (!clickedBtn || !tabsContainer.contains(clickedBtn)) {
        return;
      }
      var filterValue = clickedBtn.getAttribute('data-filter');
      if (!filterValue) {
        return;
      }
      setActiveTab(clickedBtn);
      filterCards(filterValue);
    });

    var defaultActive = qs('.tab-btn.is-active', tabsContainer) || qs('.tab-btn', tabsContainer);
    if (defaultActive) {
      setActiveTab(defaultActive);
      filterCards(defaultActive.getAttribute('data-filter') || 'all');
    }
  }
  initHomeUnifiedCatalog();

  function initExpressVacationFilter() {
    qsa('[data-express-vacation]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-express-vacation');
        var ctx = btn.getAttribute('data-cta-context');
        if (ctx) {
          window.zhirafTrack(ctx, { filter: filter || '' });
        } else {
          window.zhirafTrack('express_vacation_filter', { filter: filter || '' });
        }
        var catalog = document.getElementById('tour-catalog');
        if (catalog) {
          catalog.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        if (!filter) {
          return;
        }
        window.setTimeout(function () {
          var tab = qs('#tour-tabs .tab-btn[data-filter="' + filter + '"]');
          if (tab) {
            tab.click();
            tab.classList.add('catalog-pills__btn--pulse');
            window.setTimeout(function () {
              tab.classList.remove('catalog-pills__btn--pulse');
            }, 1200);
          }
        }, 450);
      });
    });
  }
  initExpressVacationFilter();

  qsa('[data-tour-show-more]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var sel = btn.getAttribute('data-target');
      var grid = sel ? qs(sel) : null;
      if (!grid) return;
      qsa('.dest-tour-card-wrap.is-collapsed', grid).forEach(function (wrap) {
        wrap.classList.remove('is-collapsed');
      });
      btn.hidden = true;
    });
  });

  /* Audience tabs */
  var audienceRoot = qs('.audience-tabs');
  if (audienceRoot) {
    var aTabs = qsa('.audience-tabs__tab', audienceRoot);
    var aPanels = qsa('.audience-tabs__panel', audienceRoot);
    aTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var id = tab.getAttribute('data-audience');
        aTabs.forEach(function (t) {
          var on = t === tab;
          t.classList.toggle('is-active', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        aPanels.forEach(function (panel) {
          var show = panel.getAttribute('data-audience-panel') === id;
          panel.classList.toggle('is-active', show);
          panel.hidden = !show;
        });
        if (id) {
          window.zhirafTrack('audience_tab_' + id);
        }
      });
    });
  }

  /* Sticky mobile CTA after catalog block */
  var catalogBlock = qs('#tour-catalog');
  var stickyCta = qs('#sticky-mobile-cta');
  if (catalogBlock && stickyCta && window.matchMedia('(max-width: 768px)').matches) {
    var stickyObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting && entry.boundingClientRect.top < 0) {
          stickyCta.removeAttribute('hidden');
        } else {
          stickyCta.setAttribute('hidden', '');
        }
      });
    }, { threshold: 0 });
    stickyObs.observe(catalogBlock);
  }

  /* Cookie banner */
  var banner = qs('#cookie-banner');
  var accept = qs('#cookie-accept');
  function showBanner() {
    if (!banner) return;
    if (!localStorage.getItem(CONSENT_KEY)) {
      banner.removeAttribute('hidden');
    }
  }
  if (accept) {
    accept.addEventListener('click', function () {
      localStorage.setItem(CONSENT_KEY, '1');
      if (banner) banner.setAttribute('hidden', '');
      document.dispatchEvent(new CustomEvent('zhiraf:cookie-accepted'));
    });
  }
  showBanner();

  /* Quiz wizard (modal #quiz-form only) */
  var modal = qs('#quiz-modal');
  var quizForm = qs('#quiz-form');
  var quizAutoCloseTimer = null;

  function isModalQuizForm(form) {
    return !!(form && form.id === 'quiz-form' && modal && modal.contains(form));
  }

  function resetQuizModalState() {
    if (!modal || !quizForm) {
      return;
    }
    var body = qs('#quiz-modal-body', modal);
    var success = qs('#quiz-success-state', modal);
    if (body) {
      body.hidden = false;
      body.classList.remove('quiz-modal__body--hiding');
    }
    if (success) {
      success.hidden = true;
      success.classList.remove('quiz-modal__success--visible');
    }
    if (quizAutoCloseTimer) {
      clearTimeout(quizAutoCloseTimer);
      quizAutoCloseTimer = null;
    }
    quizForm.reset();
    if (typeof quizForm._zhirafQuizGoStep === 'function') {
      quizForm._zhirafQuizGoStep(1);
    }
    updateQuizSubmitLabel(quizForm);
    var submitBtn = quizForm.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.removeAttribute('aria-busy');
    }
    var status = qs('.form-status', quizForm);
    if (status) {
      status.textContent = '';
      status.classList.remove('is-success', 'is-error');
    }
  }

  function showQuizModalSuccess() {
    if (!modal) {
      return;
    }
    var body = qs('#quiz-modal-body', modal);
    var success = qs('#quiz-success-state', modal);
    if (!body || !success) {
      return;
    }
    body.classList.add('quiz-modal__body--hiding');
    window.setTimeout(function () {
      body.hidden = true;
      body.classList.remove('quiz-modal__body--hiding');
      success.hidden = false;
      window.requestAnimationFrame(function () {
        success.classList.add('quiz-modal__success--visible');
      });
    }, 220);
    if (quizAutoCloseTimer) {
      clearTimeout(quizAutoCloseTimer);
    }
    quizAutoCloseTimer = window.setTimeout(function () {
      closeQuiz();
    }, 3000);
  }

  function closeQuiz() {
    if (!modal) return;
    modal.classList.add('quiz-modal--closing');
    window.setTimeout(function () {
      modal.classList.remove('quiz-modal--closing');
      resetQuizModalState();
      modal.setAttribute('hidden', '');
      modal.setAttribute('inert', '');
      document.body.style.overflow = '';
      document.body.classList.remove('quiz-open');
    }, 280);
  }
  function trackQuizStep(stepIndex) {
    window.zhirafTrack('quiz_step_' + (stepIndex + 1), { step: stepIndex + 1 });
  }

  function fieldValue(form, name) {
    var el = form.querySelector('[name="' + name + '"]');
    if (!el) return '';
    if (el.type === 'radio') {
      var checked = form.querySelector('[name="' + name + '"]:checked');
      return checked ? checked.value : '';
    }
    return el.value || '';
  }

  function syncQuizWishes(form) {
    var wishes = qs('[name="quiz_wishes"]', form);
    if (!wishes) return;
    var parts = [
      fieldValue(form, 'quiz_destination') ? 'Куда: ' + fieldValue(form, 'quiz_destination') : '',
      fieldValue(form, 'quiz_composition') ? 'Состав: ' + fieldValue(form, 'quiz_composition') : '',
      fieldValue(form, 'quiz_child_age') ? 'Ребёнок: ' + fieldValue(form, 'quiz_child_age') : '',
      fieldValue(form, 'quiz_timing') ? 'Срок: ' + fieldValue(form, 'quiz_timing') : '',
      fieldValue(form, 'quiz_duration') ? 'Ночей: ' + fieldValue(form, 'quiz_duration') : '',
      fieldValue(form, 'quiz_channel') ? 'Связь: ' + fieldValue(form, 'quiz_channel') : '',
    ].filter(Boolean);
    wishes.value = parts.join('. ');
    var month = qs('[name="quiz_month"]', form);
    if (month && fieldValue(form, 'quiz_timing')) {
      month.value = fieldValue(form, 'quiz_timing');
    }
  }

  function messengerSubmitLabelText(channel, variant) {
    variant = variant || 'quiz';
    if (variant === 'compare') {
      if (channel === 'MAX') {
        return 'Отправить в MAX →';
      }
      if (channel === 'Telegram') {
        return 'Отправить в Telegram →';
      }
      return 'Отправить в WhatsApp →';
    }
    if (channel === 'MAX') {
      return variant === 'lead'
        ? 'Получить PDF-гид в MAX →'
        : 'Получить расчёт туров в MAX →';
    }
    if (channel === 'Telegram') {
      return variant === 'lead'
        ? 'Получить PDF-гид в Telegram →'
        : 'Получить расчёт туров в Telegram →';
    }
    return variant === 'lead'
      ? 'Получить PDF-гид в WhatsApp →'
      : 'Получить расчёт туров в WhatsApp →';
  }

  function hubMessengerGoLabel(channel) {
    channel = channel || 'WhatsApp';
    if (channel === 'MAX') {
      return 'Написать в MAX →';
    }
    if (channel === 'Telegram') {
      return 'Написать в Telegram →';
    }
    return 'Написать в WhatsApp →';
  }

  function whatsappUrlWithText(base, text) {
    base = (base || '').trim();
    text = (text || '').trim();
    if (!base) {
      return '';
    }
    if (!text) {
      return base;
    }
    var sep = base.indexOf('?') !== -1 ? '&' : '?';
    return base + sep + 'text=' + encodeURIComponent(text);
  }

  function buildMessengerChannelUrls(text) {
    var cfg = window.zhirafUfa || {};
    var waBase = cfg.waBase || 'https://wa.me/79018105018';
    var page = window.location.href.split('#')[0];
    return {
      whatsapp: whatsappUrlWithText(waBase, text),
      telegram: 'https://t.me/share/url?url=' + encodeURIComponent(page) + '&text=' + encodeURIComponent(text),
      max: 'https://max.ru/:share?text=' + encodeURIComponent(text),
    };
  }

  function copyMessengerPrefill(text) {
    text = (text || '').trim();
    if (!text) {
      return Promise.resolve(false);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      return navigator.clipboard.writeText(text).then(function () {
        return true;
      }).catch(function () {
        return copyMessengerPrefillFallback(text);
      });
    }
    return Promise.resolve(copyMessengerPrefillFallback(text));
  }

  function copyMessengerPrefillFallback(text) {
    try {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'absolute';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      var ok = document.execCommand('copy');
      document.body.removeChild(ta);
      return !!ok;
    } catch (err) {
      return false;
    }
  }

  function showHubMessengerToast(wrap, message) {
    if (!wrap) return;
    var toast = qs('[data-hub-messenger-toast]', wrap);
    if (!toast) return;
    toast.textContent = message;
    clearTimeout(wrap._hubMessengerToastTimer);
    wrap._hubMessengerToastTimer = window.setTimeout(function () {
      toast.textContent = '';
    }, 4200);
  }

  function refreshHubMessengerCta(wrap, text) {
    if (!wrap) {
      return;
    }
    wrap.setAttribute('data-messenger-prefill', text || '');
    var urls = buildMessengerChannelUrls(text || '');
    wrap.setAttribute('data-messenger-urls', JSON.stringify(urls));
    if (wrap.dataset.hubMessengerCtaInit === '1' && typeof wrap._hubMessengerSync === 'function') {
      wrap._hubMessengerSync();
    }
  }

  function initHubMessengerCta(root) {
    var scope = root || document;
    qsa('[data-hub-messenger-cta]', scope).forEach(function (wrap) {
      if (wrap.dataset.hubMessengerCtaInit === '1') {
        return;
      }
      wrap.dataset.hubMessengerCtaInit = '1';
      var go = qs('[data-hub-messenger-go]', wrap);
      var picker = qs('[data-messenger-picker]', wrap);
      if (!go || !picker) {
        return;
      }
      var radios = qsa('input[type="radio"]', picker);
      function readUrlMap() {
        var urlMap = {};
        try {
          urlMap = JSON.parse(wrap.getAttribute('data-messenger-urls') || '{}');
        } catch (err) {
          urlMap = {};
        }
        return {
          WhatsApp: urlMap.whatsapp || urlMap.WhatsApp || '',
          Telegram: urlMap.telegram || urlMap.Telegram || '',
          MAX: urlMap.max || urlMap.MAX || '',
        };
      }
      function activeChannel() {
        var channel = 'WhatsApp';
        radios.forEach(function (radio) {
          if (radio.checked) {
            channel = radio.value;
          }
        });
        return channel;
      }
      function sync() {
        var channelUrls = readUrlMap();
        var channel = activeChannel();
        go.href = channelUrls[channel] || channelUrls.WhatsApp || '#';
        go.textContent = hubMessengerGoLabel(channel);
      }
      wrap._hubMessengerSync = sync;
      radios.forEach(function (radio) {
        radio.addEventListener('change', sync);
      });
      sync();
      go.addEventListener('click', function (e) {
        var channel = activeChannel();
        var prefill = wrap.getAttribute('data-messenger-prefill') || '';
        if (channel === 'Telegram') {
          copyMessengerPrefill(prefill).then(function () {
            showHubMessengerToast(wrap, 'Текст запроса скопирован');
          });
          return;
        }
        if (channel === 'MAX') {
          e.preventDefault();
          copyMessengerPrefill(prefill).then(function () {
            showHubMessengerToast(wrap, 'Текст запроса скопирован — вставьте в чат');
            var href = go.getAttribute('href');
            if (href && href !== '#') {
              window.open(href, '_blank', 'noopener,noreferrer');
            }
          });
        }
      });
    });
  }

  function initMessengerPicker(form) {
    if (!form || form.dataset.messengerPickerInit === '1') {
      return;
    }
    var picker = qs('[data-messenger-picker]', form);
    if (!picker) {
      return;
    }
    form.dataset.messengerPickerInit = '1';
    var variant = form.getAttribute('data-messenger-variant');
    if (!variant) {
      variant = form.id === 'lead-magnet-form' || form.getAttribute('data-form-context') === 'home-lead-magnet' ? 'lead' : 'quiz';
    }
    var submit = qs('[data-messenger-submit-label]', form);
    var radios = qsa('input[type="radio"]', picker);
    if (!radios.length) {
      return;
    }
    var radioName = radios[0].name;

    function sync() {
      var channel = fieldValue(form, radioName) || 'WhatsApp';
      if (submit) {
        submit.textContent = messengerSubmitLabelText(channel, variant);
      }
      var hidden = qs('[name="contact_channel"]', form);
      if (hidden) {
        hidden.value = channel;
      }
    }

    radios.forEach(function (input) {
      input.addEventListener('change', sync);
    });
    sync();
  }

  function updateQuizSubmitLabel(form) {
    var btn = qs('[data-quiz-submit-label]', form);
    var channel = fieldValue(form, 'quiz_channel') || 'WhatsApp';
    if (!btn) return;
    btn.textContent = messengerSubmitLabelText(channel, 'quiz');
  }

  function initQuizWizard(form) {
    if (!form) return;
    if (form.dataset.quizWizardInit === '1') {
      return;
    }
    form.dataset.quizWizardInit = '1';
    var steps = qsa('.quiz-step', form);
    if (!steps.length) return;
    var current = 0;
    var progressBar = qs('.quiz-wizard__progress-bar', form);
    var progressLabel = qs('[data-quiz-progress-label]', form);

    var progressPercent = qs('[data-quiz-progress-percent]', form);
    var stepTitles = [
      'Шаг 1 из 4: Куда планируете полететь?',
      'Шаг 2 из 4: В каком составе летите?',
      'Шаг 3 из 4: Даты вылета и длительность',
      'Финальный шаг: Получение подборки',
    ];
    var stepPercents = ['25%', '50%', '75%', '100%'];

    function updateProgress(n) {
      if (progressBar) {
        progressBar.style.width = stepPercents[n] || '25%';
      }
      if (progressPercent) {
        progressPercent.textContent = stepPercents[n] || '25%';
      }
      if (progressLabel) {
        progressLabel.textContent = stepTitles[n] || stepTitles[0];
      }
    }

    function validateQuizStep(stepEl) {
      if (!stepEl) return false;
      var radioGroups = {};
      qsa('input[type="radio"]', stepEl).forEach(function (field) {
        if (field.required || field.hasAttribute('required')) {
          radioGroups[field.name] = true;
        }
      });
      var ok = true;
      Object.keys(radioGroups).forEach(function (name) {
        if (!form.querySelector('[name="' + name + '"]:checked')) {
          ok = false;
        }
      });
      qsa('input[type="tel"], select, textarea', stepEl).forEach(function (field) {
        if (field.required && !field.checkValidity()) {
          ok = false;
          field.reportValidity();
        }
      });
      return ok;
    }

    function goStep(stepNumber) {
      var n = stepNumber - 1;
      if (n < 0 || n >= steps.length) return;
      steps.forEach(function (step) {
        var num = parseInt(step.getAttribute('data-step') || '0', 10);
        var active = num === stepNumber;
        step.classList.toggle('is-active', active);
        step.hidden = !active;
      });
      current = n;
      updateProgress(n);
      trackQuizStep(n);
    }

    form._zhirafQuizGoStep = goStep;

    qsa('[data-quiz-go]', form).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = parseInt(btn.getAttribute('data-quiz-go') || '1', 10);
        if (target > current + 1 && !validateQuizStep(steps[current])) {
          return;
        }
        goStep(target);
      });
    });

    qsa('input[name="quiz_channel"]', form).forEach(function (input) {
      input.addEventListener('change', function () {
        updateQuizSubmitLabel(form);
      });
    });

    form.addEventListener('submit', function () {
      syncQuizWishes(form);
    });

    goStep(1);
    updateQuizSubmitLabel(form);
  }

  qsa('.js-quiz-wizard').forEach(initQuizWizard);
  qsa('.js-quiz-wizard').forEach(initMessengerPicker);

  function openQuiz() {
    if (!modal || !quizForm) return;
    modal.classList.remove('quiz-modal--closing');
    modal.removeAttribute('hidden');
    modal.removeAttribute('inert');
    document.body.style.overflow = 'hidden';
    document.body.classList.add('quiz-open');
  }

  var vibeQuizMap = {
    family: { composition: 'Семья с детьми', wishTag: '' },
    couple: { composition: 'Пара', wishTag: '' },
    city: { composition: '', wishTag: '[Шопинг и движ]' },
    party: { composition: 'Компания друзей', wishTag: '[Шопинг и движ]' },
    active: { composition: '', wishTag: '[Активный отдых / Экскурсии]' },
    balance: { composition: '', wishTag: '[Хит цена/качество · рейтинг 4.7+]' },
  };

  function applyQuizPrefillToForm(form, btn) {
    if (!form) return;
    var vibeField = qs('[name="vibe"]', form);
    var vibeSlug = btn.getAttribute('data-vibe') || '';
    var prefill = btn.getAttribute('data-quiz-prefill') || '';
    if (vibeField) vibeField.value = vibeSlug;
    if (prefill) {
      var wishes = qs('[name="quiz_wishes"]', form);
      if (wishes) wishes.value = prefill;
    }
    var map = vibeQuizMap[vibeSlug] || null;
    if (map && map.composition) {
      var target = qs('[name="quiz_composition"][value="' + map.composition + '"]', form);
      if (target) target.checked = true;
    }
    if (map && map.wishTag) {
      var wishField = qs('[name="quiz_wishes"]', form);
      if (wishField && !wishField.value) wishField.value = map.wishTag;
    }
  }

  function applyQuizScenarioPrefill(form, btn) {
    if (!form || !btn) return;
    var step1 = btn.getAttribute('data-quiz-step-1') || '';
    if (!step1) return;
    var compositionMap = {
      'Семья с детьми': 'Семья с детьми',
      'Для пар / Релакс': 'Пара',
    };
    var comp = compositionMap[step1];
    if (comp) {
      var compInput = qs('[name="quiz_composition"][value="' + comp + '"]', form);
      if (compInput) compInput.checked = true;
    }
    var wishes = qs('[name="quiz_wishes"]', form);
    if (wishes) {
      var extra = '';
      if (step1 === 'Хит Цена/Качество') {
        extra = ' [Хит цена/качество · рейтинг 4.7+]';
      } else if (step1 === 'Город и шопинг') {
        extra = ' [Шопинг и движ]';
      }
      wishes.value = 'Сценарий: ' + step1 + extra;
    }
  }

  function openQuizFromButton(btn) {
    if (!modal || !quizForm) return;
    quizOpenGoal(btn);
    applyQuizPrefillToForm(quizForm, btn);
    applyQuizScenarioPrefill(quizForm, btn);
    if (typeof quizForm._zhirafQuizGoStep === 'function') {
      quizForm._zhirafQuizGoStep(btn.getAttribute('data-quiz-step-1') ? 2 : 1);
    }
    openQuiz();
  }

  qsa('[data-quiz-open], [data-modal-open="quiz"], [data-quiz-trigger]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openQuizFromButton(btn);
    });
  });
  qsa('[data-quiz-close]').forEach(function (btn) {
    btn.addEventListener('click', closeQuiz);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeQuiz();
      closeTurciyaLeadModal();
      closeHotelModal();
    }
  });

  var turciyaLeadModal = qs('#turciya-lead-modal');

  function openTurciyaLeadModal(trigger) {
    if (!turciyaLeadModal) return;
    var titleEl = qs('#turciya-lead-modal-title');
    var leadEl = qs('#turciya-lead-modal-lead');
    var instantWrap = qs('[data-hub-messenger-cta]', turciyaLeadModal);
    var defTitle = turciyaLeadModal.getAttribute('data-default-title') || '';
    var defLead = turciyaLeadModal.getAttribute('data-default-lead') || '';
    var defMsg = turciyaLeadModal.getAttribute('data-default-message') || '';
    var msgText = defMsg;
    if (titleEl) titleEl.textContent = defTitle;
    if (leadEl) leadEl.textContent = defLead;
    if (trigger) {
      var hotelTitle = trigger.getAttribute('data-lead-title') || trigger.getAttribute('data-hotel-name') || '';
      var hotelLead = trigger.getAttribute('data-lead-subtitle') || '';
      var hotelMsg = trigger.getAttribute('data-lead-message') || '';
      if (hotelTitle && titleEl) titleEl.textContent = hotelTitle;
      if (hotelLead && leadEl) leadEl.textContent = hotelLead;
      if (hotelMsg) msgText = hotelMsg;
    }
    refreshHubMessengerCta(instantWrap, msgText);
    if (instantWrap && instantWrap.dataset.hubMessengerCtaInit !== '1') {
      initHubMessengerCta(turciyaLeadModal);
    }
    turciyaLeadModal.classList.remove('quiz-modal--closing');
    turciyaLeadModal.removeAttribute('hidden');
    turciyaLeadModal.removeAttribute('inert');
    document.body.style.overflow = 'hidden';
    document.body.classList.add('quiz-open');
  }

  function closeTurciyaLeadModal() {
    if (!turciyaLeadModal || turciyaLeadModal.hasAttribute('hidden')) return;
    turciyaLeadModal.classList.add('quiz-modal--closing');
    window.setTimeout(function () {
      turciyaLeadModal.classList.remove('quiz-modal--closing');
      turciyaLeadModal.setAttribute('hidden', '');
      turciyaLeadModal.setAttribute('inert', '');
      if (!modal || modal.hasAttribute('hidden')) {
        document.body.style.overflow = '';
        document.body.classList.remove('quiz-open');
      }
    }, 200);
  }

  qsa('.unified-lead-form').forEach(initMessengerPicker);

  qsa('[data-turciya-lead-open], [data-curated-lead-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      openTurciyaLeadModal(btn);
    });
  });
  qsa('[data-turciya-lead-close]').forEach(function (btn) {
    btn.addEventListener('click', closeTurciyaLeadModal);
  });

  var hotelModal = qs('#hotel-modal');
  var hotelModalBody = hotelModal ? qs('[data-hotel-modal-body]', hotelModal) : null;
  var hotelModalTitle = hotelModal ? qs('[data-hotel-modal-title]', hotelModal) : null;
  var hotelModalAttrib = hotelModal ? qs('[data-hotel-modal-attrib]', hotelModal) : null;
  var hotelModalTaLink = hotelModal ? qs('[data-hotel-modal-ta-link]', hotelModal) : null;

  function closeHotelModal() {
    if (!hotelModal || hotelModal.hasAttribute('hidden')) return;
    hotelModal.setAttribute('hidden', '');
    hotelModal.setAttribute('inert', '');
    if (!turciyaLeadModal || turciyaLeadModal.hasAttribute('hidden')) {
      if (!modal || modal.hasAttribute('hidden')) {
        document.body.style.overflow = '';
        document.body.classList.remove('quiz-open');
      }
    }
  }

  function tripadvisorUrlFromLocationId(taId) {
    var id = parseInt(String(taId || '').replace(/\D/g, ''), 10);
    if (!id) return '';
    return 'https://www.tripadvisor.com/Hotel_Review-d' + id + '-Reviews.html';
  }

  function openHotelModalFromCard(card) {
    if (!hotelModal || !hotelModalBody || !card) return;
    var taUrl = card.getAttribute('data-tripadvisor-url') || '';
    var taId = card.getAttribute('data-ta-location-id') || '';
    if (!taUrl && taId) {
      taUrl = tripadvisorUrlFromLocationId(taId);
    }
    var nameEl = qs('.turciya-curated-card__title', card);
    var uspEl = qs('.turciya-curated-card__usp', card);
    var caveatEl = qs('.turciya-curated-card__honest-text', card);
    var imgEl = qs('.turciya-curated-card__img', card);
    var title = nameEl ? nameEl.textContent.trim() : '';
    if (hotelModalTitle) hotelModalTitle.textContent = title;
    var html = '';
    if (imgEl && imgEl.getAttribute('src')) {
      html +=
        '<div class="hotel-modal__media"><img class="hotel-modal__img" src="' +
        imgEl.getAttribute('src') +
        '" alt="' +
        (imgEl.getAttribute('alt') || title).replace(/"/g, '&quot;') +
        '" loading="lazy" decoding="async" /></div>';
    }
    if (uspEl && uspEl.textContent.trim()) {
      html += '<p class="hotel-modal__usp">' + uspEl.textContent.trim() + '</p>';
    }
    if (caveatEl && caveatEl.textContent.trim()) {
      html +=
        '<p class="hotel-modal__caveat"><span class="hotel-modal__caveat-label">' +
        (qs('.turciya-curated-card__honest-label', card)
          ? qs('.turciya-curated-card__honest-label', card).textContent.trim()
          : '') +
        '</span> ' +
        caveatEl.textContent.trim() +
        '</p>';
    }
    hotelModalBody.innerHTML = html;
    if (hotelModalAttrib && hotelModalTaLink && taUrl) {
      hotelModalTaLink.setAttribute('href', taUrl);
      hotelModalAttrib.removeAttribute('hidden');
    } else if (hotelModalAttrib) {
      hotelModalAttrib.setAttribute('hidden', '');
    }
    hotelModal.removeAttribute('hidden');
    hotelModal.removeAttribute('inert');
    document.body.style.overflow = 'hidden';
    document.body.classList.add('quiz-open');
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-hotel-detail-open]');
    if (!trigger) return;
    var card = trigger.closest('[data-curated-card]');
    if (!card) return;
    e.preventDefault();
    openHotelModalFromCard(card);
  });

  if (hotelModal) {
    qsa('[data-hotel-modal-close]', hotelModal).forEach(function (btn) {
      btn.addEventListener('click', closeHotelModal);
    });
  }

  qsa('[data-lead-channel]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var form = btn.closest('form');
      if (!form) return;
      var ch = qs('[name="contact_channel"]', form);
      if (ch) ch.value = btn.getAttribute('data-lead-channel') || '';
    });
  });

  function bindRuPhoneMask(input) {
    if (!input || input.dataset.phoneMaskBound === '1') return;
    input.dataset.phoneMaskBound = '1';
    input.addEventListener('input', function (e) {
      var val = e.target.value.replace(/\D/g, '');
      if (val.charAt(0) === '8') val = '7' + val.slice(1);
      if (val.charAt(0) !== '7') val = '7' + val;
      val = val.slice(0, 11);
      var parts = val.match(/^(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})$/);
      if (!parts) return;
      if (!parts[2]) {
        e.target.value = parts[1] ? '+7 (' : '';
        return;
      }
      e.target.value = '+7 (' + parts[2] + (parts[3] ? ') ' + parts[3] : '') + (parts[4] ? '-' + parts[4] : '') + (parts[5] ? '-' + parts[5] : '');
    });
  }

  qsa('[data-phone-mask]').forEach(bindRuPhoneMask);

  var leadMagnetForm = qs('#lead-magnet-form');
  initHubMessengerCta(document);

  if (leadMagnetForm) {
    initMessengerPicker(leadMagnetForm);
    leadMagnetForm.addEventListener('submit', function () {
      var picked = leadMagnetForm.querySelector('[name="lead_messenger"]:checked');
      var channel = qs('[name="contact_channel"]', leadMagnetForm);
      if (picked && channel) {
        channel.value = picked.value;
      }
      var dest = qs('[name="destination"]', leadMagnetForm);
      var msg = qs('[name="message"]', leadMagnetForm);
      if (dest && msg && dest.value.trim()) {
        msg.value = msg.value + '. ' + dest.value.trim();
      }
    });
  }

  var leadFormStarted = {};
  qsa('.zhiraf-form').forEach(function (form) {
    var action = form.getAttribute('data-action');
    if (action !== 'zhiraf_lead') return;
    var ctx = form.id || form.getAttribute('data-form-context') || 'lead';
    qsa('input, textarea, select', form).forEach(function (field) {
      field.addEventListener('focus', function () {
        if (leadFormStarted[ctx]) return;
        leadFormStarted[ctx] = true;
        window.zhirafTrack('lead_form_start', { form_context: ctx });
      });
    });
  });

  function trackFormSuccess(form, action) {
    if (action === 'zhiraf_quiz') {
      // Metrika goal id: quiz_submit (JS event). Fired only after server returned success.
      window.zhirafTrack('quiz_submit', {
        composition: fieldValue(form, 'quiz_composition'),
        month: fieldValue(form, 'quiz_month'),
        budget: fieldValue(form, 'quiz_budget'),
      });
      return;
    }
    if (action === 'zhiraf_lead') {
      var ctx = form.id || form.getAttribute('data-form-context') || 'lead';
      // Metrika goal id: lead_form (JS event). Fired only after server returned success.
      window.zhirafTrack('lead_form', { form_context: ctx });
      return;
    }
    if (action === 'zhiraf_subscribe') {
      window.zhirafTrack('subscribe_submit');
    }
  }

  /* AJAX forms */
  var PHONE_FALLBACK = 'Не удалось отправить. Позвоните нам: +7 901 810-50-18';
  function setStatus(status, text, ok) {
    if (!status) return;
    status.textContent = text;
    status.classList.toggle('is-success', ok === true);
    status.classList.toggle('is-error', ok === false);
  }
  function parseResponse(r) {
    return r.text().then(function (txt) {
      var data = null;
      try { data = JSON.parse(txt); } catch (e) { data = null; }
      if (!data || typeof data !== 'object') {
        // admin-ajax returns bare "-1" (bad nonce) or "0" (unknown action).
        data = { success: false, data: { code: txt === '-1' ? 'nonce' : 'bad_response' } };
      }
      return data;
    });
  }
  function refreshNonce() {
    var fd = new FormData();
    fd.append('action', 'zhiraf_form_nonce');
    return fetch(cfg.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(parseResponse)
      .then(function (d) {
        if (d && d.success && d.data && d.data.nonce) {
          cfg.nonce = d.data.nonce;
          return true;
        }
        return false;
      });
  }
  function sendForm(form, action) {
    var msgField = form.querySelector('[name="message"]');
    if (msgField && form.classList.contains('hot-lead-form')) {
      var dest = fieldValue(form, 'hot_destination');
      var budget = fieldValue(form, 'hot_budget');
      var parts = [];
      if (dest) parts.push('Куда: ' + dest);
      if (budget) parts.push('Бюджет: ' + budget);
      if (parts.length) {
        msgField.value = parts.join('. ');
      }
    }
    if (msgField && form.classList.contains('ai-lead-form')) {
      var travelers = fieldValue(form, 'ai_travelers');
      var month = fieldValue(form, 'ai_month');
      var aiParts = [];
      if (travelers) aiParts.push('Состав: ' + travelers);
      if (month) aiParts.push('Месяц: ' + month);
      if (aiParts.length) {
        msgField.value = aiParts.join('. ');
      }
    }
    var fd = new FormData(form);
    fd.append('action', action);
    fd.append('nonce', cfg.nonce || '');
    return fetch(cfg.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' }).then(parseResponse);
  }
  function postForm(form, action) {
    var status = qs('.form-status', form);
    var submitBtn = form.querySelector('button[type="submit"]');
    var isModalQuiz = isModalQuizForm(form);
    var quizSuccessShown = false;
    if (!cfg.ajaxUrl) {
      setStatus(status, PHONE_FALLBACK, false);
      return;
    }
    if (submitBtn) {
      if (submitBtn.disabled) return;
      submitBtn.disabled = true;
      submitBtn.setAttribute('aria-busy', 'true');
      if (isModalQuiz) {
        submitBtn.textContent = 'Отправляем...';
      }
    }
    if (!isModalQuiz) {
      setStatus(status, 'Отправляем…', null);
    }
    sendForm(form, action)
      .then(function (data) {
        if (!data.success && data.data && data.data.code === 'nonce') {
          return refreshNonce().then(function (ok) {
            return ok ? sendForm(form, action) : data;
          });
        }
        return data;
      })
      .then(function (data) {
        if (data.success && isModalQuiz) {
          trackFormSuccess(form, action);
          quizSuccessShown = true;
          showQuizModalSuccess();
          return;
        }
        var msg = data.data && data.data.message ? data.data.message : (data.success ? 'Спасибо! Заявка отправлена.' : PHONE_FALLBACK);
        setStatus(status, msg, !!data.success);
        if (data.success) {
          trackFormSuccess(form, action);
          form.reset();
          if (form.id === 'turciya-lead-modal-form') {
            window.setTimeout(closeTurciyaLeadModal, 1800);
          }
        }
      })
      .catch(function () {
        setStatus(status, 'Нет связи с сервером. ' + PHONE_FALLBACK, false);
      })
      .finally(function () {
        if (submitBtn && !quizSuccessShown) {
          submitBtn.disabled = false;
          submitBtn.removeAttribute('aria-busy');
          if (isModalQuiz) {
            updateQuizSubmitLabel(form);
          }
        }
      });
  }

  qsa('.zhiraf-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var action = form.getAttribute('data-action');
      if (!action) return;
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      postForm(form, action);
    });
  });

  function initTurciyaCatalog() {
    var showcase = qs('[data-turciya-curated-root]');
    if (!showcase) {
      return;
    }
    var cards = qsa('[data-curated-card]', showcase);
    if (!cards.length) {
      return;
    }
    var filterButtons = qsa('[data-turciya-catalog-filter]', showcase);
    var filterButtonsArr = Array.prototype.slice.call(filterButtons);
    var pickCards = qsa('.turciya-resort-pick__card', showcase);
    var catalogGuide = qs('[data-turciya-catalog-guide]', showcase);
    var curatedGrid = qs('[data-curated-grid]', showcase);
    var titleEl = qs('[data-turciya-catalog-title]', showcase);
    var descEl = qs('[data-turciya-catalog-desc]', showcase);
    var resetBtn = qs('[data-turciya-catalog-reset]', showcase);
    var defaultTitle = showcase.getAttribute('data-catalog-default-title') || '';
    var defaultDesc = showcase.getAttribute('data-catalog-default-desc') || '';
    var defaultFilter = showcase.getAttribute('data-catalog-default-filter') || 'starter';
    var pageSize = 6;
    var visibleLimit = pageSize;
    var activeFilter = defaultFilter;
    var currentMatched = [];
    var moreWrap = qs('[data-turciya-catalog-more-wrap]', showcase);
    var moreBtn = qs('[data-turciya-catalog-more]', showcase);
    var moreCountEl = qs('[data-turciya-catalog-more-count]', showcase);
    var fillSlot = qs('[data-turciya-catalog-fill]', showcase);
    var fillTitle = qs('[data-turciya-fill-title]', showcase);
    var fillText = qs('[data-turciya-fill-text]', showcase);
    var fillModalBtn = qs('[data-turciya-fill-cta-modal]', showcase);
    var fillWaBtn = qs('[data-turciya-fill-cta-wa]', showcase);
    var destSlug = showcase.getAttribute('data-dest-slug') || 'turciya';
    var fillWaBase = showcase.getAttribute('data-catalog-fill-wa-base') || '';
    var fillEmirates = {};
    try {
      fillEmirates = JSON.parse(showcase.getAttribute('data-catalog-fill-emirates') || '{}') || {};
    } catch (err) {
      fillEmirates = {};
    }

    function parseTags(card) {
      return (card.getAttribute('data-filter-tags') || '')
        .trim()
        .split(/\s+/)
        .filter(Boolean);
    }

    function setCardVisible(card, visible) {
      card.classList.toggle('is-hidden', !visible);
      if (visible) {
        card.removeAttribute('hidden');
      } else {
        card.setAttribute('hidden', '');
      }
    }

    function syncControls(filterKey) {
      filterButtons.forEach(function (btn) {
        var key = btn.getAttribute('data-turciya-catalog-filter') || '';
        var on = key === filterKey;
        if (btn.classList.contains('turciya-catalog-tab')) {
          btn.classList.toggle('turciya-catalog-tab--active', on);
          btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        }
        if (btn.classList.contains('turciya-resort-chips__btn')) {
          btn.classList.toggle('is-active', on);
          btn.setAttribute('aria-selected', on ? 'true' : 'false');
        }
      });
      pickCards.forEach(function (pickWrap) {
        var pickBtn = qs('[data-turciya-pick-card]', pickWrap);
        var filterBtn = qs('[data-turciya-catalog-filter]', pickWrap);
        var key = filterBtn ? (filterBtn.getAttribute('data-turciya-catalog-filter') || '') : '';
        var on = key === filterKey;
        pickWrap.classList.toggle('is-active', on);
        if (pickBtn) {
          pickBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
        }
      });
      if (catalogGuide) {
        if (filterKey === 'resort-antalya') {
          catalogGuide.removeAttribute('hidden');
        } else {
          catalogGuide.setAttribute('hidden', '');
        }
      }
      if (resetBtn) {
        if (filterKey === 'starter') {
          resetBtn.setAttribute('hidden', '');
        } else {
          resetBtn.removeAttribute('hidden');
        }
      }
      qsa('[data-turciya-resort-chips] [data-turciya-catalog-filter]').forEach(function (chip) {
        var on = (chip.getAttribute('data-turciya-catalog-filter') || '') === filterKey;
        chip.classList.toggle('is-active', on);
        chip.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    }

    function getMatchedCards(filterKey) {
      var matched = [];
      cards.forEach(function (card) {
        var tags = parseTags(card);
        var ok = filterKey === 'starter'
          ? tags.indexOf('starter') !== -1
          : tags.indexOf(filterKey) !== -1;
        if (ok) {
          matched.push(card);
        }
      });
      matched.sort(function (a, b) {
        var ra = parseInt(a.getAttribute('data-pool-rank') || '999', 10);
        var rb = parseInt(b.getAttribute('data-pool-rank') || '999', 10);
        return ra - rb;
      });
      return matched;
    }

    function updateMoreControl() {
      if (!moreWrap) {
        return;
      }
      var remaining = Math.max(0, currentMatched.length - visibleLimit);
      if (remaining <= 0) {
        moreWrap.setAttribute('hidden', '');
        return;
      }
      moreWrap.removeAttribute('hidden');
      if (moreCountEl) {
        moreCountEl.textContent = ' (+' + remaining + ') ↓';
      }
    }

    function whatsappUrlWithText(base, text) {
      if (!base) {
        return '#';
      }
      if (!text) {
        return base;
      }
      var sep = base.indexOf('?') === -1 ? '?' : '&';
      return base + sep + 'text=' + encodeURIComponent(text);
    }

    function setFillCtaMode(mode) {
      if (fillModalBtn) {
        if (mode === 'modal') {
          fillModalBtn.removeAttribute('hidden');
        } else {
          fillModalBtn.setAttribute('hidden', '');
        }
      }
      if (fillWaBtn) {
        if (mode === 'whatsapp') {
          fillWaBtn.removeAttribute('hidden');
        } else {
          fillWaBtn.setAttribute('hidden', '');
        }
      }
    }

    function updateFillSlot() {
      if (!fillSlot) {
        return;
      }
      var shown = Math.min(currentMatched.length, visibleLimit);
      var legacyFive = currentMatched.length === 5 && shown === 5;
      var rowHole = shown > 0 && shown < visibleLimit && shown % 3 === 2;
      var emirateWa = destSlug === 'oae'
        && activeFilter.indexOf('emirate-') === 0
        && rowHole
        && !legacyFive;
      var resortWa = destSlug === 'egipet'
        && activeFilter.indexOf('resort-') === 0
        && rowHole
        && !legacyFive;
      var compactFillWa = emirateWa || resortWa;

      if (!legacyFive && !rowHole) {
        fillSlot.setAttribute('hidden', '');
        fillSlot.classList.remove('turciya-catalog-fill--compact');
        setFillCtaMode('modal');
        return;
      }
      fillSlot.removeAttribute('hidden');

      if (compactFillWa) {
        var placeDefault = destSlug === 'egipet' ? 'Египте' : 'ОАЭ';
        var place = fillEmirates[activeFilter] || placeDefault;
        fillSlot.classList.add('turciya-catalog-fill--compact');
        if (fillTitle) {
          fillTitle.textContent = 'Подберём ещё 3 отеля в ' + place + ' на ваши даты';
        }
        if (fillText) {
          fillText.textContent = 'Напишите даты и состав — пришлём варианты из базы с вылетом из Уфы.';
        }
        if (fillWaBtn && fillWaBase) {
          var waMsg = 'Здравствуйте! Нужна подборка ещё 3 отелей в ' + place + ' на наши даты — вылет из Уфы.';
          fillWaBtn.href = whatsappUrlWithText(fillWaBase, waMsg);
        }
        setFillCtaMode('whatsapp');
        return;
      }

      fillSlot.classList.remove('turciya-catalog-fill--compact');
      setFillCtaMode('modal');

      if (legacyFive) {
        if (activeFilter === 'need-family') {
          if (fillTitle) {
            fillTitle.textContent = 'Подберём отель под вашу семью';
          }
          if (fillText) {
            fillText.textContent = 'В этой выборке 5 отелей. Напишите возраст детей — пришлём ещё 2–3 варианта из базы под ваши даты и вылет из Уфы.';
          }
        } else if (fillTitle && fillText) {
          fillTitle.textContent = 'Нужен ещё один вариант?';
          fillText.textContent = 'В этой выборке 5 отелей. Напишите даты и состав — пришлём ещё 2–3 варианта из базы с вылетом из Уфы.';
        }
      } else if (rowHole && fillTitle && fillText) {
        fillTitle.textContent = 'Нужен ещё один вариант?';
        fillText.textContent = 'В этой выборке ' + shown + ' отеля. Напишите даты и состав — пришлём ещё варианты из базы с вылетом из Уфы.';
      }
    }

    function renderVisibleCards() {
      var visible = new Set();
      currentMatched.slice(0, visibleLimit).forEach(function (card) {
        visible.add(card);
      });
      cards.forEach(function (card) {
        setCardVisible(card, visible.has(card));
      });
      updateMoreControl();
      updateFillSlot();
    }

    function applyCatalogFilter(filterKey, meta) {
      filterKey = filterKey || 'starter';
      activeFilter = filterKey;
      visibleLimit = pageSize;
      currentMatched = getMatchedCards(filterKey);
      renderVisibleCards();
      if (curatedGrid) {
        curatedGrid.removeAttribute('data-catalog-pending');
      }
      showcase.classList.add('is-catalog-ready');

      var title = defaultTitle;
      var desc = defaultDesc;
      if (meta && meta.title) {
        title = meta.title;
      }
      if (meta && meta.desc) {
        desc = meta.desc;
      }
      if (titleEl && title) {
        titleEl.textContent = title;
      }
      if (descEl && desc) {
        descEl.textContent = desc;
      }
      syncControls(filterKey);
    }

    function scrollToCatalogHead() {
      var target = qs('[data-turciya-catalog-title]', showcase) || curatedGrid || showcase;
      if (target && typeof target.scrollIntoView === 'function') {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function applyFilter(filterKey, titleText, descText, options) {
      var meta = {
        title: titleText || '',
        desc: descText || '',
      };
      applyCatalogFilter(filterKey, meta);
      if (!options || options.scroll !== false) {
        scrollToCatalogHead();
      }
    }

    function resetToDefault() {
      applyFilter(defaultFilter, defaultTitle, defaultDesc);
    }

    function metaFromButton(btn) {
      return {
        title: btn.getAttribute('data-catalog-title') || '',
        desc: btn.getAttribute('data-catalog-desc') || '',
      };
    }

    function metaForFilter(key) {
      var titled = null;
      filterButtonsArr.forEach(function (btn) {
        if (titled) {
          return;
        }
        if ((btn.getAttribute('data-turciya-catalog-filter') || '') === key && btn.getAttribute('data-catalog-title')) {
          titled = btn;
        }
      });
      return titled ? metaFromButton(titled) : { title: '', desc: '' };
    }

    window.applyFilter = applyFilter;
    window.resetToDefault = resetToDefault;
    window.filterByResort = function (key) {
      if (key && key.indexOf('resort-') !== 0) {
        key = 'resort-' + key;
      }
      var meta = metaForFilter(key);
      applyFilter(key, meta.title, meta.desc);
    };
    window.selectResort = window.filterByResort;

    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-turciya-catalog-filter') || 'starter';
        var meta = metaFromButton(btn);
        var scroll = !btn.classList.contains('turciya-resort-chips__btn');
        applyFilter(key, meta.title, meta.desc, { scroll: scroll });
      });
    });

    qsa('[data-turciya-pick-card]', showcase).forEach(function (pick) {
      pick.addEventListener('click', function () {
        var key = pick.getAttribute('data-turciya-catalog-filter') || '';
        if (!key) {
          return;
        }
        var meta = metaForFilter(key);
        applyFilter(key, meta.title, meta.desc);
      });
    });

    qsa('[data-turciya-resort-chips] [data-turciya-catalog-filter]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var key = chip.getAttribute('data-turciya-catalog-filter') || 'starter';
        var meta = metaForFilter(key);
        applyFilter(key, meta.title, meta.desc, { scroll: true });
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', resetToDefault);
    }

    if (moreBtn) {
      moreBtn.addEventListener('click', function () {
        visibleLimit += pageSize;
        renderVisibleCards();
      });
    }

    applyCatalogFilter(defaultFilter, { title: defaultTitle, desc: defaultDesc });
  }

  initTurciyaCatalog();

  document.addEventListener('click', function (e) {
    var hubBtn = e.target.closest('[data-resort-hub-filter]');
    if (!hubBtn) {
      return;
    }
    var showcase = qs('[data-turciya-curated-root]');
    if (!showcase || typeof window.filterByResort !== 'function') {
      return;
    }
    e.preventDefault();
    var filterKey = hubBtn.getAttribute('data-resort-hub-filter') || '';
    if (!filterKey) {
      return;
    }
    window.filterByResort(filterKey);
  });

  qsa('[data-dest-season-module]').forEach(function (root) {
    var tabs = qsa('[data-season-tab]', root);
    var cards = qsa('[data-season-card]', root);
    if (!tabs.length || !cards.length) {
      return;
    }
    function activate(index) {
      tabs.forEach(function (tab, i) {
        var on = i === index;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      cards.forEach(function (card, i) {
        var on = i === index;
        card.classList.toggle('is-active', on);
        if (on) {
          card.removeAttribute('hidden');
        } else {
          card.setAttribute('hidden', '');
        }
      });
    }
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var idx = parseInt(tab.getAttribute('data-season-index') || '0', 10);
        if (!isNaN(idx)) {
          activate(idx);
        }
      });
    });
    cards.forEach(function (card) {
      card.addEventListener('click', function () {
        var idx = parseInt(card.getAttribute('data-season-index') || '0', 10);
        if (!isNaN(idx)) {
          activate(idx);
        }
      });
    });
  });

  function initExcursionLanding() {
    var root = qs('[data-excursion-landing]');
    if (!root) {
      return;
    }
    var programCards = qsa('[data-excursion-program]', root);
    var formatBtns = qsa('[data-excursion-format]', root);
    var dayBtns = qsa('[data-excursion-days]', root);
    var activeFormat = '';
    var activeDays = 'all';
    var activeTransport = 'all';
    var filterMode = root.getAttribute('data-excursion-filter-mode') || 'days';

    var dayRanges = {};
    try {
      dayRanges = JSON.parse(root.getAttribute('data-excursion-day-ranges') || '{}');
    } catch (e) {
      dayRanges = {};
    }

    function dayInRange(activeKey, days) {
      if (activeKey === 'all') {
        return true;
      }
      var d = parseInt(days, 10);
      if (isNaN(d)) {
        return false;
      }
      var range = dayRanges[activeKey];
      if (range && range.length >= 2) {
        return d >= range[0] && d <= range[1];
      }
      if (activeKey === '3-5') {
        return d >= 3 && d <= 5;
      }
      if (activeKey === '6-9') {
        return d >= 6 && d <= 9;
      }
      if (activeKey === '4-5') {
        return d >= 4 && d <= 5;
      }
      if (activeKey === '6-7') {
        return d >= 6 && d <= 7;
      }
      return true;
    }

    function applyExcursionFilters() {
      programCards.forEach(function (card) {
        var fmt = card.getAttribute('data-program-format') || '';
        var showFormat = !activeFormat || activeFormat === fmt;
        var showSecondary = true;
        if (filterMode === 'transport') {
          var transport = card.getAttribute('data-program-transport') || 'avia';
          showSecondary = activeTransport === 'all' || activeTransport === transport;
        } else {
          showSecondary = dayInRange(activeDays, card.getAttribute('data-program-days') || '');
        }
        card.classList.toggle('is-hidden', !(showFormat && showSecondary));
      });
    }

    formatBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-excursion-format') || '';
        if (activeFormat === key) {
          activeFormat = '';
          btn.classList.remove('is-active');
          btn.setAttribute('aria-selected', 'false');
        } else {
          activeFormat = key;
          formatBtns.forEach(function (b) {
            var on = b === btn;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
          });
        }
        applyExcursionFilters();
      });
    });

    dayBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (filterMode === 'transport') {
          activeTransport = btn.getAttribute('data-excursion-transport') || 'all';
        } else {
          activeDays = btn.getAttribute('data-excursion-days') || 'all';
        }
        dayBtns.forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        applyExcursionFilters();
      });
    });

  }

  initExcursionLanding();

  function initHubOfferFilters() {
    var root = qs('[data-hub-offer-root]');
    if (!root) {
      return;
    }
    var mode = root.getAttribute('data-hub-offer') || 'hot';
    var grid = qs('[data-hub-tour-grid]', root);
    if (!grid) {
      return;
    }
    var wraps = qsa('.hub-tour-wrap', grid);
    var initialVisible = parseInt(grid.getAttribute('data-hub-initial-visible') || '9', 10);
    if (!initialVisible || initialVisible < 1) {
      initialVisible = 9;
    }
    var catalogExpanded = false;
    var moreWrap = qs('[data-hub-tour-more-wrap]', root);
    var moreBtn = qs('[data-hub-tour-more]', root);
    var labelMore = moreBtn ? moreBtn.getAttribute('data-label-more') || 'Показать ещё' : '';
    var labelCollapse = moreBtn ? moreBtn.getAttribute('data-label-collapse') || 'Свернуть' : '';

    function countMatchingWraps() {
      var total = 0;
      wraps.forEach(function (wrap) {
        if (!wrap.classList.contains('is-filtered-out')) {
          total += 1;
        }
      });
      return total;
    }

    function updateMoreControl(hiddenExtra) {
      if (!moreWrap || !moreBtn) {
        return;
      }
      var matching = countMatchingWraps();
      if (matching <= initialVisible) {
        moreWrap.hidden = true;
        moreBtn.setAttribute('aria-expanded', catalogExpanded ? 'true' : 'false');
        return;
      }
      moreWrap.hidden = false;
      if (catalogExpanded) {
        moreBtn.textContent = labelCollapse;
        moreBtn.setAttribute('aria-expanded', 'true');
      } else {
        moreBtn.textContent = labelMore;
        moreBtn.setAttribute('aria-expanded', 'false');
      }
    }

    function applyHubCatalogCollapse() {
      if (mode !== 'hot' && mode !== 'ai') {
        wraps.forEach(function (wrap) {
          wrap.classList.remove('is-hub-collapsed');
        });
        if (moreWrap) {
          moreWrap.hidden = true;
        }
        return;
      }

      if (catalogExpanded) {
        wraps.forEach(function (wrap) {
          wrap.classList.remove('is-hub-collapsed');
        });
        var matchingExpanded = countMatchingWraps();
        updateMoreControl(Math.max(0, matchingExpanded - initialVisible));
        return;
      }

      var shown = 0;
      var hiddenExtra = 0;
      wraps.forEach(function (wrap) {
        if (wrap.classList.contains('is-filtered-out')) {
          wrap.classList.remove('is-hub-collapsed');
          return;
        }
        if (shown < initialVisible) {
          wrap.classList.remove('is-hub-collapsed');
          shown += 1;
        } else {
          wrap.classList.add('is-hub-collapsed');
          hiddenExtra += 1;
        }
      });
      updateMoreControl(hiddenExtra);
    }

    function applyHot(country) {
      var key = country || 'all';
      catalogExpanded = false;
      wraps.forEach(function (wrap) {
        var slug = wrap.getAttribute('data-hub-country') || '';
        var show = key === 'all' || slug === key;
        wrap.classList.toggle('is-filtered-out', !show);
      });
      applyHubCatalogCollapse();
    }

    function applyAi(filterToken) {
      var token = filterToken || 'all';
      catalogExpanded = false;
      wraps.forEach(function (wrap) {
        var tokens = (wrap.getAttribute('data-hub-filters') || '').split(/\s+/);
        var show = token === 'all' || tokens.indexOf(token) !== -1;
        wrap.classList.toggle('is-filtered-out', !show);
      });
      applyHubCatalogCollapse();
    }

    qsa('[data-hub-country-filter]', root).forEach(function (btn) {
      btn.addEventListener('click', function () {
        qsa('[data-hub-country-filter]', root).forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
        });
        applyHot(btn.getAttribute('data-hub-country-filter'));
      });
    });

    qsa('[data-hub-ai-filter]', root).forEach(function (btn) {
      btn.addEventListener('click', function () {
        qsa('[data-hub-ai-filter]', root).forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        var raw = btn.getAttribute('data-hub-ai-filter') || 'all';
        applyAi(raw === 'all' ? 'all' : raw);
      });
    });

    if (moreBtn) {
      moreBtn.addEventListener('click', function () {
        catalogExpanded = !catalogExpanded;
        applyHubCatalogCollapse();
      });
    }

    if (mode === 'hot') {
      applyHot('all');
    } else {
      applyAi('all');
    }
  }

  initHubOfferFilters();
  initReviewsCarousel();

  function initReviewsCarousel() {
    qsa('[data-reviews-carousel]').forEach(function (root) {
      var viewport = qs('.home-reviews__viewport', root);
      var track = qs('.home-reviews__track', root);
      var cards = qsa('.home-reviews__card', track);
      var prev = qs('[data-reviews-prev]', root);
      var next = qs('[data-reviews-next]', root);
      var dotsWrap = qs('[data-reviews-dots]', root);
      if (!viewport || !track || !cards.length || !dotsWrap) return;

      var page = 0;
      var per = 1;

      function perView() {
        return window.matchMedia('(min-width: 768px)').matches ? 2 : 1;
      }

      function pageCount() {
        return Math.max(1, Math.ceil(cards.length / perView()));
      }

      function gap() {
        var style = window.getComputedStyle(track);
        var value = parseFloat(style.columnGap || style.gap || '0');
        return isNaN(value) ? 0 : value;
      }

      function smooth() {
        return !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      }

      function layoutCards() {
        per = perView();
        var view = viewport.clientWidth;
        var space = gap();
        var basis = per === 1 ? Math.max(220, view - 44) : Math.max(220, (view - space) / 2);
        cards.forEach(function (card, index) {
          card.style.flexBasis = basis + 'px';
          card.style.width = basis + 'px';
          card.style.scrollSnapAlign = index % per === 0 ? 'start' : 'none';
        });
      }

      function equalize() {
        cards.forEach(function (card) {
          card.style.minHeight = '';
        });
        var size = perView();
        var start;
        for (start = 0; start < cards.length; start += size) {
          var slice = [];
          var max = 0;
          var i;
          for (i = start; i < start + size && i < cards.length; i++) {
            slice.push(cards[i]);
            max = Math.max(max, cards[i].offsetHeight);
          }
          slice.forEach(function (card) {
            card.style.minHeight = max + 'px';
          });
        }
      }

      function renderDots() {
        var count = pageCount();
        dotsWrap.replaceChildren();
        var i;
        for (i = 0; i < count; i++) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'home-reviews__dot';
          btn.setAttribute('aria-label', 'Страница ' + (i + 1) + ' из ' + count);
          btn.setAttribute('aria-current', i === page ? 'true' : 'false');
          btn.addEventListener('click', function (event) {
            var index = Array.prototype.indexOf.call(dotsWrap.children, event.currentTarget);
            go(index, true);
          });
          dotsWrap.appendChild(btn);
        }
      }

      function syncControls() {
        var last = pageCount() - 1;
        if (prev) prev.disabled = page <= 0;
        if (next) next.disabled = page >= last;
        qsa('.home-reviews__dot', dotsWrap).forEach(function (dot, index) {
          dot.setAttribute('aria-current', index === page ? 'true' : 'false');
        });
      }

      function stepSize() {
        return (cards[0].getBoundingClientRect().width + gap()) * perView();
      }

      function go(nextPage, animate) {
        var last = pageCount() - 1;
        page = Math.max(0, Math.min(last, nextPage));
        var left = Math.round(stepSize() * page);
        viewport.scrollTo({ left: left, behavior: animate && smooth() ? 'smooth' : 'auto' });
        syncControls();
      }

      function syncFromScroll() {
        var step = stepSize();
        if (step <= 1) return;
        var nextPage = Math.round(viewport.scrollLeft / step);
        nextPage = Math.max(0, Math.min(pageCount() - 1, nextPage));
        if (nextPage === page) return;
        page = nextPage;
        syncControls();
      }

      if (prev) {
        prev.addEventListener('click', function () {
          go(page - 1, true);
        });
      }
      if (next) {
        next.addEventListener('click', function () {
          go(page + 1, true);
        });
      }

      viewport.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') {
          event.preventDefault();
          go(page + 1, true);
        } else if (event.key === 'ArrowLeft') {
          event.preventDefault();
          go(page - 1, true);
        }
      });

      var scrollTick = 0;
      viewport.addEventListener('scroll', function () {
        window.cancelAnimationFrame(scrollTick);
        scrollTick = window.requestAnimationFrame(syncFromScroll);
      }, { passive: true });

      track.addEventListener('change', function (event) {
        if (event.target && event.target.classList && event.target.classList.contains('home-reviews__expand')) {
          equalize();
        }
      });

      var resizeTick = 0;
      window.addEventListener('resize', function () {
        window.clearTimeout(resizeTick);
        resizeTick = window.setTimeout(function () {
          var first = page * per;
          layoutCards();
          renderDots();
          equalize();
          page = Math.floor(first / perView());
          go(page, false);
        }, 80);
      });

      layoutCards();
      renderDots();
      equalize();
      go(0, false);
    });
  }
})();
