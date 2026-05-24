<?php
session_start();
include "../config/db.php";

// عند إرسال الفورم
if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // التحقق إذا الإيميل موجود
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        $error = "❌ الإيميل مستخدم مسبقاً";
    } else {

        $conn->query("INSERT INTO users (name,email,password,role)
        VALUES ('$name','$email','$password','user')");

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>إنشاء حساب جديد</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

    <input type="text" name="name" class="form-control mb-2" placeholder="الاسم" required>

    <input type="email" name="email" class="form-control mb-2" placeholder="الإيميل" required>

    <input type="password" name="password" class="form-control mb-2" placeholder="كلمة المرور" required>

    <button name="register" class="btn btn-success w-100">تسجيل</button>

</form>

<a href="login.php">لديك حساب؟ تسجيل الدخول</a>

</body>
</html>