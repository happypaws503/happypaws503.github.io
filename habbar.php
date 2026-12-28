<?php
/**
 * هبّار قريبًا: صفحة تعريف تفاعلية، وليست المساعد نفسه.
 * الأسئلة والأجوبة مكتوبة هنا، ولا تُرسل المحادثة شيئًا ولا تحفظ شيئًا.
 * لا تُذكر مدة ولا موعد إطلاق حتى تعتمدهما العيادة.
 */
require __DIR__ . '/hp-site/inc/site.php';

$page = [
    'key'   => 'habbar',
    'path'  => '/habbar.php',
    'title' => 'هبّار قريبًا – مساعد بيطري للقطط من الكفوف السعيدة',
    'desc'  => 'قريبًا نوفّر لكم هبّار، مساعدًا بيطريًا بالذكاء الاصطناعي من عيادة الكفوف السعيدة في الرس. تعرّف عليه واسأله.',
    'css'   => ['habbar.css'],
    'bar'   => false, // المحادثة تحتاج الشاشة، والحجز داخلها وتحتها مباشرة
];
hp_canonicalize($page['path']);

$today = hp_periods_text(hp_periods(hp_now()));

$hello = 'أهلًا بك! أنا هبّار. قريبًا تكتب لي سؤالك عن قطتك.';
$start = 'اختر الآن سؤالًا جاهزًا، أو امسح على رأسي.';
$talk = [
    'who'  => ['من أنت؟', 'مساعد بيطري بالذكاء الاصطناعي من عيادة الكفوف السعيدة، ومتخصص بالقطط وحدها.'],
    'how'  => ['كيف ستساعدني؟', 'تصف لي بكلامك ما لاحظته على قطتك، فأساعدك على فهمه وعلى معرفة الخطوة التالية. أما الفحص والتشخيص والعلاج فعند الطبيب.'],
    'when' => ['متى تكون جاهزًا؟', 'قريبًا، ولم يُحدَّد اليوم بعد. عندما أجهز ستجدني في هذه الصفحة نفسها.'],
    'vet'  => ['هل تخاف من الطبيب؟', 'أبدًا، نحن نعمل معًا. لكني أختفي وقت قص الأظافر!'],
    'now'  => ['قطتي متعبة الآن', 'لا تنتظرني. اتصل بالعيادة أو احجز لها موعدًا ليفحصها الطبيب.'],
];

