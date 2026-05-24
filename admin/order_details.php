<?php
session_start();
include "../config/db.php";

$id = $_GET['id'];

// جلب المنتجات داخل الطلب
$items = $conn->query("
    SELECT order_items.*, products.name 
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $id
");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الطلب</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>📄 تفاصيل الطلب #<?php echo $id; ?></h2>

<table class="table table-bordered mt-4">

<tr>
    <th>المنتج</th>
    <th>السعر</th>
    <th>الكمية</th>
</tr>

<?php while($i = $items->fetch_assoc()): ?>

<tr>
    <td><?php echo $i['name']; ?></td>
    <td><?php echo $i['price']; ?></td>
    <td><?php echo $i['quantity']; ?></td>
</tr>

<?php endwhile; ?>

</table>

<a href="reports.php" class="btn btn-secondary">رجوع</a>

</body>
</html>