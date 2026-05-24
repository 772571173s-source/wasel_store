<?php
session_start();
include "../config/db.php";
include "../includes/navbar.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   🔥 تنفيذ الطلب
========================= */
$order_created = false;
$order_id = null;

if(isset($_POST['confirm'])){

    $cart = $conn->query("
        SELECT cart.*, products.price 
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id
    ");

    $items = [];
    $total = 0;

    while($row = $cart->fetch_assoc()){
        $items[] = $row;
        $total += $row['price'] * $row['quantity'];
    }

    if(count($items) > 0){

        $conn->query("
            INSERT INTO orders (user_id, total_price)
            VALUES ($user_id, $total)
        ");

        $order_id = $conn->insert_id;

        foreach($items as $item){
            $conn->query("
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (
                    $order_id,
                    {$item['product_id']},
                    {$item['quantity']},
                    {$item['price']}
                )
            ");
        }

        $conn->query("DELETE FROM cart WHERE user_id = $user_id");

        $order_created = true;
    }
}

/* =========================
   🔥 عرض السلة
========================= */
$cart = $conn->query("
    SELECT cart.*, products.name, products.price 
    FROM cart 
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $user_id
");

$total = 0;
$items = [];

while($item = $cart->fetch_assoc()){
    $items[] = $item;
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إتمام الطلب</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>

body{
    background:#104b66;
}

/* 🔵 العنوان */
.header{
    background:#fff;
    padding:15px 20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* 🟦 الصناديق */
.checkout-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* 🟨 الملخص */
.summary{
    background:#f8f9fa;
    border-radius:15px;
    padding:20px;
}

/* 🟠 سعر */
.price{
    color:#ff7b00;
    font-weight:700;
}

/* 🔵 زر رئيسي (نفس الموقع) */
.btn-primary{
    background:#4e73df;
    border:none;
}

.btn-primary:hover{
    background:#2e59d9;
}

/* 🟢 زر تأكيد */
.btn-success{
    background:#1cc88a;
    border:none;
}

.btn-success:hover{
    background:#17a673;
}

/* 🟠 زر ثانوي */
.btn-outline-dark:hover{
    background:#ff7b00;
    color:#fff;
    border-color:#ff7b00;
}

/* المنتجات */
.product-item{
    padding:12px 0;
    border-bottom:1px solid #eee;
}

</style>
</head>

<body>

<div class="container mt-4">

<!-- 🔥 Header -->
<div class="header d-flex justify-content-between align-items-center mb-4">

    <h3 class="m-0">💳 إتمام الطلب</h3>

    <a href="../cart/cart.php" class="btn btn-outline-dark">
        ⬅ الرجوع للسلة
    </a>

</div>

<div class="row g-4">

    <!-- 🛒 المنتجات -->
    <div class="col-lg-8">

        <div class="checkout-box">

            <h5 class="mb-3">🛒 المنتجات</h5>

            <?php foreach($items as $item): ?>

                <div class="product-item d-flex justify-content-between">

                    <div>
                        <strong><?php echo $item['name']; ?></strong><br>
                        <small class="text-muted">
                            الكمية: <?php echo $item['quantity']; ?>
                        </small>
                    </div>

                    <div class="price">
                        <?php echo $item['price'] * $item['quantity']; ?> $
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- 📦 الملخص -->
    <div class="col-lg-4">

        <div class="checkout-box summary">

            <h5 class="mb-3">📦 ملخص الطلب</h5>

            <p>عدد المنتجات: <strong><?php echo count($items); ?></strong></p>

            <hr>

            <h4 class="text-success">
                الإجمالي: <?php echo $total; ?> $
            </h4>

            <?php if(!$order_created): ?>

                <form method="POST">
                    <button name="confirm" class="btn btn-success w-100 mt-3">
                        ✔ تأكيد الطلب
                    </button>
                </form>

            <?php else: ?>

                <div class="alert alert-success text-center mt-3">
                    ✔ تم إنشاء الطلب بنجاح
                </div>

                <a href="../orders/order_details.php?id=<?php echo $order_id; ?>" 
                   class="btn btn-primary w-100 mt-2">
                    📄 عرض الطلب
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

</div>

</body>
</html>