hp_open($page);
?>
<section class="hb" aria-labelledby="page-title">
  <div class="wrap hb__in">
    <div class="hb__copy">
      <h1 id="page-title">هبّار معكم قريبًا</h1>
      <p>نجهّز لكم مساعدًا بيطريًا بالذكاء الاصطناعي. سلّم عليه واسأله.</p>
    </div>

    <div class="hb__stage" data-habbar data-bye="انتهت الأسئلة الجاهزة، وسعدت بك. نلتقي قريبًا!" data-thanks="هذا مكاني المفضل، شكرًا لك!">
      <button class="hb__cat" type="button" data-cat>
        <span class="sr">امسح على رأس هبّار</span>
        <svg viewBox="0 0 360 206" aria-hidden="true" focusable="false">
          <g class="hb-tail"><path d="M292 214c38-26 48-66 26-96-10-14-8-30 5-39"/><circle cx="335" cy="62" r="17"/></g>
          <g class="hb-head">
            <path class="hb-fur" d="M33 216C24 152 38 106 61 81 58 57 62 35 72 19c4-7 12-8 18-1 13 15 24 31 31 48 19-4 39-4 58 0 7-17 18-33 31-48 6-7 14-6 18 1 10 16 14 38 11 62 23 25 37 71 28 135"/>
            <path class="hb-mark" d="M131 84c1 7 2 12 4 17M150 80v23M169 84c-1 7-2 12-4 17"/>
            <path class="hb-whisk" d="m57 153-37-7M57 165l-38 5M243 153l37-7M243 165l38 5"/>
            <g class="hb-open">
              <g class="hb-eye" data-eye><ellipse cx="102" cy="134" rx="22" ry="24"/><g class="hb-pupil"><ellipse cx="102" cy="134" rx="10" ry="17"/><circle cx="98" cy="126" r="4.5"/></g></g>
              <g class="hb-eye" data-eye><ellipse cx="198" cy="134" rx="22" ry="24"/><g class="hb-pupil"><ellipse cx="198" cy="134" rx="10" ry="17"/><circle cx="194" cy="126" r="4.5"/></g></g>
            </g>
            <path class="hb-glad" d="M81 140c5-18 37-18 42 0M177 140c5-18 37-18 42 0"/>
            <path class="hb-nose" d="M141 157c0-3 18-3 18 0 0 4-6 9-9 9s-9-5-9-9z"/>
            <path class="hb-mouth" d="M150 166c0 15-22 17-26 4M150 166c0 15 22 17 26 4"/>
          </g>
        </svg>
      </button>
      <p class="hb__purr" role="status" data-purr></p>

      <div class="hb__chat">
        <svg class="hb__paws" viewBox="0 0 360 56" aria-hidden="true" focusable="false">
          <path d="M66 6h6c14 0 24 11 24 25 0 12-8 19-19 19H61c-11 0-19-7-19-19C42 17 52 6 66 6zM228 6h6c14 0 24 11 24 25 0 12-8 19-19 19h-16c-11 0-19-7-19-19 0-14 10-25 24-25z"/>
          <path class="hb-toes" d="M61 38v10M77 38v10M223 38v10M239 38v10"/>
        </svg>
        <div class="hb__log" role="log" aria-label="محادثة مع هبّار" tabindex="0" data-log>
          <p class="hb__say"><span class="sr">هبّار: </span><?= $hello ?> <span class="hb__js"><?= $start ?></span></p>
        </div>
        <dl class="hb__qa" data-qa>
<?php foreach ($talk as $id => [$question, $answer]): ?>
          <div>
            <dt><?= $question ?></dt>
            <dd data-answer="<?= $id ?>"><?= $answer ?><?php if ($id === 'now'): ?>

              <span class="hb__today"><b>دوام اليوم</b> <?= $today ?></span>
              <span class="hb__go"><a class="btn btn--deep" href="tel:<?= HP_PHONE_TEL ?>"><?= hp_icon('phone') ?><span>اتصل <?= hp_phone_text() ?></span></a><a class="btn btn--book" href="<?= HP_BOOKING_URL ?>">احجز موعدًا</a></span><?php endif; ?></dd>
          </div>
<?php endforeach; ?>
        </dl>
        <div class="hb__ask" role="group" aria-label="أسئلة جاهزة" data-ask>
<?php foreach ($talk as $id => [$question]): ?>
          <button type="button" data-question="<?= $id ?>"><?= $question ?></button>
<?php endforeach; ?>
          <button type="button" class="hb__again" data-again hidden>ابدأ من جديد</button>
        </div>
        <button class="hb__soon" type="button" data-soon="قريبًا تكتب لي هنا ما تشاء. الآن اختر سؤالًا من الأسئلة الجاهزة."><span>قريبًا تكتب سؤالك هنا</span><?= hp_icon('hourglass') ?></button>
        <p class="hb__note">محادثة تعريفية بإجابات جاهزة، ولا يُحفظ منها شيء.</p>
      </div>
    </div>
  </div>
</section>

<section class="ending hb-now" aria-labelledby="now-title">
  <div class="wrap">
    <h2 id="now-title">تحتاج قطتك إلى العيادة الآن؟</h2>
    <p>لا تنتظر هبّار. فريق العيادة في الرس يستقبلك.</p>
    <p><b>دوام اليوم</b> <?= $today ?></p>
    <div class="ending__in">
      <?= hp_book_button('btn btn--book btn--big') ?>

      <a class="btn btn--edge btn--big" href="tel:<?= HP_PHONE_TEL ?>"><?= hp_icon('phone') ?><span>اتصل بالعيادة <?= hp_phone_text() ?></span></a>
    </div>
  </div>
</section>
<script src="<?= hp_asset('habbar.js') ?>" defer onerror="document.documentElement.className='no-js'"></script>
<?php
hp_close($page);
