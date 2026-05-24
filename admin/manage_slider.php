<?php
session_start();
include "../config/db.php";

// حماية
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// جلب السلايدر
$sliders = $conn->query("SELECT * FROM sliders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة السلايدر</title>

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

        .slider-card{
            border-radius:15px;
            overflow:hidden;
            transition:0.3s;
        }

        .slider-card:hover{
            transform: translateY(-5px);
        }

        .slider-img{
            height:200px;
            object-fit:cover;
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <!-- 🔥 العنوان -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>🖼️ إدارة السلايدر</h3>

        <div>
            <a href="add_slider.php" class="btn btn-success">
                ➕ إضافة صورة
            </a>

            <a href="index.php" class="btn btn-outline-dark">
                ⬅ لوحة التحكم
            </a>
        </div>

    </div>

    <div class="box">

        <div class="row g-4">

            <?php while($s = $sliders->fetch_assoc()): ?>

                <div class="col-md-4">

                    <div class="card slider-card shadow-sm border-0">

                        <img src="../assets/images/<?php echo $s['image']; ?>" 
                             class="card-img-top slider-img">

                        <div class="card-body text-center">

                            <h6 class="mb-3">
                                <?php echo $s['title'] ?: 'بدون عنوان'; ?>
                            </h6>

                            <a href="delete_slider.php?id=<?php echo $s['id']; ?>" 
                               class="btn btn-danger btn-sm w-100"
                               onclick="return confirm('هل تريد حذف الصورة؟')">
                               🗑 حذف
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    </div>

</div>

</body>
</html>