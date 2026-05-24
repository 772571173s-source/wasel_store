<?php
session_start();
include "../config/db.php";

// حماية
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// جلب المنتجات
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>

    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

    <style>
        body{
            background:#f5f7fb;
        }

        .box{
            background:#fff;
            border-radius:15px;
            padding:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.05);
        }

        .product-img{
            border-radius:10px;
            object-fit:cover;
        }

        .table th{
            background:#f8f9fa;
        }

        .btn{
            border-radius:10px;
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <!-- 🔥 العنوان -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>📦 إدارة المنتجات</h2>

        <a href="index.php" class="btn btn-outline-dark">
            ⬅ لوحة التحكم
        </a>

    </div>

    <div class="box">

        <table class="table table-hover text-center align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>الصورة</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>إجراء</th>
                </tr>
            </thead>

            <tbody>

            <?php while($p = $products->fetch_assoc()): ?>

                <?php
                // أول صورة
                $img = $conn->query("
                    SELECT image FROM product_images 
                    WHERE product_id=".$p['id']." 
                    LIMIT 1
                ")->fetch_assoc();
                ?>

                <tr>

                    <td><?php echo $p['id']; ?></td>

                    <td>
                        <img src="../assets/images/<?php echo $img['image'] ?? 'default.png'; ?>" 
                             width="70" height="70"
                             class="product-img">
                    </td>

                    <td class="fw-bold">
                        <?php echo $p['name']; ?>
                    </td>

                    <td class="text-success fw-bold">
                        <?php echo $p['price']; ?> $
                    </td>

                    <td>

                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" 
                           class="btn btn-warning btn-sm">
                           تعديل
                        </a>

                        <a href="delete_product.php?id=<?php echo $p['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('هل أنت متأكد من الحذف؟')">
                           حذف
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