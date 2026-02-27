<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: /student_management/auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <meta charset="UTF-8">
    <title>ระบบจัดการข้อมูลนักศึกษาออนไลน์</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Custom Style -->
    <link href="/student_management/assets/style.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            margin: 0;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
        }

        .sidebar h4 {
            font-weight: 600;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1e293b;
            color: #fff;
        }

        .sidebar .active {
            background: #2563eb;
            color: #fff;
        }

        .content-area {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            background: #f8fafc;
            border-top-left-radius: 25px;
        }

        .topbar {
            text-align: right;
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .logout-btn {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="mb-3">🎓 ระบบบริหารจัดการ</h4>
    <hr>

    <a href="/student_management/dashboard.php">หน้าแดชบอร์ด</a>

    <a href="/student_management/api/students/list.php">จัดการนักศึกษา</a>

    <a href="/student_management/api/courses/list.php">จัดการรายวิชา</a>

    <a href="/student_management/api/enrollments/list.php">ลงทะเบียนเรียน</a>

    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
        <a href="/student_management/api/users/list.php">จัดการผู้ใช้งาน</a>
    <?php endif; ?>

    <hr>

    <a href="/student_management/auth/logout.php" class="btn btn-danger btn-sm w-100 logout-btn">
        ออกจากระบบ
    </a>
</div>

<!-- Content Area -->
<div class="content-area">

<div class="topbar">
    ยินดีต้อนรับ, <strong><?= $_SESSION['username'] ?? '' ?></strong>
</div>