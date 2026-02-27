<?php
session_start();
include("../config/db.php");

// ถ้าล็อกอินอยู่แล้ว ห้ามกลับมาหน้านี้
if(isset($_SESSION['user_id'])){
    header("Location: ../dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "กรุณากรอกข้อมูลให้ครบ";
    } elseif ($password !== $confirm) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } else {

        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username=?");
        mysqli_stmt_bind_param($check,"s",$username);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check) > 0){
            $error = "ชื่อผู้ใช้นี้มีอยู่แล้ว";
        }else{
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn,"INSERT INTO users(username,password) VALUES(?,?)");
            mysqli_stmt_bind_param($stmt,"ss",$username,$hash);

            if(mysqli_stmt_execute($stmt)){
                header("Location: login.php");
                exit();
            }else{
                $error = "สมัครไม่สำเร็จ";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
    font-family: Arial, sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
}
.card{
    width:380px;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
h2{text-align:center;margin-bottom:20px;}
input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#4e73df;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}
button:hover{background:#2e59d9;}
.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
.link{
    text-align:center;
    margin-top:10px;
}
</style>
</head>
<body>

<div class="card">
<h2>สมัครสมาชิก</h2>

<?php if($error!=""): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input type="text" name="username" placeholder="ชื่อผู้ใช้">
<input type="password" name="password" placeholder="รหัสผ่าน">
<input type="password" name="confirm_password" placeholder="ยืนยันรหัสผ่าน">
<button type="submit">สมัครสมาชิก</button>
</form>

<div class="link">
<a href="login.php">มีบัญชีอยู่แล้ว? เข้าสู่ระบบ</a>
</div>

</div>

</body>
</html>