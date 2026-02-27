<?php
include("../../auth/check_auth.php");
include("../../config/db.php");

if ($_SESSION['role'] == 'user') {
    die("Access Denied");
}

/* ต้องเป็น POST เท่านั้น */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

/* ตรวจสอบ id */
if (!isset($_POST['id']) || empty($_POST['id'])) {
    die("Invalid ID");
}

$id = intval($_POST['id']);

/* ตรวจสอบว่ามีข้อมูลจริงไหม */
$check = $conn->prepare("SELECT id FROM courses WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Data not found");
}

/* ตรวจสอบว่าถูกใช้งานใน enrollments หรือไม่ */
$used = $conn->prepare("SELECT id FROM enrollments WHERE course_id = ?");
$used->bind_param("i", $id);
$used->execute();
$usedResult = $used->get_result();

if ($usedResult->num_rows > 0) {
    die("ไม่สามารถลบได้ เนื่องจากมีนักศึกษาลงทะเบียนวิชานี้อยู่");
}

/* ลบข้อมูล */
$stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: list.php");
exit();
?>