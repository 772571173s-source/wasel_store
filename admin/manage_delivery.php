<?php
session_start();
include "../config/db.php";

// 🔒 حماية
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// جلب السائقين
$drivers = $conn->query("SELECT * FROM delivery_men ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إدارة السائقين</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#f8f9fb);
}

/* صندوق */
.box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

/* عنوان */
.page-title{
    font-weight:bold;
}

/* أزرار */
.btn{
    border-radius:10px;
}

/* الجدول */
.table th{
    background:#f1f3f6;
    font-size:14px;
}

/* صف hover */
.table tbody tr:hover{
    background:#f9fbff;
    transition:0.2s;
}

/* badge */
.badge{
    padding:7px 12px;
    border-radius:10px;
    font-size:13px;
}

/* أيقونة */
.icon{
    font-size:18px;
}
</style>
</head>

<body>

<div class="container mt-5">

    <!-- 🔥 الهيدر -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="page-title">🚚 إدارة السائقين</h3>

        <div>
            <a href="index.php" class="btn btn-outline-dark me-2">
                ⬅ الرجوع للوحة التحكم
            </a>

            <a href="add_delivery.php" class="btn btn-success">
                ➕ إضافة سائق
            </a>
        </div>

    </div>

    <div class="box">

        <div class="table-responsive">

        <table class="table table-hover text-center align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>👤 الاسم</th>
                    <th>📞 الهاتف</th>
                    <th>📧 الإيميل</th>
                    <th>📦 الطلبات</th>
                    <th>⚙️ إجراء</th>
                </tr>
            </thead>

            <tbody>

            <?php while($d = $drivers->fetch_assoc()): ?>

            <?php
            $count = $conn->query("
                SELECT COUNT(*) as total 
                FROM orders 
                WHERE delivery_id=".$d['id']
            )->fetch_assoc()['total'];
            ?>

            <tr>

                <td class="fw-bold">#<?php echo $d['id']; ?></td>

                <td><?php echo $d['name']; ?></td>

                <td><?php echo $d['phone']; ?></td>

                <td><?php echo $d['email']; ?></td>

                <td>
                    <span class="badge bg-primary">
                        <?php echo $count; ?> طلب
                    </span>
                </td>

                <td>

                    <a href="delete_delivery.php?id=<?php echo $d['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('هل أنت متأكد من حذف السائق؟')">
                       🗑 حذف
                    </a>

                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

        </div>

    </div>

</div>

</body>
</html>