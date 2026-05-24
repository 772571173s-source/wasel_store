<?php
session_start();
include "../config/db.php";

// 🔒 حماية (أدمن فقط)
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// رقم الطلب
$order_id = intval($_GET['order_id'] ?? 0);

if(!$order_id){
    die("❌ رقم الطلب غير موجود");
}

// جلب السائقين
$drivers = $conn->query("SELECT * FROM delivery_men");

// تنفيذ التعيين
if(isset($_POST['assign'])){

    $delivery_id = intval($_POST['delivery_id']);

    if($delivery_id > 0){

        $conn->query("
            UPDATE orders 
            SET delivery_id=$delivery_id,
                status='assigned'
            WHERE id=$order_id
        ");

        echo "<script>
            alert('✔ تم تعيين السائق بنجاح');
            window.location='orders.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعيين سائق</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#f5f7fb);
}

.card-box{
    max-width:520px;
    margin:80px auto;
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.title{
    font-weight:bold;
    text-align:center;
    margin-bottom:20px;
}

.badge-id{
    font-size:14px;
    padding:6px 10px;
}

.btn{
    border-radius:12px;
}
</style>

</head>

<body>

<div class="container">

    <div class="card-box">

        <h3 class="title">🚚 تعيين سائق</h3>

        <div class="text-center mb-3">
            <span class="badge bg-dark badge-id">
                طلب رقم #<?php echo $order_id; ?>
            </span>
        </div>

        <form method="POST">

            <label class="form-label">اختر السائق</label>

            <select name="delivery_id" class="form-control mb-3" required>

                <option value="">-- اختر السائق --</option>

                <?php if($drivers->num_rows > 0): ?>
                    <?php while($d = $drivers->fetch_assoc()): ?>
                        <option value="<?php echo $d['id']; ?>">
                            <?php echo $d['name']; ?> 
                            <?php if(!empty($d['phone'])): ?>
                                (<?php echo $d['phone']; ?>)
                            <?php endif; ?>
                        </option>
                    <?php endwhile; ?>
                <?php else: ?>
                    <option disabled>لا يوجد سائقين</option>
                <?php endif; ?>

            </select>

            <button name="assign" class="btn btn-success w-100">
                ✔ تعيين السائق
            </button>

            <a href="orders.php" class="btn btn-outline-secondary w-100 mt-2">
                ⬅ رجوع للطلبات
            </a>

        </form>

    </div>

</div>

</body>
</html>