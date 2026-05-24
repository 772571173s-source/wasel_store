<?php
include "config/db.php";
include "includes/header.php";
include "includes/navbar.php";

$id = intval($_GET['id']);

// جلب المنتج
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if(!$product){
    die("❌ المنتج غير موجود");
}

// جلب الصور
$images = $conn->query("SELECT * FROM product_images WHERE product_id=$id");
?>

<style>
body{
    background: #104b66; /* نفس الصفحة الرئيسية */
    font-family: system-ui;
}

/* ===== container box ===== */
.product-box{
    background:#fff;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
    padding:20px;
}

/* ===== slider ===== */
#productSlider{
    border-radius:18px;
    overflow:hidden;
}

#productSlider img{
    height:420px;
    object-fit:cover;
}

/* ===== title ===== */
.product-title{
    font-weight:800;
    margin-bottom:15px;
}

/* ===== price ===== */
.price{
    font-size:22px;
    font-weight:700;
    color:#ff7b00;
}

/* ===== buttons (نفس الرئيسية) ===== */
.btn-primary{
    background: linear-gradient(135deg,#4e73df,#224abe);
    border: none;
    border-radius:12px;
    font-weight:600;
}

.btn-primary:hover{
    opacity:0.9;
}

.btn-success{
    border-radius:12px;
    font-weight:600;
}

.btn-outline-dark{
    border-radius:12px;
}
</style>

<div class="container mt-5">

    <div class="row g-5 align-items-center">

        <!-- 🔥 الصور -->
        <div class="col-lg-6">

            <div id="productSlider" class="carousel slide shadow-lg" data-bs-ride="carousel">

                <div class="carousel-inner">

                    <?php 
                    $first = true;
                    while($img = $images->fetch_assoc()):
                    ?>

                        <div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">

                            <img src="assets/images/<?php echo $img['image']; ?>" 
                                 class="d-block w-100">

                        </div>

                    <?php endwhile; ?>

                </div>

                <button class="carousel-control-prev" data-bs-target="#productSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" data-bs-target="#productSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>

        </div>

        <!-- 🔥 التفاصيل -->
        <div class="col-lg-6">

            <div class="product-box">

                <h2 class="product-title">
                    <?php echo $product['name']; ?>
                </h2>

                <p class="text-muted mb-4">
                    <?php echo $product['description']; ?>
                </p>

                <div class="price mb-4">
                    💰 <?php echo $product['price']; ?> $
                </div>

                <div class="d-grid gap-2">

                    <a class="btn btn-primary" href="cart/add_to_cart.php?id=<?php echo $product['id']; ?>" 
                       class="btn btn-success btn-lg">
                       🛒 إضافة للسلة
                    </a>

                    <a class="btn btn-primary" href="index.php" class="btn btn-outline-dark">
                        ⬅ الرجوع للمتجر
                    </a>

                </div>

                <hr>

                <ul  class="text-muted">
                    <li>✔ توصيل سريع</li>
                    <li>✔ ضمان جودة</li>
                    <li>✔ دعم فني</li>
                </ul>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>