<?php
/**
 * صفحة الحجز القديمة متقاعدة. كل زيارة لها تذهب مباشرة إلى نظام المواعيد.
 * لا يُنقل الاستعلام ولا الحقول القديمة، ولا يُعاد إرسال أي نموذج: طلب غير القراءة يتحول إلى فتح عادي للصفحة (303).
 * مدة التخزين ساعة، حتى يمكن الرجوع عن التحويل بسرعة إن لزم.
 */
$booking = 'https://app.happypaws.sa/quick-booking';
$reading = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true);

header('Cache-Control: ' . ($reading ? 'public, max-age=3600' : 'no-store'));
header('Content-Type: text/html; charset=utf-8');
header('Location: ' . $booking, true, $reading ? 301 : 303);
?><!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>احجز موعد قطتك – الكفوف السعيدة</title></head>
<body>
<p><a href="<?= $booking ?>">احجز موعدًا</a></p>
<p><a href="tel:+966920033859">اتصل بالعيادة <bdi dir="ltr">920033859</bdi></a></p>
</body>
</html>
