<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

if ($_SESSION['role'] == 'user') {
    die("Access Denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['course_code']) ||
        empty($_POST['course_name']) ||
        empty($_POST['credit']) ||
        empty($_POST['semester']) ||
        empty($_POST['academic_year']) ||
        empty($_POST['status'])
    ) {
        echo "<div class='alert alert-danger text-center'>กรุณากรอกข้อมูลให้ครบ</div>";
    } else {

        $code      = trim($_POST['course_code']);
        $name      = trim($_POST['course_name']);
        $credit    = intval($_POST['credit']);
        $desc      = trim($_POST['description']);
        $lecturer  = trim($_POST['lecturer']);
        $semester  = trim($_POST['semester']);
        $year      = intval($_POST['academic_year']);
        $status    = trim($_POST['status']);

        /* -------- ป้องกันรหัสวิชาซ้ำ -------- */
        $check = $conn->prepare("SELECT id FROM courses WHERE course_code = ?");
        $check->bind_param("s", $code);
        $check->execute();
        $resultCheck = $check->get_result();

        if ($resultCheck->num_rows > 0) {
            echo "<div class='alert alert-warning text-center'>รหัสวิชานี้มีอยู่แล้ว</div>";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO courses
                (course_code, course_name, credit, description, lecturer, semester, academic_year, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssisssis",
                $code,
                $name,
                $credit,
                $desc,
                $lecturer,
                $semester,
                $year,
                $status
            );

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
            <h4 class="mb-0">เพิ่มรายวิชา</h4>
        </div>
        <div class="card-body">

            <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">รหัสวิชา</label>
                        <input type="text" name="course_code" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ชื่อวิชา</label>
                        <input type="text" name="course_name" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">หน่วยกิต</label>
                        <input type="number" name="credit" min="1" max="10" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">ภาคเรียน</label>
                        <input type="text" name="semester" class="form-control" placeholder="1 / 2 / Summer" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">ปีการศึกษา</label>
                        <input type="number" name="academic_year" min="2500" max="3000" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">สถานะ</label>
                        <select name="status" class="form-select" required>
                            <option value="open">เปิด</option>
                            <option value="closed">ปิด</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">คำอธิบาย</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">อาจารย์ผู้สอน</label>
                    <input type="text" name="lecturer" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">บันทึก</button>
                <a href="list.php" class="btn btn-secondary">ย้อนกลับ</a>

            </form>

        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>