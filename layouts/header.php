<?php
$logged_in = isset($_SESSION['id']);
$cart_count = 0;
$cart_items = [];
$total = 0;

if ($logged_in) {
    $id = $_SESSION['id'];

    // Get user data
    $user_query = mysqli_query($conn, "SELECT * FROM registrations WHERE id = '$id'");
    $user = mysqli_fetch_assoc($user_query);
    $cat_id = $user['category_id'];

    // Get cart count
    $cart_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart WHERE user_id = '$id'");
    $cart_count = mysqli_fetch_assoc($cart_result)['count'];

    // Get cart items
    $cart_query = mysqli_query($conn, "
        SELECT cart.id as cart_id, registrations.name as uploader_name, uploads.price
        FROM cart
        JOIN uploads ON cart.product_id = uploads.id
        JOIN registrations ON uploads.user_id = registrations.id
        WHERE cart.user_id = '$id'
    ");

    while ($item = mysqli_fetch_assoc($cart_query)) {
        $cart_items[] = $item;
        $total += $item['price'];
    }
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header>
    <div class="container py-2">
        <div class="row py-4 pb-0 pb-sm-4 align-items-center">
            <div class="col-sm-4 col-lg-3 text-center text-sm-start">
                <a href="/waggy/index.php">
                    <img src="/waggy/images/logo.png" alt="logo" class="img-fluid">
                </a>
            </div>

            <div class="col-sm-8 col-lg-9 d-flex justify-content-end align-items-center gap-4">
                <?php if ($logged_in): ?>
                <div class="d-none d-xl-block text-end">
                    <span class="fs-6 secondary-font text-muted">Email</span>
                    <h5 class="mb-0"><?= $user['email'] ?></h5>
                </div>
                <?php endif; ?>

                <ul class="list-unstyled d-flex align-items-center gap-2 mb-0">
                    <?php if ($currentPage === 'index.php'): ?>
                    <?php if ($logged_in): ?>
                    <li>
                        <a href="<?= $cat_id == 1 ? './user/dashboard.php' : './member/dashboard.php' ?>"
                            class="btn btn-sm btn-outline-danger d-flex align-items-center">
                            <iconify-icon icon="ic:round-logout" class="me-1 fs-5"></iconify-icon> Profile
                        </a>
                    </li>
                    <li>
                        <a href="./auth/logout.php" class="btn btn-sm btn-outline-danger d-flex align-items-center">
                            <iconify-icon icon="ic:round-logout" class="me-1 fs-5"></iconify-icon> Logout
                        </a>
                    </li>
                    <?php else: ?>
                    <li>
                        <a href="#" class="btn btn-sm btn-outline-danger d-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#userRoleModal">
                            <iconify-icon icon="healthicons:person" class="me-1 fs-5"></iconify-icon> Register
                        </a>
                    </li>
                    <li>
                        <a href="/waggy/auth/login.php"
                            class="btn btn-sm btn-outline-danger d-flex align-items-center">
                            <iconify-icon icon="healthicons:person" class="me-1 fs-5"></iconify-icon> Login
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <hr class="m-0">
</header>