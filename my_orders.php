<?php
session_start();
include "config/db.php";
include "includes/navbar.php";

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$orders = $conn->query("
    SELECT 
        orders.*,
        delivery_men.name AS driver_name
    FROM orders
    LEFT JOIN delivery_men ON orders.delivery_id = delivery_men.id
    WHERE orders.user_id = $user_id
    ORDER BY orders.id DESC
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
<title>طلباتي</title>
<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
<style>

body{
    background:#104b66;
    font-family: system-ui;
}

/* 🔵 الهيدر */
.top-bar{
    background:#4e73df;
    color:#fff;
    padding:14px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:0 0 18px 18px;
}

/* 📦 كارد الطلب */
.order-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:0.3s;
    border-right:5px solid #4e73df;
}

.order-card:hover{
    transform:translateY(-5px);
}

/* 💰 السعر */
.price{
    color:#ff7b00;
    font-weight:800;
    font-size:18px;
}

/* 🟦 حالة */
.badge-status{
    padding:7px 10px;
    border-radius:10px;
    font-size:13px;
}

/* زر */
.btn-view{
    background:#4e73df;
    color:#fff;
    border-radius:12px;
    padding:8px 14px;
}

.btn-view:hover{
    background:#2e59d9;
    color:#fff;
}
</style>
</head>
<body>
<div class="container mt-4">

<div class="row g-3">

<?php while($o = $orders->fetch_assoc()): ?>

<div class="col-lg-6">

    <div class="order-card">

        <div class="d-flex justify-content-between align-items-center mb-2">

            <div class="fw-bold">
                الطلب #<?php echo $o['id']; ?>
            </div>

            <div class="price">
                💰 <?php echo $o['total_price']; ?> $
            </div>

        </div>

        <div class="mb-2">
            <span class="badge bg-primary badge-status">
                <?php echo status_ar($o['status']); ?>
            </span>
        </div>

        <div class="mb-2">
            🚚 السائق: 
            <b>
                <?php echo $o['driver_name'] ?? '❌ لم يتم التعيين'; ?>
            </b>
        </div>

        <div class="text-end mt-3">

            <a href="order_details.php?id=<?php echo $o['id']; ?>" 
               class="btn btn-view">
               👁 عرض التفاصيل
            </a>

        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>