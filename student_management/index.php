<?php
// เริ่ม session ถ้ายังไม่เริ่ม
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ถ้า login แล้ว → ไป dashboard
if (!empty($_SESSION['user_id'])) {
    header("Location: /student_management/dashboard.php");
    exit();
}

// ถ้ายังไม่ login → ไปหน้า login
header("Location: /student_management/auth/login.php");
exit();