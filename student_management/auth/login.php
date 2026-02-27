<?php 
session_start();
include("../config/db.php");

$error = "";

if (!empty($_SESSION['user_id'])) {
    header("Location: /student_management/dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    } else {

        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                header("Location: /student_management/dashboard.php");
                exit();

            } else {
                $error = "รหัสผ่านไม่ถูกต้อง";
            }

        } else {
            $error = "ไม่พบชื่อผู้ใช้งาน";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3a8a, #0f172a);
}

/* หัวข้อระบบ */
.system-title{
    font-size:38px;
    font-weight:700;
    margin-bottom:35px;
    letter-spacing:1px;
    color:#ffffff;
    text-align:center;
}

/* กล่อง login */
.auth-card{
    background:#ffffff;
    padding:40px;
    width:400px;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
}

/* หัวข้อย่อย */
.auth-title{
    text-align:center;
    margin-bottom:20px;
    font-size:18px;
    font-weight:600;
}

/* input */
input{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

input:focus{
    border-color:#1e3a8a;
    outline:none;
}

/* ปุ่ม */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#1e3a8a;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#162d6b;
}

/* alert */
.alert{
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    font-size:14px;
}

.alert-danger{
    background:#f8d7da;
    color:#842029;
}

.alert-success{
    background:#d1e7dd;
    color:#0f5132;
}

.auth-footer{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.auth-footer a{
    color:#1e3a8a;
    font-weight:600;
    text-decoration:none;
}

.auth-footer a:hover{
    text-decoration:underline;
}
</style>

</head>
<body>

<h1 class="system-title">ระบบบริหารจัดการนักศึกษา</h1>

<div class="auth-card">

    <div class="auth-title">เข้าสู่ระบบ</div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit">เข้าใช้งาน</button>
    </form>

    <div class="auth-footer">
        ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
    </div>

</div>

</body>
</html>