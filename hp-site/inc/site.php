<?php
/**
 * الإطار المشترك لصفحات الموقع العامة: الروابط وبيانات الفرع والدوام والرأس والقائمة والتذييل.
 * غيّر الرقم أو الرابط أو الساعة هنا مرة واحدة فتتغير في كل الصفحات.
 */
if (PHP_SAPI !== 'cli' && realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(404);
    exit;
}

// ---------------------------------------------------------------------------------------------------------------- الوجهات
const HP_ORIGIN        = 'https://happypaws.sa';
const HP_BOOKING_URL   = 'https://app.happypaws.sa/quick-booking';
const HP_WHATSAPP      = '966920033859';
const HP_PHONE         = '920033859';
const HP_PHONE_TEL     = '+966920033859';
// دبوس العيادة نفسه بمعرّف المكان في خرائط Google، لا بحث عن المدينة.
const HP_MAP_URL       = 'https://www.google.com/maps/search/?api=1&query=%D8%B9%D9%8A%D8%A7%D8%AF%D8%A9%20%D8%A7%D9%84%D9%83%D9%81%D9%88%D9%81%20%D8%A7%D9%84%D8%B3%D8%B9%D9%8A%D8%AF%D8%A9%20%D8%A7%D9%84%D8%A8%D9%8A%D8%B7%D8%B1%D9%8A%D8%A9%20%D8%A7%D9%84%D8%B1%D8%B3&query_place_id=ChIJUYp8wFbLgxUR3lKlHQqGW08';
const HP_INSTAGRAM     = 'happypawsclinic01';
const HP_INSTAGRAM_URL = 'https://www.instagram.com/happypawsclinic01/';

const HP_WA_GENERAL    = 'مرحبًا، عندي استفسار عن خدمات عيادة الكفوف السعيدة.';
const HP_WA_PASSPORT   = 'مرحبًا، أحتاج مساعدة في عرض الجواز الرقمي لقطتي.';

const HP_NAV = [
    'home'     => ['الرئيسية', '/'],
    'about'    => ['من نحن', '/about.php'],
    'services' => ['خدماتنا', '/services.php'],
    'passport' => ['الجواز الرقمي', '/passport.php'],
    'visit'    => ['الموقع والدوام', '/#contact'],
];

// ------------------------------------------------------------------------------------------------------- دوام فرع الرس
// الدقائق من منتصف الليل بتوقيت الرياض: 570 = 9:30 صباحًا، 720 = 12 ظهرًا، 930 = 3:30 عصرًا، 1320 = 10 مساءً.
// المفتاح رقم اليوم: 0 الأحد … 5 الجمعة، 6 السبت. هذه بيانات عرض فقط ولا علاقة لها بمواعيد الحجز.
const HP_TZ = 'Asia/Riyadh';
const HP_HOURS = [
    6 => [[570, 720], [930, 1320]],
    0 => [[570, 720], [930, 1320]],
    1 => [[570, 720], [930, 1320]],
    2 => [[570, 720], [930, 1320]],
    3 => [[570, 720], [930, 1320]],
    4 => [[570, 720], [930, 1320]],
    5 => [[930, 1320]],
];
// إجازة أو دوام خاص ليوم بعينه. مثال: '2027-03-20' => ['label' => 'إجازة العيد', 'periods' => []],
const HP_HOURS_EXCEPTIONS = [];
const HP_DAY_NAMES = [0 => 'الأحد', 1 => 'الاثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس', 5 => 'الجمعة', 6 => 'السبت'];

// ------------------------------------------------------------------------------------------------------------ أدوات صغيرة
function hp_e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hp_wa(string $text = HP_WA_GENERAL): string
{
    return 'https://wa.me/' . HP_WHATSAPP . '?text=' . rawurlencode($text);
}

/** رابط ملف من ملفات الموقع مع رقم إصدار من وقت تعديله، حتى لا تبقى نسخة قديمة في الذاكرة المؤقتة. */
function hp_asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . $path;
    return '/hp-site/' . $path . '?v=' . (is_file($file) ? dechex((int) filemtime($file)) : '1');
}

