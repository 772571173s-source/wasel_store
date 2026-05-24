<?php
include "../config/db.php";
session_start();

// 🔒 حماية (الأدمن + الروت)
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

$msg = "";

// إضافة موصل
if(isset($_POST['add'])){

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if($name && $phone && $email && $_POST['password']){

        $conn->query("
            INSERT INTO delivery_men (name, phone, email, password)
            VALUES ('$name','$phone','$email','$pass')
        ");

        $msg = "✔ تم إضافة الموصل بنجاح";
    } else {
        $msg = "❌ يرجى تعبئة جميع الحقول";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة موصل</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background:#f5f7fb;
}

.box{
    max-width:450px;
    margin:80px auto;
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.title{
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

input{
    border-radius:10px !important;
    margin-bottom:10px;
}

.btn{
    border-radius:10px;
}

.alert{
    text-align:center;
    border-radius:10px;
}
</style>

</head>

<body>

<div class="container">

<div class="box">

    <h3 class="title">🚚 إضافة موصل جديد</h3>

    <?php if($msg): ?>
        <div class="alert alert-info">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="name" class="form-control" placeholder="👤 الاسم">

        <input type="text" name="phone" class="form-control" placeholder="📞 الهاتف">

        <input type="email" name="email" class="form-control" placeholder="📧 الإيميل">

        <input type="password" name="password" class="form-control" placeholder="🔒 كلمة المرور">

        <button name="add" class="btn btn-success w-100 mt-2">
            ✔ إضافة الموصل
        </button>

        <a href="manage_delivery.php" class="btn btn-outline-dark w-100 mt-2">
            ⬅ الرجوع لإدارة السائقين
        </a>

    </form>

</div>

</div>

</body>
</html>