<?php
include("../../auth/check_auth.php");
include("../../config/db.php");

// อนุญาตเฉพาะ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../dashboard.php");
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

// ห้ามลบตัวเอง
if ($id === $_SESSION['user_id']) {
    header("Location: list.php?error=cannot_delete_self");
    exit();
}

// เช็คว่ามี user จริงไหม
$stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit();
}

// ลบ
$delete = $conn->prepare("DELETE FROM users WHERE id = ?");
$delete->bind_param("i", $id);
$delete->execute();

header("Location: list.php?success=deleted");
exit();
?>