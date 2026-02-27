<?php
include("../../auth/check_auth.php");
include("../../config/db.php");

// อนุญาตเฉพาะ admin หรือ staff
if ($_SESSION['role'] == 'user') {
    die("Access Denied");
}

// ต้องเป็น POST เท่านั้น
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

// ตรวจสอบว่ามี id ส่งมาหรือไม่
if (!isset($_POST['id']) || empty($_POST['id'])) {
    die("Invalid ID");
}

$id = intval($_POST['id']);

// ตรวจสอบก่อนว่ามีข้อมูลจริงไหม
$check = $conn->prepare("SELECT id FROM enrollments WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Data not found");
}

// ลบข้อมูลด้วย Prepared Statement
$stmt = $conn->prepare("DELETE FROM enrollments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: list.php");
exit();
?>