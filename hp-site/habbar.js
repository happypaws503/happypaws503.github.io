/* هبّار قريبًا: نظرات القطة والمحادثة التعريفية. الأجوبة مكتوبة في الصفحة، ولا يُرسل شيء ولا يُحفظ شيء. */
(function () {
  'use strict';
  var d = document, stage = d.querySelector('[data-habbar]');
  if (!stage) return;
  function one(sel, el) { return (el || stage).querySelector(sel); }
  function all(sel, el) { return Array.prototype.slice.call((el || stage).querySelectorAll(sel)); }
  var cat = one('[data-cat]'), log = one('[data-log]'), purr = one('[data-purr]'), soon = one('[data-soon]'), again = one('[data-again]');
  var questions = all('[data-question]'), hello = log.innerHTML;
  var still = window.matchMedia('(prefers-reduced-motion: reduce)');

  // ---------------------------------------------------------------- العينان تتبعان الإصبع أو المؤشر، ثم تعودان إلى الوسط
  var eyes = all('[data-eye]'), rest = null, frame = 0;
  function gaze(x, y) {
    eyes.forEach(function (eye) { eye.style.setProperty('--x', x.toFixed(1) + 'px'); eye.style.setProperty('--y', y.toFixed(1) + 'px'); });
  }
  function look(x, y) {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(function () {
      var r = cat.getBoundingClientRect(), dx = x - (r.left + r.width * .42), dy = y - (r.top + r.height * .65);
      var far = Math.sqrt(dx * dx + dy * dy) || 1, pull = Math.min(1, far / 90);
      gaze(dx / far * 9 * pull, dy / far * 8 * pull);
    });
    clearTimeout(rest);
    rest = setTimeout(function () { gaze(0, 0); }, 2200);
  }
  ['pointermove', 'pointerdown'].forEach(function (name) {
    window.addEventListener(name, function (e) { look(e.clientX, e.clientY); }, { passive: true });
  });

  // ---------------------------------------------------------------- الملامح: حالة واحدة في كل مرة
  var MOODS = ['is-glad', 'is-listening', 'is-no'], calm = null;
  function mood(name, ms) {
    clearTimeout(calm);
    MOODS.forEach(function (m) { cat.classList.remove(m); });
    if (!name) return;
    void cat.offsetWidth; // تبدأ الحركة من أولها عند التكرار
    cat.classList.add(name);
    if (ms) calm = setTimeout(mood, ms);
  }
  (function blink() {
    setTimeout(function () {
      if (!d.hidden && !still.matches) {
        cat.classList.add('is-blink');
        setTimeout(function () { cat.classList.remove('is-blink'); }, 130);
      }
      blink();
    }, 2600 + Math.random() * 3800);
  })();

  // ---------------------------------------------------------------- المحادثة
  var waiting = null, last = '';
  function bubble(kind, who, content) {
    var p = d.createElement(kind === 'hb__say' ? 'div' : 'p'), name = d.createElement('span');
    p.className = kind + ' hb__new';
    name.className = 'sr';
    name.textContent = who + ': ';
    p.appendChild(name);
    if (typeof content === 'string') p.appendChild(d.createTextNode(content));
    else Array.prototype.forEach.call(content.childNodes, function (n) { p.appendChild(n.cloneNode(true)); });
    log.appendChild(p);
    return p;
  }
  // يبدأ العرض من السؤال ليُقرأ مع جوابه. وإن كان في الجواب أزرار فالمهم أن تظهر كاملة.
  function show(from, to) {
    var how = still.matches ? 'auto' : 'smooth', top = from.offsetTop - 14;
    var end = to && one('.hb__go', to) ? to.offsetTop + to.offsetHeight + 8 - log.clientHeight : 0;
    if (end > top) top = Math.max(end, to.offsetTop - 8);
    log.scrollTo({ top: top, behavior: how });
    // على الجوال: إن صعد وجه هبّار تحت رأس الصفحة نعيده، بشرط أن يبقى آخر الجواب ظاهرًا.
    var head = d.querySelector('[data-header]'), edge = (head ? head.offsetHeight : 0) + 6;
    var up = edge - cat.getBoundingClientRect().top, room = window.innerHeight - log.getBoundingClientRect().bottom;
    if (up > 24 && room > 0) window.scrollBy({ top: -Math.min(up, room), behavior: how });
  }
  function say(content, from) {
    var p = bubble('hb__say', 'هبّار', content);
    last = p.textContent;
    show(from || p, p);
    gaze(0, 7); // ينظر إلى ما كتبه
    clearTimeout(rest);
    rest = setTimeout(function () { gaze(0, 0); }, 1500);
    return p;
  }
  function finish() {
    if (!waiting) return;
    var job = waiting;
    waiting = null;
    clearTimeout(job.timer);
    job.run();
  }
  function ask(button, byKey) {
    finish();
    var mine = bubble('hb__me', 'أنت', button.textContent);
    var at = questions.indexOf(button);
    button.hidden = true;
    var left = questions.filter(function (q) { return !q.hidden; });
    if (!left.length) again.hidden = false;
    if (byKey) (left.filter(function (q) { return questions.indexOf(q) > at; })[0] || left[0] || again).focus({ preventScroll: true });
    mood('is-listening');
    var dots = d.createElement('p');
    dots.className = 'hb__dots hb__new';
    dots.setAttribute('aria-hidden', 'true');
    dots.innerHTML = '<i></i><i></i><i></i>';
    log.appendChild(dots);
    show(mine);
    waiting = {
      run: function () {
        dots.remove();
        mood();
        say(one('[data-answer="' + button.getAttribute('data-question') + '"]'), mine);
        if (!left.length) say(stage.getAttribute('data-bye'), mine);
      }
    };
    waiting.timer = setTimeout(finish, still.matches ? 0 : 780);
  }
  questions.forEach(function (button) {
    button.addEventListener('click', function (e) { ask(button, e.detail === 0); });
  });
  again.addEventListener('click', function (e) {
    finish();
    log.innerHTML = hello;
    log.scrollTop = 0;
    last = '';
    questions.forEach(function (q) { q.hidden = false; });
    again.hidden = true;
    if (e.detail === 0) questions[0].focus({ preventScroll: true });
  });

  // خانة الكتابة مقفلة إلى أن تجهز الخدمة: يوضح ذلك بدل أن تبدو معطلة.
  soon.addEventListener('click', function () {
    finish();
    mood('is-no', 520);
    if (last.indexOf(soon.getAttribute('data-soon')) < 0) say(soon.getAttribute('data-soon'));
  });

  // ---------------------------------------------------------------- المسح على رأسه
  var thanked = false, hush = null;
  cat.addEventListener('click', function () {
    finish();
    mood('is-glad', 1700);
    purr.textContent = '';
    void purr.offsetWidth;
    purr.textContent = 'خرررر…';
    clearTimeout(hush);
    hush = setTimeout(function () { purr.textContent = ''; }, 1700);
    if (navigator.vibrate && !still.matches) navigator.vibrate([16, 44, 16, 44, 16]);
    if (!thanked) { thanked = true; say(stage.getAttribute('data-thanks')); }
  });
})();
