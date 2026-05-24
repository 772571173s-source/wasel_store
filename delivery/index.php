<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['driver_id'])){
    die("❌ غير مصرح");
}

$driver_id = $_SESSION['driver_id'];

$orders = $conn->query("
    SELECT orders.*, users.name AS customer_name
    FROM orders
    JOIN users ON users.id = orders.user_id
    WHERE orders.delivery_id = $driver_id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>🚚 لوحة السائق</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#f5f7fb);
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.badge{
    padding:6px 10px;
    border-radius:10px;
}

.btn-action{
    width:100%;
    margin-bottom:5px;
    border-radius:10px;
}

.title{
    font-weight:bold;
    margin-bottom:20px;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">🚚 لوحة السائق</h2>

<div class="card-box">

<table class="table table-hover text-center align-middle">

<thead class="table-dark">
<tr>
    <th>#</th>
    <th>العميل</th>
    <th>الحالة</th>
    <th>الإجراءات</th>
</tr>
</thead>

<tbody>

<?php while($o = $orders->fetch_assoc()): ?>

<tr id="row-<?php echo $o['id']; ?>">

    <td>#<?php echo $o['id']; ?></td>

    <td><?php echo $o['customer_name']; ?></td>

    <td id="status-<?php echo $o['id']; ?>">

        <?php
        if($o['status'] == 'pending'){
            echo '<span class="badge bg-warning text-dark">قيد المعالجة</span>';
        }elseif($o['status'] == 'assigned'){
            echo '<span class="badge bg-secondary">تم الاستلام</span>';
        }elseif($o['status'] == 'on_the_way'){
            echo '<span class="badge bg-primary">في الطريق 🚚</span>';
        }elseif($o['status'] == 'delivered'){
            echo '<span class="badge bg-success">تم التوصيل ✅</span>';
        }
        ?>

    </td>

    <td>

        <button class="btn btn-secondary btn-action"
            onclick="updateStatus(<?php echo $o['id']; ?>,'assigned')">
            📦 استلام
        </button>

        <button class="btn btn-primary btn-action"
            onclick="updateStatus(<?php echo $o['id']; ?>,'on_the_way')">
            🚚 في الطريق
        </button>

        <button class="btn btn-success btn-action"
            onclick="updateStatus(<?php echo $o['id']; ?>,'delivered')">
            ✅ تم التوصيل
        </button>

    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

<script>
function updateStatus(order_id, status){

    fetch("update_status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "order_id=" + order_id + "&status=" + status
    })
    .then(res => res.text())
    .then(data => {

        if(data.trim() === "OK"){

            let statusBox = document.getElementById("status-" + order_id);

            let text = "";

            if(status === "assigned"){
                text = '<span class="badge bg-secondary">تم الاستلام</span>';
            }else if(status === "on_the_way"){
                text = '<span class="badge bg-primary">في الطريق 🚚</span>';
            }else if(status === "delivered"){
                text = '<span class="badge bg-success">تم التوصيل ✅</span>';
            }

            statusBox.innerHTML = text;

        }else{
            alert("❌ خطأ");
        }

    });

}
</script>

</body>
</html>