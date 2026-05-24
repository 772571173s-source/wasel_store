<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = $conn->query("
        SELECT * FROM delivery_men 
        WHERE email='$email'
    ");

    $driver = $q->fetch_assoc();

    if($driver && password_verify($password, $driver['password'])){

        $_SESSION['driver_id'] = $driver['id'];
        $_SESSION['driver_name'] = $driver['name'];

        header("Location: index.php");
        exit();

    }else{
        $error = "❌ بيانات غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل دخول السائق</title>
<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:400px;">

<h3 class="text-center mb-4">🚚 دخول السائق</h3>

<?php if(isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">

    <input type="email" name="email" class="form-control mb-2" placeholder="الإيميل">

    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور">

    <button name="login" class="btn btn-primary w-100">
        دخول
    </button>

</form>

</div>

</body>
</html>