<?php
require __DIR__ . '/hp-site/inc/site.php';

$page = [
    'key'    => 'home',
    'path'   => '/',
    'title'  => 'الكفوف السعيدة – عيادة بيطرية للقطط في الرس، القصيم',
    'desc'   => 'عيادة الكفوف السعيدة البيطرية في الرس متخصصة بالقطط. تعرّف على خدماتنا وأوقات الدوام واحجز موعد قطتك إلكترونيًا.',
    'jsonld' => hp_clinic_jsonld(),
];
hp_canonicalize($page['path']);

$now   = hp_now();
$state = hp_state($now);
$notes = hp_exceptions_notes($now);

$caps = [
    ['lab', 'المختبر الداخلي', 'تساعد تحاليل الدم ووظائف الأعضاء الطبيب على فهم ما وراء الأعراض.', 'تعرّف على المختبر'],
    ['imaging', 'الأشعة والسونار', 'يختار الطبيب وسيلة التصوير المناسبة لما يحتاج إلى تقييمه.', 'تعرّف على التصوير'],
    ['surgery', 'الجراحة', 'نقيّم حالة قطتك ونشرح لك التحضير للإجراء وخطة المتابعة.', 'تعرّف على الجراحة'],
];

hp_open($page);
?>
<section class="hero" aria-labelledby="hero-title">
  <picture class="hero__img">
    <source media="(max-width: 767px)" type="image/avif" srcset="/hp-site/img/hero-cat-m-640.avif 640w, /hp-site/img/hero-cat-m-880.avif 880w" sizes="100vw">
    <source media="(max-width: 767px)" type="image/webp" srcset="/hp-site/img/hero-cat-m-640.webp 640w, /hp-site/img/hero-cat-m-880.webp 880w" sizes="100vw">
    <source media="(max-width: 767px)" srcset="/hp-site/img/hero-cat-m-880.jpg">
    <source type="image/avif" srcset="/hp-site/img/hero-cat-1200.avif 1200w, /hp-site/img/hero-cat-1672.avif 1672w" sizes="(min-width: 1500px) 1500px, 100vw">
    <source type="image/webp" srcset="/hp-site/img/hero-cat-1200.webp 1200w, /hp-site/img/hero-cat-1672.webp 1672w" sizes="(min-width: 1500px) 1500px, 100vw">
    <img src="/hp-site/img/hero-cat-1672.jpg" width="1672" height="941" alt="قطة ثلاثية الألوان على خلفية بترولية" fetchpriority="high" decoding="async">
  </picture>
  <div class="wrap hero__in">
    <div class="hero__copy">
      <p class="hero__lead">عيادة بيطرية متخصصة بالقطط في الرس، القصيم</p>
      <h1 id="hero-title">نفهم قطتك. <span class="hero__tint">ونعتني بتفاصيلها.</span></h1>
      <div class="hero__go">
        <?= hp_book_button('btn btn--book btn--big') ?>

        <a class="btn btn--line btn--big" href="/services.php">استكشف خدماتنا</a>
      </div>
      <a class="link hero__more" href="#care-philosophy">كيف نعتني بقطتك؟</a>
    </div>
  </div>
</section>

<section class="visit" id="contact" aria-labelledby="visit-title">
  <div class="wrap visit__in">
    <div class="visit__place">
      <h2 id="visit-title">زيارتك للعيادة</h2>
      <p>الرس، القصيم<br>طريق الملك فهد</p>
    </div>

    <div class="visit__today" data-hours>
      <p class="visit__state<?= $state['open'] ? ' is-open' : '' ?>" data-state role="status"><strong><?= $state['label'] ?></strong> <span><?= $state['detail'] ?></span></p>
      <div class="day" aria-hidden="true" data-day-line><?= hp_day_line($now) ?></div>
      <p class="visit__text"><b>دوام اليوم</b> <span data-today-text><?= hp_periods_text(hp_periods($now)) ?></span></p>
<?php foreach ($notes as $note): ?>
      <p class="visit__text"><b>دوام خاص</b> <?= hp_e($note) ?></p>
<?php endforeach; ?>
    </div>

    <div class="visit__go">
      <a class="btn btn--deep" href="<?= hp_e(HP_MAP_URL) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('map-pin') ?><span>افتح الخريطة</span><?= HP_NEW_TAB_NOTE ?></a>
      <a class="btn btn--edge" href="tel:<?= HP_PHONE_TEL ?>"><?= hp_icon('phone') ?><span>اتصل بالعيادة <?= hp_phone_text() ?></span></a>
      <button class="btn btn--edge" type="button" aria-expanded="false" aria-controls="week" data-toggle="إخفاء أوقات الدوام"><?= hp_icon('clock') ?><span data-toggle-text>أوقات الدوام</span></button>
      <a class="link link--wa" href="<?= hp_e(hp_wa()) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('whatsapp-logo') ?><span>استفسر عبر واتساب</span><?= HP_NEW_TAB_NOTE ?></a>
    </div>

    <div class="week" id="week" data-toggle-panel>
      <table>
        <caption class="sr">أوقات الدوام في فرع الرس</caption>
        <thead><tr><th scope="col">اليوم</th><th scope="col">الفترة الصباحية</th><th scope="col">الفترة المسائية</th></tr></thead>
        <tbody data-week><?= hp_week_rows($now) ?></tbody>
      </table>
    </div>
  </div>
  <script type="application/json" data-hours-config><?= hp_hours_json() ?></script>
