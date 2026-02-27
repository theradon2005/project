<?php
include("../../auth/check_auth.php");
include("../../config/db.php");

// อนุญาตเฉพาะ admin หรือ staff
if ($_SESSION['role'] === 'user') {
    header("Location: list.php");
    exit();
}

// ต้องเป็น POST เท่านั้น
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit();
}

// ตรวจสอบ id
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: list.php");
    exit();
}

$id = intval($_POST['id']);

// เช็คว่ามีนักศึกษาจริงไหม
$stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit();
}

// ลบข้อมูล
$delete = $conn->prepare("DELETE FROM students WHERE id = ?");
$delete->bind_param("i", $id);
$delete->execute();

header("Location: list.php?success=deleted");
exit();
?>