<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">

  <div class="container">

    <a class="navbar-brand fw-bold" href="/wasel_store/index.php">
      🛍️ Wasel Store
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">

      <ul class="navbar-nav ms-auto align-items-center">

        <!-- الرئيسية -->
        <li class="nav-item">
          <a class="nav-link" href="/wasel_store/index.php">الرئيسية</a>
        </li>

        <?php if(isset($_SESSION['user_id'])): ?>

            <!-- الترحيب -->
            <li class="nav-item">
                <span class="nav-link text-light">
                    👋 أهلاً <?php echo $_SESSION['user_name']; ?>
                </span>
            </li>

            <!-- 🧾 طلباتي (هنا الصح) -->
            <?php if($_SESSION['role'] == 'user'): ?>
                <li class="nav-item">
                    <a class="nav-link text-info fw-bold" href="/wasel_store/my_orders.php">
                        🧾 طلباتي
                    </a>
                </li>
            <?php endif; ?>

            <!-- السلة -->
            <li class="nav-item">
                <a class="nav-link position-relative" href="/wasel_store/cart/cart.php">
                    🛒 السلة
                </a>
            </li>

            <!-- لوحة التحكم -->
            <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'root'): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="/wasel_store/admin/index.php">
                        لوحة التحكم
                    </a>
                </li>
            <?php endif; ?>

            <!-- تسجيل خروج -->
            <li class="nav-item">
                <a class="btn btn-danger btn-sm ms-2" href="/wasel_store/auth/logout.php">
                    خروج
                </a>
            </li>

        <?php else: ?>

            <!-- تسجيل دخول -->
            <li class="nav-item">
                <a class="btn btn-outline-light btn-sm ms-2" href="/wasel_store/auth/login.php">
                    تسجيل دخول
                </a>
            </li>

        <?php endif; ?>

      </ul>

    </div>

  </div>
</nav>