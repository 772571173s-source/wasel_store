<?php
session_start();
include "../config/db.php";

// فقط root
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

// إضافة مدير
if(isset($_POST['add'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("
        INSERT INTO users (name, email, password, role)
        VALUES ('$name','$email','$pass','admin')
    ");

    echo "<div class='alert alert-success text-center'>✔ تم إضافة المدير بنجاح</div>";
}

// جلب المدراء
$admins = $conn->query("SELECT * FROM users WHERE role='admin'");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المدراء</title>

    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

    <style>
        body{
            background:#f5f7fb;
        }

        .box{
            background:#fff;
            padding:20px;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,0.05);
        }

        .table th{
            background:#f8f9fa;
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <!-- 🔥 العنوان -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>👑 إدارة المدراء</h2>

        <a href="index.php" class="btn btn-outline-dark">
            ⬅ الرجوع للوحة التحكم
        </a>

    </div>

    <div class="row g-4">

        <!-- 🔥 إضافة مدير -->
        <div class="col-lg-4">

            <div class="box">

                <h5 class="mb-3">➕ إضافة مدير جديد</h5>

                <form method="POST">

                    <input type="text" name="name" class="form-control mb-2" placeholder="الاسم" required>

                    <input type="email" name="email" class="form-control mb-2" placeholder="الإيميل" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور" required>

                    <button name="add" class="btn btn-success w-100">
                        إضافة
                    </button>

                </form>

            </div>

        </div>

        <!-- 🔥 عرض المدراء -->
        <div class="col-lg-8">

            <div class="box">

                <h5 class="mb-3">📋 قائمة المدراء</h5>

                <table class="table table-hover text-center align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>الإيميل</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while($a = $admins->fetch_assoc()): ?>

                        <tr>

                            <td><?php echo $a['id']; ?></td>
                            <td><?php echo $a['name']; ?></td>
                            <td><?php echo $a['email']; ?></td>

                            <td>
                                <a href="delete_admin.php?id=<?php echo $a['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('حذف المدير؟')">
                                   حذف
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>