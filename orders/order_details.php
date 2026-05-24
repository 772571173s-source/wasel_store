<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id'])){
    die("❌ سجل دخول أولاً");
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// جلب الطلب + التأكد أنه للعميل
$order = $conn->query("
    SELECT * FROM orders 
    WHERE id=$order_id AND user_id=$user_id
")->fetch_assoc();

if(!$order){
    die("❌ الطلب غير موجود");
}

// جلب السائق إذا موجود
$driver = null;

if($order['delivery_id']){
    $driver = $conn->query("
        SELECT * FROM delivery_men 
        WHERE id=".$order['delivery_id']
    )->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تفاصيل الطلب</title>
<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>

<body class="container mt-5">

<h2>📦 تفاصيل الطلب #<?php echo $order_id; ?></h2>

<div class="card p-4 shadow-sm mt-4">

    <p><b>💰 الإجمالي:</b> <?php echo $order['total_price']; ?> $</p>

    <p>
        <b>📦 الحالة:</b>
        <?php echo $order['delivery_status']; ?>
    </p>

    <hr>

    <!-- 🚚 السائق -->
    <?php if($driver): ?>

        <h4>🚚 معلومات التوصيل</h4>

        <p>👤 الاسم: <?php echo $driver['name']; ?></p>
        <p>📞 الهاتف: <?php echo $driver['phone']; ?></p>

        <a href="tel:<?php echo $driver['phone']; ?>" class="btn btn-success">
            📞 اتصال بالسائق
        </a>

    <?php else: ?>

        <div class="alert alert-warning">
            ⏳ لم يتم تعيين سائق بعد
        </div>

    <?php endif; ?>

</div>

</body>
</html>