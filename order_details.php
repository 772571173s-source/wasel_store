<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$order_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

include "includes/navbar.php";

// جلب الطلب + السائق
$order = $conn->query("
    SELECT orders.*, 
           delivery_men.name AS driver_name,
           delivery_men.phone AS driver_phone
    FROM orders
    LEFT JOIN delivery_men ON orders.delivery_id = delivery_men.id
    WHERE orders.id = $order_id 
    AND orders.user_id = $user_id
")->fetch_assoc();

if(!$order){
    die("❌ الطلب غير موجود");
}

// عناصر الطلب
$items = $conn->query("
    SELECT order_items.*, products.name
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $order_id
");

function status_ar($status){
    return match($status){
        'pending' => '⏳ قيد المعالجة',
        'assigned' => '📦 تم تعيين سائق',
        'on_the_way' => '🚚 في الطريق',
        'delivered' => '✅ تم التوصيل',
        default => 'غير معروف'
    };
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تفاصيل الطلب</title>

<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">

<style>

body{
    background: #104b66;
    font-family: system-ui;
}

/* 🔵 العنوان */
.header{
    background:#fff;
    padding:15px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* 📦 صندوق رئيسي */
.box{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

/* 🔹 كروت المعلومات */
.info-card{
    background:#f8f9fa;
    border-right:4px solid #4e73df;
    padding:14px;
    border-radius:14px;
    margin-bottom:10px;
    transition:0.3s;
}

.info-card:hover{
    transform:translateY(-3px);
}

/* 💰 السعر */
.price{
    color:#ff7b00;
    font-weight:800;
}

/* 🟦 الحالة */
.badge-status{
    padding:7px 10px;
    border-radius:10px;
}

/* 🛒 المنتجات */
.product-item{
    background:#fff;
    padding:12px;
    border-radius:14px;
    margin-bottom:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.04);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* زر */
.btn-back{
    border-radius:12px;
    padding:10px 16px;
}

</style>

</head>

<body>

<div class="container mt-4">

<!-- 🔥 Header -->
<div class="header d-flex justify-content-between align-items-center mb-3">

    <h4 class="m-0">📦 تفاصيل الطلب #<?php echo $order_id; ?></h4>

    

</div>

<div class="box">

<!-- 🔹 معلومات الطلب -->
<div class="row">

    <div class="col-lg-6">

        <div class="info-card">
            💰 <b>الإجمالي:</b> <span class="price"><?php echo $order['total_price']; ?> $</span>
        </div>

        <div class="info-card">
            📌 <b>الحالة:</b> 
            <span class="badge bg-primary badge-status">
                <?php echo status_ar($order['status']); ?>
            </span>
        </div>

        <div class="info-card">
            🚚 <b>السائق:</b> <?php echo $order['driver_name'] ?? 'لم يتم التعيين'; ?>
        </div>

        <?php if(!empty($order['driver_phone'])): ?>
        <div class="info-card">
            📞 <b>رقم السائق:</b> <?php echo $order['driver_phone']; ?>
        </div>
        <?php endif; ?>

    </div>

</div>

<hr>

<!-- 🔥 المنتجات -->
<h5 class="mb-3">🛒 المنتجات</h5>

<?php while($i = $items->fetch_assoc()): ?>

<div class="product-item">

    <div>
        <b><?php echo $i['name']; ?></b><br>
        <small class="text-muted">الكمية: <?php echo $i['quantity']; ?></small>
    </div>

    <div class="price">
        <?php echo $i['price']; ?> $
    </div>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>