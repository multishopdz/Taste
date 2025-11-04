<?php
header('Content-Type: application/json; charset=UTF-8');
mb_internal_encoding("UTF-8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $state = trim($_POST['state']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $delivery = trim($_POST['delivery']);
    $date = date("Y-m-d H:i:s");

    $file = 'orders.csv';

    // فتح الملف للكتابة
    $isNewFile = !file_exists($file);
    $fp = fopen($file, 'a');

    // إذا كان الملف جديد نضيف رؤوس الأعمدة
    if ($isNewFile) {
        // إضافة ترميز UTF-8 للملف (مهم جدًا)
        fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($fp, ['الاسم', 'رقم الهاتف', 'الولاية', 'البلدية', 'العنوان', 'طريقة التوصيل', 'تاريخ الطلب']);
    }

    // حفظ بيانات الطلب
    fputcsv($fp, [$name, $phone, $state, $city, $address, $delivery, $date]);
    fclose($fp);

    echo json_encode([
        'success' => true,
        'order' => [
            'name' => $name,
            'phone' => $phone,
            'state' => $state,
            'city' => $city,
            'address' => $address,
            'delivery' => $delivery,
            'date' => $date
        ]
    ]);
} else {
    echo json_encode(['success' => false]);
}
?>
