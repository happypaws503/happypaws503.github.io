/* الجواز الرقمي: منع تكرار الإرسال، عارض الصورة، وزر الطباعة. الصفحة نفسها تعمل بدونه. */
(function () {
  'use strict';
  var d = document;
  function busy(button, on) {
    var text = button.querySelector('span');
    if (on) { button.style.inlineSize = button.offsetWidth + 'px'; button.dataset.label = text.textContent; text.textContent = button.dataset.wait; }
    else if (button.dataset.label) { button.style.inlineSize = ''; text.textContent = button.dataset.label; }
    button.disabled = on;
  }

  // ---------------------------------------------------------------- نموذج البحث
  var form = d.querySelector('[data-pass-form]');
  if (form) {
    var submit = form.querySelector('[data-pass-submit]'), timer = null;
    var restore = function () { clearTimeout(timer); if (submit.disabled) busy(submit, false); };
    form.addEventListener('submit', function (e) {
      if (submit.disabled) { e.preventDefault(); return; }
      // لوحة المفاتيح العربية قد تكتب ٠٥٠ بدل 050: نرسل الأرقام نفسها بالصيغة التي يقرؤها الخادم.
      form.querySelectorAll('input[type=text],input[type=tel]').forEach(function (i) {
        i.value = i.value.replace(/[٠-٩]/g, function (c) { return c.charCodeAt(0) - 1632; });
      });
      busy(submit, true);
      timer = setTimeout(restore, 15000); // توقف التحميل أو أوقفه المربي: يعود الزر للعمل
    });
    window.addEventListener('pageshow', restore);
    var target = d.querySelector('[data-pass-notice]') || form.querySelector('[aria-invalid=true]');
    if (target) target.focus();
  }

  // ---------------------------------------------------------------- عارض الصورة (dialog يعيد التركيز لمصدر الفتح)
  var photo = d.querySelector('[data-photo]'), opener = d.querySelector('[data-photo-open]');
  if (photo && opener && photo.showModal) {
    opener.addEventListener('click', function () { photo.showModal(); });
    photo.querySelector('[data-photo-close]').addEventListener('click', function () { photo.close(); });
    photo.addEventListener('click', function (e) { if (e.target === photo) photo.close(); });
  }

  // ---------------------------------------------------------------- الطباعة: الوثيقة المعتمدة في ملف مستقل يصل بعد الصفحة
  var print = d.querySelector('[data-print]'), script = d.querySelector('[data-print-script]');
  if (print && script) {
    var asked = false;
    var open = function () { if (asked) { asked = false; busy(print, false); } window.openHappyPawsPrintPreview(); };
    print.addEventListener('click', function () {
      if (window.openHappyPawsPrintPreview) { open(); return; }
      asked = true;
      busy(print, true);
    });
    script.addEventListener('load', function () { if (asked) open(); });
    script.addEventListener('error', function () { if (asked) { asked = false; busy(print, false); } window.openHappyPawsPrintPreview = function () { window.print(); }; });
  }
})();