function hp_icon(string $name, string $class = ''): string
{
    static $icons = null;
    $icons ??= require __DIR__ . '/icons.php';
    if (!isset($icons[$name])) {
        return '';
    }
    return '<svg class="i' . ($class !== '' ? ' ' . $class : '') . '" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false"><path d="' . $icons[$name] . '"/></svg>';
}

/** رقم الهاتف مقروءًا من اليسار داخل النص العربي. */
function hp_phone_text(): string
{
    return '<bdi dir="ltr">' . HP_PHONE . '</bdi>';
}

/** للروابط التي تفتح نافذة جديدة: الخصائص، وتنبيه لقارئ الشاشة. */
const HP_NEW_TAB = ' target="_blank" rel="noopener"';
const HP_NEW_TAB_NOTE = '<span class="sr"> (يفتح في نافذة جديدة)</span>';

function hp_book_button(string $class = 'btn btn--book'): string
{
    return '<a class="' . $class . '" href="' . HP_BOOKING_URL . '" data-book>احجز موعدًا</a>';
}

// ---------------------------------------------------------------------------------------------------------------- الدوام
function hp_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone(HP_TZ));
}

function hp_periods(DateTimeImmutable $day): array
{
    return HP_HOURS_EXCEPTIONS[$day->format('Y-m-d')]['periods'] ?? HP_HOURS[(int) $day->format('w')];
}

function hp_time(int $minutes): string
{
    if ($minutes >= 1440) {
        return '12 منتصف الليل';
    }
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    $part = $h < 12 ? 'صباحًا' : ($h < 15 ? 'ظهرًا' : ($h < 18 ? 'عصرًا' : 'مساءً'));
    return (($h % 12) ?: 12) . ($m ? ':' . str_pad((string) $m, 2, '0', STR_PAD_LEFT) : '') . ' ' . $part;
}

function hp_periods_text(array $periods): string
{
    if (!$periods) {
        return 'مغلق';
    }
    return implode('، ثم ', array_map(static fn (array $p): string => hp_time($p[0]) . ' إلى ' . hp_time($p[1]), $periods));
}

/** @return array{open:bool,label:string,detail:string} حالة العيادة في هذه اللحظة. وقت الإغلاق نفسه مغلق. */
function hp_state(DateTimeImmutable $now): array
{
    $minute = (int) $now->format('G') * 60 + (int) $now->format('i');
    $today = hp_periods($now);
    foreach ($today as [$from, $to]) {
        if ($minute >= $from && $minute < $to) {
            return ['open' => true, 'label' => 'مفتوح الآن', 'detail' => 'حتى ' . hp_time($to)];
        }
    }
    foreach ($today as [$from]) {
        if ($from > $minute) {
            return ['open' => false, 'label' => 'مغلق الآن', 'detail' => 'نفتح اليوم ' . hp_time($from)];
        }
    }
    for ($i = 1; $i <= 6; $i++) {
        $day = $now->modify('+' . $i . ' day');
        $periods = hp_periods($day);
        if ($periods) {
            $when = $i === 1 ? 'غدًا' : 'يوم ' . HP_DAY_NAMES[(int) $day->format('w')];
            return ['open' => false, 'label' => 'مغلق الآن', 'detail' => 'نفتح ' . $when . ' ' . hp_time($periods[0][0])];
        }
    }
    return ['open' => false, 'label' => 'مغلق الآن', 'detail' => ''];
}

