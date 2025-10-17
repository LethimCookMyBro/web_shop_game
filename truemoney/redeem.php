<?php
// ไฟล์: /api/truemoney/redeem.php

header('Content-Type: application/json; charset=utf-8');

// --- ตรวจสอบว่าได้รับข้อมูลครบหรือไม่ ---
if (empty($_GET['voucher']) || empty($_GET['phone'])) {
    echo json_encode([
        "code" => "400",
        "status" => "error",
        "message" => "กรุณากรอกข้อมูลให้ครบ"
    ]);
    exit();
}

$voucher_hash = $_GET['voucher'];
$phone_number = $_GET['phone']; // เบอร์โทรศัพท์ที่จะใช้รับเงิน

// --- เตรียมข้อมูลสำหรับส่งไปยัง TrueMoney ---
$url = "https://gift.truemoney.com/campaign/vouchers/" . $voucher_hash . "/redeem";
$payload = json_encode([
    "mobile" => $phone_number,
    "voucher_hash" => $voucher_hash
]);

// --- ใช้ cURL เพื่อส่ง Request ไปยัง TrueMoney ---
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Accept: application/json'
));

$response_truemoney = curl_exec($ch);
curl_close($ch);

$result = json_decode($response_truemoney, true);

// --- แปลงผลลัพธ์ที่ได้จาก TrueMoney ให้เป็นรูปแบบที่ class.php ต้องการ ---
if (isset($result['status']['code']) && $result['status']['code'] == 'SUCCESS') {
    // ถ้าสำเร็จ
    echo json_encode([
        "code" => "200",
        "status" => "success",
        "message" => "เติมเงินสำเร็จ จำนวน " . $result['data']['voucher']['amount_baht'] . " บาท",
        "data" => [
            "amount" => $result['data']['voucher']['amount_baht'],
            "name" => "ซองอั่งเปา" // API ของ TrueMoney ไม่ได้ให้ชื่อผู้ส่งมา เราจึงใส่เป็นข้อความกลางๆ แทน
        ]
    ]);
} else {
    // ถ้าไม่สำเร็จ
    $errorMessage = isset($result['status']['message']) ? $result['status']['message'] : "เกิดข้อผิดพลาดไม่ทราบสาเหตุ";
    echo json_encode([
        "code" => "400", // รหัสข้อผิดพลาด
        "status" => "error",
        "message" => $errorMessage
    ]);
}
?>