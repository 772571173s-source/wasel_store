<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

include "../includes/navbar.php";

$cart = $conn->query("
    SELECT cart.*, products.name, products.price 
    FROM cart 
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $user_id
");

$total = 0;
?>

<!DOCTYPE html>
<html lang="ar">

<head>
<meta charset="UTF-8">
<title>السلة</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>

body{
    background:#104b66; /* نفس الموقع */
    font-family: system-ui;
}

/* ===== title ===== */
.page-title{
    color:#fff;
    font-weight:800;
}

/* ===== cart card ===== */
.cart-card{
    border-radius:18px;
    overflow:hidden;
    border:none;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* ===== table header ===== */
.table thead{
    background: linear-gradient(135deg,#4e73df,#224abe); /* أزرق */
    color:#fff;
}

/* ===== rows ===== */
.table tbody tr{
    background:#fff;
}

/* ===== badges ===== */
.badge{
    padding:8px 10px;
    border-radius:10px;
}

/* ===== total box ===== */
.total-box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.1);
}

/* ===== buttons ===== */
.btn-success{
    background: linear-gradient(135deg,#1cc88a,#13855c);
    border:none;
    border-radius:12px;
    font-weight:600;
}

.btn-danger{
    border-radius:10px;
}

.btn-outline-dark{
    border-radius:12px;
}

</style>

</head>

<body>

<div class="container mt-5">

<!-- 🔥 Header -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">🛒 سلة المشتريات</h2>

    <a href="../index.php" class="btn btn-outline-light">
        ⬅ الرجوع للمتجر
    </a>

</div>

<!-- 🔥 Cart -->
<div class="card cart-card">

    <div class="card-body p-0">

        <table class="table text-center align-middle mb-0">

            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                    <th>إجراء</th>
                </tr>
            </thead>

            <tbody>

            <?php while($item = $cart->fetch_assoc()):
                $sum = $item['price'] * $item['quantity'];
                $total += $sum;
            ?>

            <tr>

                <td class="fw-bold"><?php echo $item['name']; ?></td>

                <td><?php echo $item['price']; ?> $</td>

                <td>
                    <span class="badge bg-secondary">
                        <?php echo $item['quantity']; ?>
                    </span>
                </td>

                <td class="text-success fw-bold">
                    <?php echo $sum; ?> $
                </td>

                <td>
                    <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('حذف المنتج؟')">
                       حذف
                    </a>
                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- 🔥 Total -->
<div class="total-box mt-4 text-center">

    <h4>
        💰 الإجمالي النهائي:
        <span style="color:#ff7b00; font-weight:800;">
            <?php echo $total; ?> $
        </span>
    </h4>

    <a href="../orders/checkout.php" class="btn btn-success btn-lg mt-3">
        ✔ إتمام الطلب
    </a>

</div>

</div>

<?php include "../includes/footer.php"; ?>

</body>
</html>