/** خط الدوام: فترتا اليوم على خط واحد من اليمين إلى اليسار، وحلقة تقف عند الساعة الآن. */
function hp_day_line(DateTimeImmutable $now): string
{
    $periods = hp_periods($now);
    $lo = 570;
    $hi = 1320;
    foreach ($periods as [$from, $to]) {
        $lo = min($lo, $from);
        $hi = max($hi, $to);
    }
    $at = static fn (int $m): string => rtrim(rtrim(number_format(($m - $lo) * 100 / ($hi - $lo), 2, '.', ''), '0'), '.');
    $minute = (int) $now->format('G') * 60 + (int) $now->format('i');
    $html = '';
    foreach ($periods as [$from, $to]) {
        $html .= '<span class="day__open" style="--a:' . $at($from) . ';--b:' . $at($to) . '"></span>';
    }
    $marks = [];
    foreach ($periods as [$from, $to]) {
        $marks[$from] = hp_time($from);
        $marks[$to] = hp_time($to);
    }
    foreach ($marks as $m => $label) {
        [$clock, $part] = array_pad(explode(' ', $label, 2), 2, '');
        $edge = $m === $lo ? ' day__mark--start' : ($m === $hi ? ' day__mark--end' : '');
        $html .= '<span class="day__mark' . $edge . '" style="--a:' . $at($m) . '"><b>' . $clock . '</b> ' . $part . '</span>';
    }
    if ($periods && $periods[0][0] >= 930) {
        $html .= '<span class="day__mark day__mark--start day__mark--off" style="--a:0">مغلق صباحًا</span>';
    } elseif (!$periods) {
        $html .= '<span class="day__mark day__mark--start day__mark--off" style="--a:0">مغلق اليوم</span>';
    }
    $pos = max(-1.5, min(101.5, (float) $at($minute)));
    return $html . '<span class="day__now" data-day-now style="--a:' . $pos . '"></span>';
}

function hp_week_rows(DateTimeImmutable $now): string
{
    $html = '';
    foreach ([6, 0, 1, 2, 3, 4, 5] as $w) {
        $periods = HP_HOURS[$w];
        $morning = array_values(array_filter($periods, static fn (array $p): bool => $p[0] < 720));
        $evening = array_values(array_filter($periods, static fn (array $p): bool => $p[0] >= 720));
        $cell = static fn (array $list, string $off): string => $list
            ? hp_time($list[0][0]) . ' <span class="week__to">إلى ' . hp_time($list[0][1]) . '</span>'
            : '<span class="week__off">' . $off . '</span>';
        $isToday = (int) $now->format('w') === $w;
        $html .= '<tr data-day="' . $w . '"' . ($isToday ? ' class="is-today"' : '') . '><th scope="row">' . HP_DAY_NAMES[$w]
            . ' <span class="week__today"' . ($isToday ? '' : ' hidden') . '>اليوم</span></th><td>' . $cell($morning, 'مغلق صباحًا')
            . '</td><td>' . $cell($evening, 'مغلق مساءً') . '</td></tr>';
    }
    return $html;
}

/** الاستثناءات القادمة خلال أسبوعين، إن أضيف منها شيء في HP_HOURS_EXCEPTIONS. */
function hp_exceptions_notes(DateTimeImmutable $now): array
{
    $notes = [];
    for ($i = 0; $i < 14; $i++) {
        $day = $now->modify('+' . $i . ' day');
        $x = HP_HOURS_EXCEPTIONS[$day->format('Y-m-d')] ?? null;
        if ($x) {
            $notes[] = HP_DAY_NAMES[(int) $day->format('w')] . ' ' . $day->format('j/n') . ' (' . $x['label'] . '): ' . hp_periods_text($x['periods']);
        }
    }
    return $notes;
}

