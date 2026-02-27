<?php
// ป้องกัน error แสดงหน้าจอ (ใช้ตอน production)
mysqli_report(MYSQLI_REPORT_OFF);

// ตั้งค่า Timezone
date_default_timezone_set('Asia/Bangkok');

// ข้อมูลเชื่อมต่อฐานข้อมูล
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "student_management";

// สร้างการเชื่อมต่อ
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ตั้งค่า charset ป้องกันภาษาไทยเพี้ยน
$conn->set_charset("utf8mb4");
?>