<?php
// เริ่ม session ถ้ายังไม่เริ่ม
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ถ้าไม่มี user_id หรือ role ถือว่ายังไม่ login
if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {

    // ล้าง session กันค้าง
    $_SESSION = [];
    session_destroy();

    // redirect ไปหน้า login แบบ absolute path
    header("Location: /student_management/auth/login.php");
    exit();
}