function hp_hours_json(): string
{
    return (string) json_encode(['tz' => HP_TZ, 'week' => HP_HOURS, 'exceptions' => (object) HP_HOURS_EXCEPTIONS, 'days' => HP_DAY_NAMES],
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
}

/** رسم خطي لكل تبويب بسماكة خط الشعار نفسه. زخرفي، والاسم والشرح بجانبه. */
function hp_cap_art(string $id): string
{
    $art = [
        'lab' => '<path class="a" d="M118 58h132M136 58v186a48 48 0 0 0 96 0V58"/><path class="b" d="M136 168c16-12 32 12 48 0s32 12 48 0"/>'
            . '<circle class="a" cx="342" cy="112" r="40"/><path class="a" d="M326 106c8-9 24-9 32 0"/><circle class="b" cx="430" cy="204" r="32"/><circle class="bf" cx="430" cy="204" r="9"/>'
            . '<circle class="a" cx="330" cy="248" r="27"/><path class="a" d="M320 244c5-6 15-6 20 0"/>',
        'imaging' => '<path class="a" d="M236 46h48M242 46 112 262c38 32 92 50 148 50s110-18 148-50L278 46"/><path class="a thin" d="M206 128c30 18 78 18 108 0M172 184c48 32 128 32 176 0"/>'
            . '<path class="b" d="M206 268c0-26 6-44 16-55 3-4 8-4 11 0 6 7 10 14 13 22 9-2 19-2 28 0 3-8 7-15 13-22 3-4 8-4 11 0 10 11 16 29 16 55"/><circle class="bf" cx="242" cy="258" r="5"/><circle class="bf" cx="278" cy="258" r="5"/>',
        'surgery' => '<path class="a" d="M66 214c70-44 134-44 200-8s124 34 190-12"/><path class="b" d="m116 158 16 70M176 146l6 72M238 156l-8 72M300 186l-20 66M360 194l-14 70"/>'
            . '<path class="a thin" d="M360 194c18-54 6-98-46-112"/><path class="a" d="M314 82c34-34 92-34 124 6"/><circle class="a" cx="446" cy="98" r="11"/>',
    ][$id] ?? '';
    $box = ['lab' => '106 34 368 270', 'imaging' => '98 30 324 300', 'surgery' => '52 44 418 222'][$id] ?? '0 0 520 340';
    return '<svg class="art" viewBox="' . $box . '" aria-hidden="true" focusable="false">' . $art . '</svg>';
}

/** بيانات منظمة لمحركات البحث: ما هو معروض وموثق فقط. */
function hp_clinic_jsonld(): array
{
    $days = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
    $slots = [];
    foreach ([6, 0, 1, 2, 3, 4, 5] as $w) {
        foreach (HP_HOURS[$w] as [$from, $to]) {
            $slots[$from . '-' . $to]['days'][] = $days[$w];
            $slots[$from . '-' . $to]['at'] = [$from, $to];
        }
    }
    $clock = static fn (int $m): string => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    return [
        '@context' => 'https://schema.org',
        '@type' => 'VeterinaryCare',
        '@id' => HP_ORIGIN . '/#clinic',
        'name' => 'عيادة الكفوف السعيدة البيطرية',
        'alternateName' => 'الكفوف السعيدة',
        'description' => 'عيادة بيطرية متخصصة بالقطط في الرس، القصيم.',
        'url' => HP_ORIGIN . '/',
        'logo' => HP_ORIGIN . '/hp-site/img/icon-512.png',
        'image' => HP_ORIGIN . '/hp-site/img/share-cat.jpg',
        'telephone' => HP_PHONE_TEL,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'طريق الملك فهد', 'addressLocality' => 'الرس', 'addressRegion' => 'القصيم', 'postalCode' => '51921', 'addressCountry' => 'SA'],
        'hasMap' => HP_MAP_URL,
        'openingHoursSpecification' => array_values(array_map(static fn (array $s): array => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $s['days'],
            'opens' => $clock($s['at'][0]), 'closes' => $clock($s['at'][1])], $slots)),
        'sameAs' => [HP_INSTAGRAM_URL],
    ];
}

/** ملخص الدوام للتذييل: يجمع الأيام المتتالية ذات الساعات نفسها. */
function hp_hours_summary(): string
{
    $groups = [];
    foreach ([6, 0, 1, 2, 3, 4, 5] as $w) {
        $last = count($groups) - 1;
        if ($last >= 0 && $groups[$last]['p'] === HP_HOURS[$w]) {
            $groups[$last]['to'] = $w;
        } else {
            $groups[] = ['from' => $w, 'to' => $w, 'p' => HP_HOURS[$w]];
        }
    }
    $html = '';
    foreach ($groups as $g) {
        $name = $g['from'] === $g['to'] ? HP_DAY_NAMES[$g['from']] : HP_DAY_NAMES[$g['from']] . ' إلى ' . HP_DAY_NAMES[$g['to']];
        $lines = $g['p'] ? array_map(static fn (array $p): string => hp_time($p[0]) . ' إلى ' . hp_time($p[1]), $g['p']) : ['مغلق'];
        $html .= '<p><b>' . $name . '</b><br>' . implode('<br>', $lines) . '</p>';
    }
    return $html;
}

