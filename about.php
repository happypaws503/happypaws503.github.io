<?php
require __DIR__ . '/hp-site/inc/site.php';

$page = [
    'key'   => 'about',
    'path'  => '/about.php',
    'title' => 'عن عيادة الكفوف السعيدة البيطرية في الرس',
    'desc'  => 'الكفوف السعيدة عيادة بيطرية متخصصة بالقطط في الرس، القصيم. تعرّف على سبب تخصصنا بالقطط وكيف نعتني بقطتك في كل زيارة.',
];
hp_canonicalize($page['path']);

$stages = [
    ['نفهم الحالة', 'نسمع منك ما تغيّر في أكل قطتك أو نشاطها ومتى بدأ، ثم نراجع تاريخها ونفحصها.'],
    ['نبحث عن السبب', 'نربط ما لاحظته بنتيجة الفحص ونوضح لك أي تحاليل أو تصوير نحتاجه ولماذا.'],
    ['نشرح لك', 'نوضح لك النتائج والخيارات المتاحة، ونعطيك فرصة للسؤال قبل اختيار الخطوة التالية.'],
    ['نتابع معك', 'نشرح لك ما تراقبه في البيت ومتى تحتاج قطتك إلى المراجعة.'],
];

hp_open($page);
?>
<section class="band band--about" aria-labelledby="page-title">
  <div class="wrap band__in">
    <div>
      <h1 id="page-title">عيادة متخصصة بالقطط في الرس</h1>
      <p>نركّز على صحة القطط، ونشرح لمربيها ما نلاحظه في كل زيارة وما تحتاجه بعدها.</p>
    </div>
    <img class="band__mark" src="<?= hp_asset('img/symbol.svg') ?>" width="588" height="543" alt="">
  </div>
</section>

<section class="story" aria-labelledby="story-title">
  <div class="wrap story__in">
    <h2 id="story-title">لماذا القطط؟</h2>
    <p>التخصص بالقطط هو أساس هويتنا. نريد أن يفهم المربي ما الذي نبحث عنه، ولماذا قد نحتاج إلى فحص إضافي، وما الخطوة التي تلي ذلك.</p>
    <div class="story__more" id="story-more" data-toggle-panel>
      <p>لا نختصر الرعاية في اسم خدمة أو وصفة. تبدأ بفهم تاريخ الحالة، ثم الفحص، والاستعانة بالفحوص المناسبة عند الحاجة.</p>
      <p>وضوح الشرح جزء من التجربة: ماذا وجدنا؟ ماذا لا يزال يحتاج إلى توضيح؟ وما الذي ينبغي متابعته بعد الزيارة؟</p>
    </div>
    <div><button class="link story__btn" type="button" aria-expanded="false" aria-controls="story-more" data-toggle="عرض أقل"><span data-toggle-text>اقرأ المزيد</span><?= hp_icon('caret-down') ?></button></div>
  </div>
</section>

<section class="stages" id="care-stages" aria-labelledby="stages-title">
  <div class="wrap" data-tabs>
    <h2 id="stages-title">كيف نعتني بقطتك؟</h2>
    <div class="stages__list" role="tablist" aria-labelledby="stages-title" data-tablist>
<?php foreach ($stages as $i => [$name]): ?>
      <button type="button" role="tab" id="stage-<?= $i + 1 ?>" aria-controls="stage-<?= $i + 1 ?>-text" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>><?= $name ?></button>
<?php endforeach; ?>
    </div>
<?php foreach ($stages as $i => [$name, $text]): ?>
    <div class="stages__panel<?= $i === 0 ? ' is-on' : '' ?>" role="tabpanel" id="stage-<?= $i + 1 ?>-text" aria-labelledby="stage-<?= $i + 1 ?>" tabindex="0" data-panel>
      <h3><?= $name ?></h3>
      <p><?= $text ?></p>
    </div>
<?php endforeach; ?>
  </div>
</section>

<section class="ending">
  <div class="wrap ending__in">
    <a class="btn btn--deep btn--big" href="/services.php">استكشف خدماتنا</a>
    <a class="btn btn--edge btn--big" href="/#contact">الموقع والدوام</a>
  </div>
</section>
<?php
hp_close($page);
