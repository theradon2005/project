<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

if ($_SESSION['role'] == 'user') {
    header("Location: list.php");
    exit();
}

$error = "";

/* ------------------ ตรวจสอบ ID ------------------ */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $error = "Invalid ID";
} else {

    $id = intval($_GET['id']);

    /* ------------------ ดึงข้อมูลเดิม ------------------ */
    $stmt = $conn->prepare("SELECT id, course_code, course_name, credit FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $error = "ไม่พบข้อมูล";
    } else {
        $data = $result->fetch_assoc();
    }
}

/* ------------------ Update ------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

    if (
        empty($_POST['course_code']) ||
        empty($_POST['course_name']) ||
        empty($_POST['credit'])
    ) {
        $error = "กรุณากรอกข้อมูลให้ครบ";
    } else {

        $code   = trim($_POST['course_code']);
        $name   = trim($_POST['course_name']);
        $credit = intval($_POST['credit']);

        $update = $conn->prepare("
            UPDATE courses
            SET course_code = ?, 
                course_name = ?, 
                credit = ?
            WHERE id = ?
        ");
        $update->bind_param("ssii", $code, $name, $credit, $id);
        $update->execute();

        header("Location: list.php?success=updated");
        exit();
    }
}
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">แก้ไขรายวิชา</h4>
        </div>

        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($data)): ?>
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">รหัสวิชา</label>
                    <input type="text" 
                           name="course_code"
                           class="form-control"
                           value="<?= htmlspecialchars($data['course_code']) ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ชื่อวิชา</label>
                    <input type="text" 
                           name="course_name"
                           class="form-control"
                           value="<?= htmlspecialchars($data['course_name']) ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">หน่วยกิต</label>
                    <input type="number" 
                           name="credit"
                           class="form-control"
                           min="1" max="10"
                           value="<?= htmlspecialchars($data['credit']) ?>" 
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    อัปเดตข้อมูล
                </button>
                <a href="list.php" class="btn btn-secondary">
                    ย้อนกลับ
                </a>

            </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>