// ----------------------------------------------------------------------------------------------------------- إطار الصفحة
/** يوحّد العنوان الأساسي: www وindex.php يذهبان إلى https://happypaws.sa. يعمل على النطاق الحقيقي وحده ولقراءة الصفحات فقط. */
function hp_canonicalize(string $path): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
    if (!in_array($method, ['GET', 'HEAD'], true) || !in_array($host, ['happypaws.sa', 'www.happypaws.sa'], true)) {
        return;
    }
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $asked = strtok($uri, '?') ?: '/';
    if ($host === 'happypaws.sa' && $asked !== '/index.php') {
        return;
    }
    $query = strpos($uri, '?') !== false ? substr($uri, strpos($uri, '?')) : '';
    header('Location: ' . HP_ORIGIN . $path . $query, true, 301);
    exit;
}

/**
 * يفتح الصفحة حتى بداية المحتوى.
 * @param array{key:string,path:string,title:string,desc:string,index?:bool,canonical?:bool,css?:list<string>,preload?:string,jsonld?:array} $page
 */
function hp_open(array $page): void
{
    $index = $page['index'] ?? true;
    $image = HP_ORIGIN . '/hp-site/img/share-cat.jpg';
    ?><!doctype html>
<html lang="ar" dir="rtl" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script>document.documentElement.className='js'</script>
<title><?= hp_e($page['title']) ?></title>
<meta name="description" content="<?= hp_e($page['desc']) ?>">
<?php if (!$index): ?>
<meta name="robots" content="noindex, nofollow">
<?php else: ?>
<link rel="canonical" href="<?= hp_e(HP_ORIGIN . $page['path']) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="الكفوف السعيدة">
<meta property="og:locale" content="ar_SA">
<meta property="og:title" content="<?= hp_e($page['title']) ?>">
<meta property="og:description" content="<?= hp_e($page['desc']) ?>">
<meta property="og:url" content="<?= hp_e(HP_ORIGIN . $page['path']) ?>">
<meta property="og:image" content="<?= $image ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="قطة ثلاثية الألوان على خلفية بترولية وشعار الكفوف السعيدة">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0C2C32">
<meta name="format-detection" content="telephone=no">
<link rel="icon" href="<?= hp_asset('img/icon.svg') ?>" type="image/svg+xml">
<link rel="icon" href="<?= hp_asset('img/icon-96.png') ?>" type="image/png" sizes="96x96">
<link rel="apple-touch-icon" href="<?= hp_asset('img/icon-180.png') ?>">
<link rel="preload" href="/hp-site/fonts/baloo-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/hp-site/fonts/tajawal-400.woff2" as="font" type="font/woff2" crossorigin>
<?= $page['preload'] ?? '' ?>
<link rel="stylesheet" href="<?= hp_asset('site.css') ?>">
<?php foreach ($page['css'] ?? [] as $css): ?>
<link rel="stylesheet" href="<?= hp_asset($css) ?>">
<?php endforeach; ?>
<script src="<?= hp_asset('site.js') ?>" defer onerror="document.documentElement.className='no-js'"></script>
<?php foreach ($page['js'] ?? [] as $js): ?>
<script src="<?= hp_asset($js) ?>" defer></script>
<?php endforeach; ?>
<?php if (!empty($page['jsonld'])): ?>
<script type="application/ld+json"><?= json_encode($page['jsonld'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
</head>
<body class="page-<?= $page['key'] ?>">
<a class="skip" href="#main">تجاوز إلى المحتوى</a>
<header class="hd" data-header>
  <div class="wrap hd__in">
    <a class="hd__logo" href="/"><img src="<?= hp_asset('img/logo.svg') ?>" width="82" height="68" alt="الكفوف السعيدة، الرئيسية"></a>
    <nav class="hd__nav" aria-label="التنقل الرئيسي">
      <ul><?= hp_nav_items($page['key']) ?></ul>
    </nav>
    <?= hp_book_button('btn btn--book hd__book') ?>

    <button class="hd__menu" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="menu" data-menu-open><?= hp_icon('list') ?><span class="sr">فتح القائمة</span></button>
  </div>
</header>
<main id="main" tabindex="-1">
<?php
}

function hp_nav_items(string $current): string
{
    $html = '';
    foreach (HP_NAV as $key => [$label, $href]) {
        if ($key === 'visit' && $current === 'home') {
            $href = '#contact';
        }
        $html .= '<li><a href="' . $href . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a></li>';
    }
    return $html;
}

/**
 * يغلق الصفحة: التذييل وشريط الحجز وقائمة الجوال.
 * @param array{key:string,bar?:bool,final?:bool} $page  bar: شريط الحجز أسفل الجوال. final: دعوة الحجز الختامية مدمجة في أعلى التذييل.
 */
function hp_close(array $page): void
{
    $key = $page['key'];
    $final = $page['final'] ?? false;
    ?>
</main>
<footer class="ft">
<?php if ($final): ?>
  <section class="wrap ft__final" aria-labelledby="final-title">
    <h2 id="final-title">اختر موعدًا لقطتك</h2>
    <div class="ft__finalgo">
      <?= hp_book_button() ?>

      <a class="link link--wa" href="<?= hp_e(hp_wa()) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('whatsapp-logo') ?><span>استفسر عبر واتساب</span><?= HP_NEW_TAB_NOTE ?></a>
    </div>
  </section>
<?php endif; ?>
  <div class="wrap ft__in">
    <div class="ft__who">
      <a class="ft__logo" href="/"><img src="<?= hp_asset('img/logo.svg') ?>" width="128" height="106" loading="lazy" alt="الكفوف السعيدة، الرئيسية"></a>
      <p>عيادة بيطرية متخصصة بالقطط في الرس، القصيم</p>
      <?php if (!$final): ?><?= hp_book_button('btn btn--book ft__book') ?><?php endif; ?>

    </div>
    <nav class="ft__nav" aria-label="روابط التذييل">
      <h2>الصفحات</h2>
      <ul><?= hp_nav_items($key) ?></ul>
    </nav>
    <div class="ft__contact">
      <h2>تواصل معنا</h2>
      <ul>
        <li><a href="tel:<?= HP_PHONE_TEL ?>"><?= hp_icon('phone') ?><span>اتصل بالعيادة <?= hp_phone_text() ?></span></a></li>
<?php if (!$final): ?>
        <li><a href="<?= hp_e(hp_wa($key === 'passport' ? HP_WA_PASSPORT : HP_WA_GENERAL)) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('whatsapp-logo') ?><span>استفسر عبر واتساب</span><?= HP_NEW_TAB_NOTE ?></a></li>
<?php endif; ?>
        <li><a href="<?= hp_e(HP_MAP_URL) ?>"<?= HP_NEW_TAB ?>><?= hp_icon('map-pin') ?><span>افتح الخريطة</span><?= HP_NEW_TAB_NOTE ?></a></li>
        <li><a href="<?= HP_INSTAGRAM_URL ?>"<?= HP_NEW_TAB ?>><?= hp_icon('instagram-logo') ?><span>إنستغرام <bdi dir="ltr">@<?= HP_INSTAGRAM ?></bdi></span><?= HP_NEW_TAB_NOTE ?></a></li>
      </ul>
    </div>
<?php if ($key !== 'home'): ?>
    <div class="ft__hours">
      <h2>الدوام</h2>
      <?= hp_hours_summary() ?>

    </div>
<?php endif; ?>
  </div>
  <p class="wrap ft__rights">© <?= hp_now()->format('Y') ?> الكفوف السعيدة. جميع الحقوق محفوظة.</p>
</footer>
<?php if ($page['bar'] ?? true): ?>
<aside class="bar" aria-label="الوصول السريع للحجز" data-bar hidden><a class="btn btn--book" href="<?= HP_BOOKING_URL ?>">احجز موعدًا</a></aside>
<?php endif; ?>
<dialog class="menu" id="menu" aria-label="القائمة" data-menu>
  <div class="menu__top">
    <img src="<?= hp_asset('img/symbol.svg') ?>" width="52" height="48" alt="" loading="lazy">
    <button class="menu__close" type="button" data-menu-close><?= hp_icon('x') ?><span class="sr">إغلاق القائمة</span></button>
  </div>
  <nav aria-label="قائمة الجوال"><ul><?= hp_nav_items($key) ?></ul></nav>
  <a class="btn btn--book" href="<?= HP_BOOKING_URL ?>">احجز موعدًا</a>
</dialog>
</body>
</html>
<?php
}
