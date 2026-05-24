<?php
session_start();
include "../config/db.php";

// 🔒 حماية
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// 📊 إحصائيات
$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// 💰 أرباح (للروت فقط)
$sales = 0;

if($_SESSION['role'] == 'root'){
    $sales = $conn->query("
        SELECT SUM(total_price) as total 
        FROM orders 
        WHERE status='delivered'
    ")->fetch_assoc()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background:#104b66;
    font-family: system-ui;
}

/* 🔥 عنوان */
.header{
    background:#fff;
    padding:15px 20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* 🔥 كروت الإحصائيات */
.stat-card{
    border:none;
    border-radius:18px;
    padding:20px;
    color:#fff;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.stat-card:hover{
    transform:translateY(-6px);
}

/* ألوان */
.blue{background:linear-gradient(135deg,#4e73df,#224abe);}
.green{background:linear-gradient(135deg,#1cc88a,#13855c);}
.orange{background:linear-gradient(135deg,#f6c23e,#e0a800);}
.dark{background:linear-gradient(135deg,#343a40,#1d2124);}

/* أيقونة */
.icon{
    font-size:28px;
    opacity:0.9;
}

/* أزرار */
.action-btn{
    border-radius:14px;
    padding:14px;
    font-weight:600;
    transition:0.3s;
}

.action-btn:hover{
    transform:scale(1.03);
}

/* قسم الأدوات */
.tools{
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}
</style>

</head>

<body>

<div class="container mt-4">

<!-- 🔥 Header -->
<div class="header d-flex justify-content-between align-items-center mb-4">

    <h3 class="m-0">⚙️ لوحة التحكم</h3>

    <a href="../index.php" class="btn btn-outline-dark btn-sm">
        ⬅ الرجوع للموقع
    </a>

</div>

<!-- 🔥 الإحصائيات -->
<div class="row g-3">

    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="icon">👤</div>
            <h3><?php echo $users; ?></h3>
            <small>المستخدمين</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card green">
            <div class="icon">📦</div>
            <h3><?php echo $products; ?></h3>
            <small>المنتجات</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="icon">🧾</div>
            <h3><?php echo $orders; ?></h3>
            <small>الطلبات</small>
        </div>
    </div>

    <!-- 💰 الدخل (للروت فقط) -->
    <?php if($_SESSION['role'] == 'root'): ?>
    <div class="col-md-3">
        <div class="stat-card dark">
            <div class="icon">💰</div>
            <h3><?php echo $sales; ?>$</h3>
            <small>الدخل</small>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- 🔥 الأدوات -->
<div class="tools mt-5">

<h5 class="mb-3">🧰 أدوات الإدارة</h5>

<div class="row g-3">

    <div class="col-md-4">
        <a href="add_product.php" class="btn btn-success w-100 action-btn">
            ➕ إضافة منتج
        </a>
    </div>

    <div class="col-md-4">
        <a href="manage_products.php" class="btn btn-primary w-100 action-btn">
            📦 إدارة المنتجات
        </a>
    </div>

    <div class="col-md-4">
        <a href="reports.php" class="btn btn-warning w-100 action-btn">
            📊 الطلبات
        </a>
    </div>

    <!-- 🚚 السائقين (للأدمن + الروت) -->
    <div class="col-md-4">
        <a href="manage_delivery.php" class="btn btn-info w-100 action-btn">
            🚚 إدارة السائقين
        </a>
    </div>

    <?php if($_SESSION['role'] == 'root'): ?>

    <div class="col-md-4">
        <a href="manage_admins.php" class="btn btn-danger w-100 action-btn">
            👑 إدارة المدراء
        </a>
    </div>

    <div class="col-md-4">
        <a href="logs.php" class="btn btn-dark w-100 action-btn">
            📜 سجل العمليات
        </a>
    </div>

    <div class="col-md-4">
        <a href="manage_slider.php" class="btn btn-secondary w-100 action-btn">
            🖼️ السلايدر
        </a>
    </div>

    <?php endif; ?>

</div>

</div>

</div>

</body>
</html>