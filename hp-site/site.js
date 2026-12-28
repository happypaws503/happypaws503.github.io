/* الكفوف السعيدة: سلوك الموقع العام. كل الروابط تعمل بدونه، ودوره القائمة والتبويبات وحالة الدوام وظهور زر الحجز. */
(function () {
  'use strict';
  var d = document, root = d.documentElement;
  function one(sel, el) { return (el || d).querySelector(sel); }
  function all(sel, el) { return Array.prototype.slice.call((el || d).querySelectorAll(sel)); }
  d.addEventListener('touchstart', function () {}, { passive: true }); // بدونه لا يُظهر Safari على الجوال أثر الضغط (:active)

  // ---------------------------------------------------------------- الرأس
  var header = one('[data-header]');
  function moved() { header.classList.toggle('is-moved', window.scrollY > 8); }
  if (header) { moved(); window.addEventListener('scroll', moved, { passive: true }); }

  // ---------------------------------------------------------------- قائمة الجوال (dialog: يحصر التركيز ويقبل Escape ويعيد التركيز للزر)
  var menu = one('[data-menu]'), opener = one('[data-menu-open]');
  if (menu && opener && menu.showModal) {
    opener.addEventListener('click', function () {
      menu.showModal();
      opener.setAttribute('aria-expanded', 'true');
      syncBar();
    });
    menu.addEventListener('close', function () {
      opener.setAttribute('aria-expanded', 'false');
      syncBar();
    });
    one('[data-menu-close]', menu).addEventListener('click', function () { menu.close(); });
    menu.addEventListener('click', function (e) {
      if (e.target === menu) {
        var r = menu.getBoundingClientRect();
        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) menu.close();
        return;
      }
      if (e.target.closest('a')) menu.close();
    });
    window.matchMedia('(min-width: 1000px)').addEventListener('change', function (m) { if (m.matches && menu.open) menu.close(); });
  } else if (opener) {
    opener.addEventListener('click', function () { var nav = one('.ft__nav'); if (nav) nav.scrollIntoView(); });
  }

  // ---------------------------------------------------------------- ظهور زر الحجز: إجراء واحد في كل شاشة
  var bar = one('[data-bar]'), seen = [], typing = false;
  function keyboardOpen() {
    var v = window.visualViewport;
    return typing || !!(v && v.scale === 1 && window.innerHeight - v.height > 140);
  }
  function syncBar() {
    if (!bar) return;
    bar.hidden = seen.length > 0 || keyboardOpen() || !!(menu && menu.open);
  }
  var actions = all('main [data-book], .ft [data-book]');
  if ('IntersectionObserver' in window) {
    var watcher = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        var i = seen.indexOf(en.target);
        if (en.isIntersecting && i < 0) seen.push(en.target);
        if (!en.isIntersecting && i > -1) seen.splice(i, 1);
        if (en.target.closest('.hero') && header) header.classList.toggle('hd--book', !en.isIntersecting);
      });
      syncBar();
    }, { rootMargin: '-' + (header ? header.offsetHeight : 72) + 'px 0px -8px 0px', threshold: 0.01 });
    actions.forEach(function (a) { watcher.observe(a); });
    if (!actions.length) syncBar();
  } else {
    if (header) header.classList.add('hd--book');
    syncBar();
  }
  d.addEventListener('focusin', function (e) { typing = /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName); syncBar(); });
  d.addEventListener('focusout', function () { typing = false; setTimeout(syncBar, 120); });
  if (window.visualViewport) window.visualViewport.addEventListener('resize', syncBar);

  // ---------------------------------------------------------------- أزرار الإظهار والإخفاء (أوقات الدوام، اقرأ المزيد)
  all('[data-toggle]').forEach(function (button) {
    var panel = d.getElementById(button.getAttribute('aria-controls'));
    var text = one('[data-toggle-text]', button);
    var closed = text.textContent, open = button.getAttribute('data-toggle');
    button.addEventListener('click', function () {
      var on = button.getAttribute('aria-expanded') !== 'true';
      button.setAttribute('aria-expanded', String(on));
      panel.classList.toggle('is-on', on);
      text.textContent = on ? open : closed;
    });
  });

  // ---------------------------------------------------------------- التبويبات (إمكانات العيادة، مراحل العناية)
  all('[data-tabs]').forEach(function (box) {
    var list = one('[data-tablist]', box), tabs = all('[role=tab]', list);
    function choose(tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        d.getElementById(t.getAttribute('aria-controls')).classList.toggle('is-on', on);
      });
      if (focus) tab.focus();
    }
    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { choose(tab); });
      tab.addEventListener('keydown', function (e) {
        // من اليمين إلى اليسار: السهم الأيسر والأسفل للتالي، والأيمن والأعلى للسابق.
        var to = { ArrowLeft: i + 1, ArrowDown: i + 1, ArrowRight: i - 1, ArrowUp: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (to === undefined) return;
        e.preventDefault();
        choose(tabs[(to + tabs.length) % tabs.length], true);
      });
    });
  });

  // ---------------------------------------------------------------- دليل الخدمات
  var dir = one('[data-directory]');
  if (dir) {
    var rows = all('[data-service]', dir), filters = all('[data-filter]', dir), count = one('[data-count]', dir), current = 'all';
    var expand = function (row, on) {
      one('button', row).setAttribute('aria-expanded', String(on));
      one('[data-body]', row).classList.toggle('is-on', on);
    };
    var isOpen = function (row) { return one('button', row).getAttribute('aria-expanded') === 'true'; };
    var total = function (n) { return n === 1 ? 'خدمة واحدة' : (n === 2 ? 'خدمتان' : n + ' خدمات'); };
    var filter = function (key) {
      current = key;
      var n = 0;
      rows.forEach(function (row) {
        var show = key === 'all' || row.getAttribute('data-service') === key;
        row.hidden = !show;
        if (show) n += 1;
      });
      filters.forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-filter') === key)); });
      count.textContent = total(n);
    };
    // الفلتر والصفوف المفتوحة تُحفظ مع الصفحة نفسها، فيجدها المربي كما تركها عند الرجوع.
    var remember = function () {
      var state = Object.assign({}, history.state, { hp: { filter: current, open: rows.filter(isOpen).map(function (r) { return r.id; }) } });
      try { history.replaceState(state, ''); } catch (e) { /* لا يؤثر على العرض */ }
    };
    var reveal = function (id, how) {
      var row = id && rows.filter(function (r) { return r.id === id; })[0];
      if (!row) return false;
      if (row.hidden) filter('all');
      expand(row, true);
      row.scrollIntoView({ behavior: how || 'auto', block: 'start' });
      return true;
    };
    var hashId = function () { try { return decodeURIComponent(location.hash.slice(1)); } catch (e) { return ''; } };
    rows.forEach(function (row) {
      one('button', row).addEventListener('click', function () { expand(row, !isOpen(row)); remember(); });
    });
    filters.forEach(function (b) { b.addEventListener('click', function () { filter(b.getAttribute('data-filter')); remember(); }); });
    var saved = history.state && history.state.hp;
    if (saved) {
      filter(saved.filter || 'all');
      rows.forEach(function (r) { if ((saved.open || []).indexOf(r.id) > -1) expand(r, true); });
    } else if (reveal(hashId(), 'instant')) {
      remember();
      // بعد وصول الخط قد يتغير ارتفاع ما فوق الصف: نعيد ضبط الموضع مرة واحدة ما لم يحرّك الزائر الصفحة.
      var touched = false;
      ['wheel', 'touchstart', 'keydown'].forEach(function (ev) { window.addEventListener(ev, function () { touched = true; }, { once: true, passive: true }); });
      if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { if (!touched) reveal(hashId(), 'instant'); });
    }
    window.addEventListener('hashchange', function () { if (reveal(hashId())) remember(); });
  }

  // ---------------------------------------------------------------- حالة الدوام بتوقيت الرياض
  var hours = one('[data-hours]'), config = one('[data-hours-config]');
  if (hours && config) {
    var H = JSON.parse(config.textContent), timer = null;
    var clock = function (m) {
      if (m >= 1440) return ['12', 'منتصف الليل'];
      var h = Math.floor(m / 60), min = m % 60;
      return [(h % 12 || 12) + (min ? ':' + (min < 10 ? '0' : '') + min : ''), h < 12 ? 'صباحًا' : (h < 15 ? 'ظهرًا' : (h < 18 ? 'عصرًا' : 'مساءً'))];
    };
    var label = function (m) { return clock(m).join(' '); };
    var riyadh = function () {
      var p = {};
      new Intl.DateTimeFormat('en-GB', { timeZone: H.tz, year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' })
        .formatToParts(new Date()).forEach(function (x) { p[x.type] = Number(x.value); });
      return { date: Date.UTC(p.year, p.month - 1, p.day), minute: p.hour * 60 + p.minute, second: p.second };
    };
    var periods = function (date) {
      var day = new Date(date), x = H.exceptions[day.toISOString().slice(0, 10)];
      return x ? x.periods : (H.week[day.getUTCDay()] || []);
    };
    var status = function (now) {
      var today = periods(now.date), i, p;
      for (i = 0; i < today.length; i += 1) if (now.minute >= today[i][0] && now.minute < today[i][1]) return { open: true, label: 'مفتوح الآن', detail: 'حتى ' + label(today[i][1]) };
      for (i = 0; i < today.length; i += 1) if (today[i][0] > now.minute) return { open: false, label: 'مغلق الآن', detail: 'نفتح اليوم ' + label(today[i][0]) };
      for (i = 1; i <= 6; i += 1) {
        p = periods(now.date + i * 864e5);
        if (p.length) return { open: false, label: 'مغلق الآن', detail: 'نفتح ' + (i === 1 ? 'غدًا' : 'يوم ' + H.days[new Date(now.date + i * 864e5).getUTCDay()]) + ' ' + label(p[0][0]) };
      }
      return { open: false, label: 'مغلق الآن', detail: '' };
    };
    var line = one('[data-day-line]', hours), box = one('[data-state]', hours), first = true;
    var span = function (cls, a, html, b) {
      var s = d.createElement('span');
      s.className = cls;
      s.style.setProperty('--a', a);
      if (b !== undefined) s.style.setProperty('--b', b);
      if (html) html.forEach(function (n) { s.appendChild(n); });
      line.appendChild(s);
      return s;
    };
    var draw = function (now) {
      var today = periods(now.date), lo = 570, hi = 1320, marks = {};
      today.forEach(function (p) { lo = Math.min(lo, p[0]); hi = Math.max(hi, p[1]); marks[p[0]] = 1; marks[p[1]] = 1; });
      var at = function (m) { return Math.round((m - lo) * 1e4 / (hi - lo)) / 100; };
      line.textContent = '';
      today.forEach(function (p) { span('day__open', at(p[0]), null, at(p[1])); });
      Object.keys(marks).map(Number).sort(function (a, b) { return a - b; }).forEach(function (m) {
        var c = clock(m), b = d.createElement('b');
        b.textContent = c[0];
        span('day__mark' + (m === lo ? ' day__mark--start' : (m === hi ? ' day__mark--end' : '')), at(m), [b, d.createTextNode(' ' + c[1])]);
      });
      if (!today.length || today[0][0] >= 930) span('day__mark day__mark--start day__mark--off', 0, [d.createTextNode(today.length ? 'مغلق صباحًا' : 'مغلق اليوم')]);
      var pos = Math.max(-1.5, Math.min(101.5, at(now.minute))), mark = span('day__now', first ? 0 : pos);
      // حركة واحدة عند فتح الصفحة: الحلقة تمشي على الخط حتى الساعة الآن.
      if (first) requestAnimationFrame(function () { requestAnimationFrame(function () { mark.style.setProperty('--a', pos); }); });
      first = false;
      one('[data-today-text]', hours).textContent = today.length ? today.map(function (p) { return label(p[0]) + ' إلى ' + label(p[1]); }).join('، ثم ') : 'مغلق';
      all('[data-week] tr').forEach(function (tr) {
        var on = Number(tr.getAttribute('data-day')) === new Date(now.date).getUTCDay();
        tr.classList.toggle('is-today', on);
        one('.week__today', tr).hidden = !on;
      });
    };
    var refresh = function () {
      var now;
      try { now = riyadh(); if (!(now.minute >= 0)) throw new Error('time'); } catch (e) { box.hidden = true; return; } // تعذّر التوقيت: يبقى «دوام اليوم» وحده
      var s = status(now);
      box.classList.toggle('is-open', s.open);
      if (one('strong', box).textContent !== s.label) one('strong', box).textContent = s.label;
      if (one('span', box).textContent !== s.detail) one('span', box).textContent = s.detail;
      draw(now);
      // التحديث التالي عند أقرب حد فترة أو منتصف الليل، وخلال ربع ساعة على الأكثر لتحريك الحلقة.
      var next = 1440;
      periods(now.date).forEach(function (p) { p.forEach(function (m) { if (m > now.minute) next = Math.min(next, m); }); });
      clearTimeout(timer);
      timer = setTimeout(refresh, Math.min((next - now.minute) * 60 - now.second, 900) * 1000 + 200);
    };
    refresh();
    window.addEventListener('pageshow', function (e) { if (e.persisted) refresh(); });
    d.addEventListener('visibilitychange', function () { if (!d.hidden) refresh(); });
  }
})();
