<?php
// เริ่ม session ถ้ายังไม่เริ่ม
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ล้างค่า session ทั้งหมด
$_SESSION = [];

// ลบ session cookie (ถ้ามี)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// ทำลาย session
session_destroy();

// เปลี่ยน session id ใหม่ (กัน reuse)
session_regenerate_id(true);

// กลับหน้าแรก
header("Location: /student_management/index.php");
exit();