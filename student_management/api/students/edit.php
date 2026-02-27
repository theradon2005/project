<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

// อนุญาตเฉพาะ admin หรือ staff
if ($_SESSION['role'] === 'user') {
    header("Location: list.php");
    exit();
}

// ตรวจสอบ id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = intval($_GET['id']);

// ดึงข้อมูลนักศึกษา
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit();
}

$student = $result->fetch_assoc();
$error = "";

// เมื่อ submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_code = trim($_POST['student_code']);
    $first_name   = trim($_POST['first_name']);
    $last_name    = trim($_POST['last_name']);
    $faculty      = trim($_POST['faculty']);
    $year_level   = intval($_POST['year_level']);

    if (
        empty($student_code) ||
        empty($first_name) ||
        empty($last_name) ||
        empty($faculty) ||
        $year_level <= 0
    ) {
        $error = "กรุณากรอกข้อมูลให้ถูกต้อง";
    } else {

        $update = $conn->prepare("
            UPDATE students SET
                student_code=?,
                first_name=?,
                last_name=?,
                faculty=?,
                year_level=?
            WHERE id=?
        ");

        $update->bind_param(
            "ssssii",
            $student_code,
            $first_name,
            $last_name,
            $faculty,
            $year_level,
            $id
        );

        $update->execute();

        header("Location: list.php?success=updated");
        exit();
    }
}
?>

<div class="card">
<div class="card-body">

<h3 class="fw-bold mb-3">แก้ไขข้อมูลนักศึกษา</h3>

<a href="list.php" class="btn btn-secondary mb-3">⬅ กลับ</a>

<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">รหัสนักศึกษา</label>
<input type="text" name="student_code"
       class="form-control"
       value="<?= htmlspecialchars($student['student_code']) ?>"
       required>
</div>

<div class="mb-3">
<label class="form-label">ชื่อ</label>
<input type="text" name="first_name"
       class="form-control"
       value="<?= htmlspecialchars($student['first_name']) ?>"
       required>
</div>

<div class="mb-3">
<label class="form-label">นามสกุล</label>
<input type="text" name="last_name"
       class="form-control"
       value="<?= htmlspecialchars($student['last_name']) ?>"
       required>
</div>

<div class="mb-3">
<label class="form-label">คณะ</label>
<input type="text" name="faculty"
       class="form-control"
       value="<?= htmlspecialchars($student['faculty']) ?>"
       required>
</div>

<div class="mb-3">
<label class="form-label">ชั้นปี</label>
<input type="number" name="year_level"
       class="form-control"
       value="<?= htmlspecialchars($student['year_level']) ?>"
       required>
</div>

<button type="submit" class="btn btn-primary">
บันทึกการแก้ไข
</button>

<a href="list.php" class="btn btn-secondary">
ยกเลิก
</a>

</form>

</div>
</div>

<?php include("../../includes/footer.php"); ?>