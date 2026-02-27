<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

// อนุญาตเฉพาะ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $allowed_roles = ['admin', 'staff', 'user'];

    if (empty($username) || empty($password)) {
        $error = "กรุณากรอกข้อมูลให้ครบ";
    } elseif (!in_array($role, $allowed_roles)) {
        $error = "บทบาทไม่ถูกต้อง";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "ชื่อผู้ใช้นี้มีอยู่แล้ว";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);
            $stmt->execute();

            header("Location: list.php?success=added");
            exit();
        }
    }
}
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">เพิ่มผู้ใช้งาน</h4>
        </div>

        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">ชื่อผู้ใช้</label>
                    <input type="text" 
                           name="username" 
                           class="form-control"
                           required
                           value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">รหัสผ่าน</label>
                    <input type="password" 
                           name="password" 
                           class="form-control" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">บทบาท</label>
                    <select name="role" class="form-select" required>
                        <option value="admin">แอดมิน</option>
                        <option value="staff">ผู้ช่วย</option>
                        <option value="user">ผู้ใช้</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-danger">
                    บันทึกข้อมูล
                </button>
                <a href="list.php" class="btn btn-secondary">
                    ย้อนกลับ
                </a>

            </form>

        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>