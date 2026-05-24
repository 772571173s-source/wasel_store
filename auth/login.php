<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        // التحقق من كلمة المرور
        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../index.php");
            exit();

        } else {
            $error = "❌ كلمة المرور غير صحيحة";
        }

    } else {
        $error = "❌ الحساب غير موجود";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>تسجيل الدخول</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

    <input type="email" name="email" class="form-control mb-2" placeholder="الإيميل" required>

    <input type="password" name="password" class="form-control mb-2" placeholder="كلمة المرور" required>

    <button name="login" class="btn btn-primary w-100">دخول</button>

</form>

<a href="register.php">إنشاء حساب جديد</a>

</body>
</html>