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

// ดึงข้อมูล enrollment
$stmt = $conn->prepare("SELECT * FROM enrollments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: list.php");
    exit();
}

$data = $result->fetch_assoc();

// ดึง students
$students = $conn->query("SELECT id, student_code, first_name FROM students");

// ดึง courses
$courses = $conn->query("SELECT id, course_name FROM courses");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = intval($_POST['student_id']);
    $course_id  = intval($_POST['course_id']);
    $grade      = trim($_POST['grade']);
    $enroll_date = $_POST['enroll_date'];
    $status     = $_POST['status'];

    $allowed_status = ['enrolled','completed','dropped'];

    if (
        $student_id <= 0 ||
        $course_id <= 0 ||
        empty($enroll_date) ||
        !in_array($status, $allowed_status)
    ) {
        $error = "ข้อมูลไม่ถูกต้อง";
    } else {

        $update = $conn->prepare("
            UPDATE enrollments SET
                student_id=?,
                course_id=?,
                grade=?,
                enroll_date=?,
                status=?
            WHERE id=?
        ");

        $update->bind_param(
            "iisssi",
            $student_id,
            $course_id,
            $grade,
            $enroll_date,
            $status,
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

<h3 class="fw-bold mb-3">แก้ไขการลงทะเบียน</h3>

<a href="list.php" class="btn btn-secondary mb-3">⬅ กลับ</a>

<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">นักศึกษา</label>
<select name="student_id" class="form-select" required>
<?php while($s = $students->fetch_assoc()): ?>
<option value="<?= htmlspecialchars($s['id']) ?>"
<?= ($s['id'] == $data['student_id']) ? 'selected' : '' ?>>
<?= htmlspecialchars($s['student_code']." - ".$s['first_name']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">รายวิชา</label>
<select name="course_id" class="form-select" required>
<?php while($c = $courses->fetch_assoc()): ?>
<option value="<?= htmlspecialchars($c['id']) ?>"
<?= ($c['id'] == $data['course_id']) ? 'selected' : '' ?>>
<?= htmlspecialchars($c['course_name']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">เกรด</label>
<input type="text" name="grade"
       class="form-control"
       value="<?= htmlspecialchars($data['grade']) ?>">
</div>

<div class="mb-3">
<label class="form-label">วันที่ลงทะเบียน</label>
<input type="date" name="enroll_date"
       class="form-control"
       value="<?= htmlspecialchars($data['enroll_date']) ?>"
       required>
</div>

<div class="mb-3">
<label class="form-label">สถานะ</label>
<select name="status" class="form-select" required>
<option value="enrolled"
<?= $data['status']=="enrolled"?'selected':'' ?>>ลงทะเบียนแล้ว</option>

<option value="completed"
<?= $data['status']=="completed"?'selected':'' ?>>เสร็จสิ้น</option>

<option value="dropped"
<?= $data['status']=="dropped"?'selected':'' ?>>ถอนรายวิชา</option>
</select>
</div>

<button type="submit" class="btn btn-primary">
อัปเดต
</button>

</form>

</div>
</div>

<?php include("../../includes/footer.php"); ?>