<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

// อนุญาตเฉพาะ admin หรือ staff
if ($_SESSION['role'] === 'user') {
    header("Location: list.php");
    exit();
}

$error = "";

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

        $check = $conn->prepare("SELECT id FROM students WHERE student_code = ?");
        $check->bind_param("s", $student_code);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "รหัสนักศึกษานี้มีอยู่แล้ว";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO students
                (student_code, first_name, last_name, faculty, year_level)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssssi",
                $student_code,
                $first_name,
                $last_name,
                $faculty,
                $year_level
            );

            $stmt->execute();

            header("Location: list.php?success=added");
            exit();
        }
    }
}
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">เพิ่มนักศึกษา</h4>
        </div>

        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">รหัสนักศึกษา</label>
                        <input type="text" name="student_code" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">คณะ</label>
                        <input type="text" name="faculty" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ชื่อ</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">นามสกุล</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">ชั้นปี</label>
                    <input type="number" name="year_level" class="form-control" min="1" max="8" required>
                </div>

                <button type="submit" class="btn btn-success">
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