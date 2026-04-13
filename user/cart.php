<?php
require('../database/connectivity.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logged_in = false;
$cart_items = [];
$total = 0;

if (isset($_SESSION['id'])) {
    $logged_in = true;
}

if (!$logged_in) {
    echo "<p>Please log in to view your cart.</p>";
    exit;
}

$user_id = $_SESSION['id'];
$cart_query = mysqli_query($conn, "
    SELECT cart.id AS cart_id, registrations.name AS uploader_name, uploads.image, uploads.price
    FROM cart
    JOIN uploads ON cart.product_id = uploads.id
    JOIN registrations ON uploads.user_id = registrations.id
    WHERE cart.user_id = '$user_id'
");

if ($cart_query) {
    while ($item = mysqli_fetch_assoc($cart_query)) {
        $cart_items[] = $item;
        $total += $item['price'];
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <?php require ('../css/head.php') ?>
    <style>
    .cart-container {
        width: 80%;
        margin: auto;
    }

    .cart-item {
        display: flex;
        align-items: center;
        border-bottom: 1px solid #ccc;
        padding: 10px 0;
    }

    .cart-item img {
        height: 80px;
        margin-right: 20px;
    }

    .cart-summary {
        text-align: right;
        margin-top: 20px;
    }
    </style>
</head>

<body>
    <div class="cart-container">
        <?php require ('../assets/vendor/masonry/index.php'); ?>

        <?php
        if (empty($cart_items)) {
            echo "<p>Your cart is empty.</p>";
        } else {
            foreach ($cart_items as $item) {
                echo '<div class="cart-item">';
                echo '<img src="../uploads/' . htmlspecialchars($item['image']) . '" alt="Product">';
                echo '<div>';
                echo '<p><strong>Uploaded by:</strong> ' . htmlspecialchars($item['uploader_name']) . '</p>';
                echo '<p><strong>Price:</strong> ₹' . htmlspecialchars($item['price']) . '</p>';
                echo '</div>';
                echo '</div>';
        }

        echo '<div class="cart-summary">';
            echo '<h3>Total: ₹' . $total . '</h3>';
            echo '</div>';
        }
        ?>
        <a href="./dashboard.php" class="btn btn-danger">IF ANY UPDATION</a>
    </div>
    <?php require ('../layouts/footer.php'); ?>
    <?php require ('../js/footer_links.php') ?>
</body>

</html>