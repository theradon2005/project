<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

// อนุญาตเฉพาะ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../dashboard.php");
    exit();
}

// ตรวจสอบ id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = intval($_GET['id']);

// ดึงข้อมูลผู้ใช้
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit();
}

$data = $result->fetch_assoc();

// เมื่อกดอัปเดต
if (isset($_POST['submit'])) {

    $allowed_roles = ['admin', 'staff', 'user'];
    $role = $_POST['role'];

    if (!in_array($role, $allowed_roles)) {
        echo "<div class='alert alert-danger'>บทบาทไม่ถูกต้อง</div>";
    } else {

        $update = $conn->prepare("UPDATE users SET role=? WHERE id=?");
        $update->bind_param("si", $role, $id);
        $update->execute();

        header("Location: list.php");
        exit();
    }
}
?>

<div class="card">
    <div class="card-body">

        <h3 class="fw-bold mb-3">แก้ไขผู้ใช้งาน</h3>

        <a href="list.php" class="btn btn-secondary mb-3">⬅ กลับ</a>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">ชื่อผู้ใช้</label>
                <input type="text" class="form-control"
                       value="<?= htmlspecialchars($data['username']) ?>"
                       disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">บทบาท</label>
                <select name="role" class="form-select" required>
                    <option value="staff" <?= $data['role']=='staff'?'selected':'' ?>>ผู้ช่วย</option>
                    <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>แอดมิน</option>
                    <option value="user"  <?= $data['role']=='user'?'selected':'' ?>>ผู้ใช้</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">
                บันทึกการแก้ไข
            </button>

        </form>

    </div>
</div>

<?php include("../../includes/footer.php"); ?>