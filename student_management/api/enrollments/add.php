<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

if ($_SESSION['role'] == 'user') {
    die("Access Denied");
}

/* ------------------ ดึงข้อมูลนักศึกษา ------------------ */
$stmtStudents = $conn->prepare("SELECT id, student_code, first_name, last_name FROM students ORDER BY id DESC");
$stmtStudents->execute();
$students = $stmtStudents->get_result();

/* ------------------ ดึงข้อมูลรายวิชา ------------------ */
$stmtCourses = $conn->prepare("SELECT id, course_name FROM courses ORDER BY id DESC");
$stmtCourses->execute();
$courses = $stmtCourses->get_result();

/* ------------------ บันทึกข้อมูล ------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['student_id']) ||
        empty($_POST['course_id']) ||
        empty($_POST['enroll_date']) ||
        empty($_POST['status'])
    ) {
        echo "<div class='alert alert-danger'>กรุณากรอกข้อมูลให้ครบ</div>";
    } else {

        $student = intval($_POST['student_id']);
        $course  = intval($_POST['course_id']);
        $grade   = trim($_POST['grade']);
        $date    = $_POST['enroll_date'];
        $status  = trim($_POST['status']);

        /* ---- ป้องกันลงทะเบียนซ้ำ ---- */
        $check = $conn->prepare("SELECT id FROM enrollments WHERE student_id=? AND course_id=?");
        $check->bind_param("ii", $student, $course);
        $check->execute();
        $resultCheck = $check->get_result();

        if ($resultCheck->num_rows > 0) {
            echo "<div class='alert alert-warning'>นักศึกษาคนนี้ลงทะเบียนวิชานี้แล้ว</div>";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO enrollments 
                (student_id, course_id, grade, enroll_date, status)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("iisss", $student, $course, $grade, $date, $status);
            $stmt->execute();

            header("Location: list.php");
            exit();
        }
    }
}
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>เพิ่มการลงทะเบียน</h4>
        </div>
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">นักศึกษา</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- เลือกนักศึกษา --</option>
                        <?php while($s = $students->fetch_assoc()) { ?>
                            <option value="<?= htmlspecialchars($s['id']) ?>">
                                <?= htmlspecialchars($s['student_code']." - ".$s['first_name']." ".$s['last_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">รายวิชา</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- เลือกรายวิชา --</option>
                        <?php while($c = $courses->fetch_assoc()) { ?>
                            <option value="<?= htmlspecialchars($c['id']) ?>">
                                <?= htmlspecialchars($c['course_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">เกรด</label>
                    <input type="text" name="grade" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">วันที่ลงทะเบียน</label>
                    <input type="date" name="enroll_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">สถานะ</label>
                    <select name="status" class="form-select" required>
                        <option value="enrolled">ลงทะเบียนแล้ว</option>
                        <option value="completed">เสร็จสิ้น</option>
                        <option value="dropped">ถอนรายวิชา</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">บันทึก</button>
                <a href="list.php" class="btn btn-secondary">ย้อนกลับ</a>

            </form>

        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>