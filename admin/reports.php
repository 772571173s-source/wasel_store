<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

$is_root = ($_SESSION['role'] == 'root');

// 🔄 تغيير الحالة (فقط للروت)
if(isset($_POST['update_status']) && $is_root){

    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
}

// 🚚 تعيين سائق (للأدمن + الروت)
if(isset($_POST['assign_driver'])){

    $order_id = intval($_POST['order_id']);
    $driver_id = intval($_POST['driver_id']);

    $conn->query("UPDATE orders SET delivery_id=$driver_id WHERE id=$order_id");
}

// الطلبات
$orders = $conn->query("
    SELECT orders.*, 
           users.name AS customer_name,
           delivery_men.name AS driver_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    LEFT JOIN delivery_men ON orders.delivery_id = delivery_men.id
    ORDER BY orders.id DESC
");

// السائقين
$drivers_list = $conn->query("SELECT * FROM delivery_men");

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
<title>إدارة الطلبات</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background:#f5f7fb;
}

.box{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.btn{
    border-radius:10px;
}

.form-select{
    border-radius:10px;
}

.table th{
    background:#111;
    color:#fff;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="header">

    <h3>📦 إدارة الطلبات</h3>

    <a href="index.php" class="btn btn-outline-dark">
        ⬅ الرجوع للوحة التحكم
    </a>

</div>

<div class="box">

<table class="table table-hover text-center align-middle">

<thead>
<tr>
    <th>#</th>
    <th>العميل</th>
    <th>السائق</th>
    <th>الحالة</th>

    <?php if($is_root): ?>
        <th>تغيير الحالة</th>
    <?php endif; ?>

    <th>تعيين سائق</th>
    <th>تفاصيل</th>
</tr>
</thead>

<tbody>

<?php while($o = $orders->fetch_assoc()): ?>

<tr>

    <td class="fw-bold">#<?php echo $o['id']; ?></td>

    <td><?php echo $o['customer_name']; ?></td>

    <td>
        <?php echo $o['driver_name'] ?? '❌ بدون سائق'; ?>
    </td>

    <td>
        <span class="badge bg-secondary">
            <?php echo status_ar($o['status']); ?>
        </span>
    </td>

    <!-- 🔥 تغيير الحالة (فقط روت) -->
    <?php if($is_root): ?>
    <td>
        <form method="POST">

            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">

            <select name="status" class="form-select form-select-sm mb-2">

                <option value="pending">قيد المعالجة</option>
                <option value="assigned">تم التعيين</option>
                <option value="on_the_way">في الطريق</option>
                <option value="delivered">تم التوصيل</option>

            </select>

            <button name="update_status" class="btn btn-primary btn-sm w-100">
                تحديث
            </button>

        </form>
    </td>
    <?php endif; ?>

    <!-- 🚚 تعيين سائق (للأدمن + الروت) -->
    <td>
        <form method="POST">

            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">

            <select name="driver_id" class="form-select form-select-sm mb-2">

                <?php
                $drivers_list2 = $conn->query("SELECT * FROM delivery_men");
                while($d = $drivers_list2->fetch_assoc()):
                ?>
                    <option value="<?php echo $d['id']; ?>">
                        <?php echo $d['name']; ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <button name="assign_driver" class="btn btn-warning btn-sm w-100">
                تعيين سائق
            </button>

        </form>
    </td>

    <td>
        <a href="order_details.php?id=<?php echo $o['id']; ?>" 
           class="btn btn-info btn-sm">
           عرض
        </a>
    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>