</section>

<section class="care" id="care-philosophy" aria-labelledby="care-title">
  <div class="wrap care__in">
    <svg class="care__line care__line--h" viewBox="0 0 1200 140" aria-hidden="true" focusable="false">
      <path d="M1192 104c-6-27-18-52-33-67-6-7-14-7-20 0-14 16-26 35-33 55-20-5-42-5-62 0-7-20-19-39-33-55-6-7-14-7-20 0-15 15-27 40-33 67-1 6-6 10-12 10H58"/>
      <circle class="care__ring" cx="38" cy="114" r="17"/>
      <g class="care__dots"><circle cx="889" cy="114" r="11"/><circle cx="664" cy="114" r="11"/><circle cx="439" cy="114" r="11"/><circle cx="214" cy="114" r="11"/></g>
    </svg>
    <svg class="care__line care__line--v" viewBox="0 0 170 84" aria-hidden="true" focusable="false">
      <path d="M165 84V72c0-14-9-33-21-46-5-5-10-5-14 0-9 11-17 24-22 37-14-3-28-3-42 0-5-13-13-26-22-37-4-5-9-5-14 0C18 39 9 58 6 76"/>
    </svg>
    <div class="care__head">
      <h2 id="care-title">كيف نعتني بقطتك؟</h2>
      <a class="link" href="/about.php#care-stages">تعرّف على طريقتنا</a>
    </div>
    <ol class="care__steps">
      <li>نفهم الحالة</li>
      <li>نبحث عن السبب</li>
      <li>نشرح لك</li>
      <li>نتابع معك</li>
    </ol>
  </div>
</section>

<section class="caps" id="services-overview" aria-labelledby="caps-title">
  <div class="wrap caps__in" data-tabs>
    <div class="caps__head">
      <h2 id="caps-title">الفحص&nbsp;والتشخيص والعلاج</h2>
      <p>نختار الفحص حسب ما تحتاجه حالة قطتك، ثم نشرح لك نتيجته.</p>
      <div class="caps__tabs" role="tablist" aria-labelledby="caps-title" data-tablist>
<?php foreach ($caps as $i => [$id, $name]): ?>
        <button type="button" role="tab" id="tab-<?= $id ?>" aria-controls="cap-<?= $id ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>><?= $name ?></button>
<?php endforeach; ?>
      </div>
    </div>
    <div class="caps__field">
<?php foreach ($caps as $i => [$id, $name, $text, $link]): ?>
      <div class="caps__panel<?= $i === 0 ? ' is-on' : '' ?>" role="tabpanel" id="cap-<?= $id ?>" aria-labelledby="tab-<?= $id ?>" data-panel>
        <?= hp_cap_art($id) ?>

        <div class="caps__copy">
          <h3><?= $name ?></h3>
          <p><?= $text ?></p>
          <a class="btn btn--line" href="/services.php#<?= $id ?>"><?= $link ?></a>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="online" aria-labelledby="online-title">
  <div class="wrap">
    <h2 id="online-title">خدماتك الإلكترونية</h2>
    <div class="online__set">
      <a class="online__one online__one--book" href="<?= HP_BOOKING_URL ?>" data-book>
        <?= hp_icon('calendar-check', 'online__i') ?>

        <strong>الحجز الإلكتروني</strong>
        <span>اختر قطتك والخدمة والوقت المناسب من المواعيد المتاحة.</span>
        <em>احجز موعدًا</em>
      </a>
      <a class="online__one online__one--pass" href="/passport.php">
        <?= hp_icon('identification-card', 'online__i') ?>

        <strong>الجواز الرقمي</strong>
        <span>اطّلع على سجل تطعيمات قطتك ومواعيدها القادمة.</span>
        <em>عرض الجواز الرقمي</em>
      </a>
      <a class="online__one online__one--ai" href="/habbar.php">
        <?= hp_icon('chat-circle-dots', 'online__i') ?>

        <strong>هبّار <small>قريبًا</small></strong>
        <span>مساعد بيطري بالذكاء الاصطناعي.</span>
        <em>تعرّف على هبّار</em>
      </a>
    </div>
  </div>
</section>

<section class="why" id="about" aria-labelledby="why-title">
  <div class="wrap why__in">
    <div class="why__copy">
      <h2 id="why-title">لماذا تخصصنا بالقطط؟</h2>
      <p>نمنح القطط كامل تركيزنا، ونمنح مربيها مساحة للفهم والسؤال.</p>
      <a class="link" href="/about.php">تعرّف على الكفوف السعيدة</a>
    </div>
    <img class="why__mark" src="<?= hp_asset('img/symbol.svg') ?>" width="588" height="543" alt="" loading="lazy">
  </div>
</section>
<?php
hp_close($page);
