<?php
require __DIR__ . '/hp-site/inc/site.php';

$page = [
    'key'   => 'services',
    'path'  => '/services.php',
    'title' => 'خدمات القطط في الرس – الكفوف السعيدة',
    'desc'  => 'خدمات عيادة الكفوف السعيدة للقطط في الرس: الكشف والتطعيمات والعناية والجراحة والتعقيم والتحاليل والتصوير والأسنان والتنويم.',
    'final' => true,
];
hp_canonicalize($page['path']);

$filters = [
    'all'  => 'كل الخدمات',
    'exam' => 'الفحص والتشخيص',
    'cure' => 'العلاج والجراحة',
    'care' => 'الوقاية والعناية',
];

// book: يظهر زر «احجز موعدًا» داخل الخدمة. اتركه false لأي خدمة لا تظهر أقسامها في صفحة المواعيد.
$services = [
    ['id' => 'checkup', 'group' => 'exam', 'icon' => 'stethoscope', 'name' => 'الكشف والفحص', 'book' => true,
        'text' => 'نستمع لما تغيّر على قطتك، ونراجع تاريخها الصحي ونفحصها. بعدها نشرح لك ما وجدناه وما تحتاجه الخطوة التالية.',
        'ask' => 'استفسر عن الكشف', 'message' => 'مرحبًا، عندي استفسار عن الكشف على قطتي.'],
    ['id' => 'vaccination', 'group' => 'care', 'icon' => 'syringe', 'name' => 'التطعيمات والوقاية', 'book' => true, 'passport' => true,
        'text' => 'نراجع عمر قطتك وسجلها ونحدد الجرعة المناسبة. يمكنك الاطلاع على التطعيمات المسجلة في الجواز الرقمي.',
        'ask' => 'استفسر عن التطعيمات', 'message' => 'مرحبًا، عندي استفسار عن تطعيمات قطتي والجرعات المتاحة.'],
    ['id' => 'grooming', 'group' => 'care', 'icon' => 'bathtub', 'name' => 'العناية بالقطط', 'book' => true,
        'text' => 'تعرّف على خيارات الاستحمام والحلاقة والعناية بالفراء، واختر الخدمة المناسبة لقطتك.',
        'ask' => 'استفسر عن العناية', 'message' => 'مرحبًا، أود معرفة خدمات العناية المتاحة لقطتي.'],
    ['id' => 'surgery', 'group' => 'cure', 'icon' => 'first-aid-kit', 'name' => 'الجراحة والتعقيم', 'book' => true,
        'text' => 'تشمل خدماتنا تعقيم الذكور والإناث. يراجع الطبيب الحالة قبل الإجراء ويشرح التحضير والرعاية بعده.',
        'ask' => 'استفسر عن الجراحة', 'message' => 'مرحبًا، عندي استفسار عن الجراحة والتعقيم لقطتي.'],
    ['id' => 'lab', 'group' => 'exam', 'icon' => 'test-tube', 'name' => 'المختبر الداخلي', 'book' => false,
        'text' => 'تشمل الفحوص صورة الدم الكاملة (<bdi dir="ltr">CBC</bdi>) وكيمياء الدم لتقييم وظائف الأعضاء. يشرح الطبيب معنى النتائج ضمن حالة قطتك.',
        'ask' => 'استفسر عن المختبر', 'message' => 'مرحبًا، عندي استفسار عن التحاليل المتاحة لقطتي.'],
    ['id' => 'imaging', 'group' => 'exam', 'icon' => 'waveform', 'name' => 'الأشعة والسونار', 'book' => false,
        'text' => 'تساعد الأشعة الرقمية والسونار على تقييم الحالة. يحدد الطبيب نوع التصوير المناسب ويشرح لك النتيجة.',
        'ask' => 'استفسر عن الأشعة والسونار', 'message' => 'مرحبًا، عندي استفسار عن الأشعة والسونار لقطتي.'],
    ['id' => 'dental', 'group' => 'cure', 'icon' => 'tooth', 'name' => 'الأسنان', 'book' => false,
        'text' => 'يفحص الطبيب الفم والأسنان ويشرح ما يلاحظه وخيارات العناية أو العلاج المناسبة.',
        'ask' => 'استفسر عن الأسنان', 'message' => 'مرحبًا، عندي استفسار عن فحص أسنان قطتي.'],
    ['id' => 'inpatient', 'group' => 'cure', 'icon' => 'bed', 'name' => 'التنويم والعناية الطبية', 'book' => false,
        'text' => 'قد تحتاج قطتك إلى البقاء في العيادة للمراقبة والعلاج. يوضح لك الطبيب سبب التنويم وخطة المتابعة.',
        'ask' => 'استفسر عن التنويم', 'message' => 'مرحبًا، عندي استفسار عن التنويم والعناية الطبية لقطتي.'],
];
$count = static fn (string $key): int => count(array_filter($services, static fn (array $s): bool => $key === 'all' || $s['group'] === $key));

hp_open($page);
?>
<section class="band" aria-labelledby="page-title">
  <div class="wrap band__in">
    <h1 id="page-title">خدماتنا لقطتك</h1>
    <p>من الكشف والتطعيم إلى التحاليل والجراحة والعناية.</p>
  </div>
</section>

<section class="dir" id="service-directory" aria-labelledby="dir-title" data-directory>
  <div class="wrap dir__in">
    <div class="dir__side">
      <h2 class="sr" id="dir-title">دليل الخدمات</h2>
      <div class="dir__filters" role="group" aria-label="تصنيف الخدمات">
<?php foreach ($filters as $key => $label): ?>
        <button type="button" data-filter="<?= $key ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><span><?= $label ?></span> <b><?= $count($key) ?></b></button>
<?php endforeach; ?>
      </div>
      <p class="dir__count" role="status" data-count><?= count($services) ?> خدمات</p>
    </div>

    <div class="dir__list">
<?php foreach ($services as $s): ?>
      <article class="svc" id="<?= $s['id'] ?>" data-service="<?= $s['group'] ?>">
        <h3><button class="svc__btn" type="button" aria-expanded="false" aria-controls="<?= $s['id'] ?>-more"><?= hp_icon($s['icon']) ?><span><?= $s['name'] ?></span><i class="svc__sign" aria-hidden="true"></i></button></h3>
        <div class="svc__body" id="<?= $s['id'] ?>-more" data-body>
          <p><?= $s['text'] ?></p>
          <div class="svc__go">
<?php if ($s['book']): ?>
            <?= hp_book_button() ?>

<?php endif; ?>
<?php if (!empty($s['passport'])): ?>
            <a class="link" href="/passport.php"><?= hp_icon('identification-card') ?><span>عرض الجواز الرقمي</span></a>
<?php endif; ?>
            <a class="<?= $s['book'] ? 'link link--wa' : 'btn btn--edge' ?>" href="<?= hp_e(hp_wa($s['message'])) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('whatsapp-logo') ?><span><?= $s['ask'] ?></span><?= HP_NEW_TAB_NOTE ?></a>
          </div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php
hp_close($page);
