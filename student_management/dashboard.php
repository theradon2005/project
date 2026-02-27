<?php
session_start();
include("auth/check_auth.php");
include("config/db.php");
include("includes/header.php");

/* =======================
   ดึงข้อมูลสรุป
======================= */

$student_count = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$course_count  = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$enroll_count  = $conn->query("SELECT COUNT(*) as total FROM enrollments")->fetch_assoc()['total'];
$user_count    = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>

<div class="dashboard-header mb-4">
    <h2 class="fw-bold">📊 แดชบอร์ด</h2>
    <p class="text-muted">
        ยินดีต้อนรับ, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>
    </p>
</div>

<hr>

<h5 class="mb-3 fw-semibold">ภาพรวมของระบบ</h5>

<div class="row g-4">

    <!-- นักศึกษา -->
    <div class="col-md-3">
        <a href="api/students/list.php" class="dashboard-card bg-student">
            <div>
                <h6>นักศึกษา</h6>
                <h2><?= $student_count ?></h2>
            </div>
        </a>
    </div>

    <!-- รายวิชา -->
    <div class="col-md-3">
        <a href="api/courses/list.php" class="dashboard-card bg-course">
            <div>
                <h6>รายวิชา</h6>
                <h2><?= $course_count ?></h2>
            </div>
        </a>
    </div>

    <!-- ลงทะเบียน -->
    <div class="col-md-3">
        <a href="api/enrollments/list.php" class="dashboard-card bg-enroll">
            <div>
                <h6>การลงทะเบียน</h6>
                <h2><?= $enroll_count ?></h2>
            </div>
        </a>
    </div>

    <!-- ผู้ใช้งาน (เฉพาะ admin) -->
    <?php if($_SESSION['role'] == 'admin'): ?>
    <div class="col-md-3">
        <a href="api/users/list.php" class="dashboard-card bg-user">
            <div>
                <h6>ผู้ใช้งาน</h6>
                <h2><?= $user_count ?></h2>
            </div>
        </a>
    </div>
    <?php endif; ?>

</div>

<hr class="my-4">

<h5 class="fw-semibold mb-3">เมนูจัดการระบบ</h5>

<div class="row g-3">

    <div class="col-md-4">
        <a href="api/students/list.php" class="btn btn-primary w-100 p-3">
            จัดการนักศึกษา
        </a>
    </div>

    <div class="col-md-4">
        <a href="api/courses/list.php" class="btn btn-success w-100 p-3">
            จัดการรายวิชา
        </a>
    </div>

    <div class="col-md-4">
        <a href="api/enrollments/list.php" class="btn btn-warning w-100 p-3">
            จัดการลงทะเบียนเรียน
        </a>
    </div>

    <?php if($_SESSION['role'] == 'admin'): ?>
    <div class="col-md-4">
        <a href="api/users/list.php" class="btn btn-dark w-100 p-3">
            จัดการผู้ใช้งาน
        </a>
    </div>
    <?php endif; ?>

</div>

<?php include("includes/footer.php"); ?>