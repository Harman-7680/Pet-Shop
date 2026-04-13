<?php
session_start();

// Redirect to login if user not logged in
if (!isset($_SESSION['id'])) {
    header('Location: ./login.php');
    exit;
}

require ('../database/connectivity.php');

// Get logged-in user ID
$id = $_SESSION['id'];

// Fetch user details
$user_query = "SELECT registrations.name, registrations.email FROM registrations WHERE registrations.id = '$id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Fetch cart items for this user
$cart_items = [];
$total = 0;

$cart_query = "
    SELECT 
        cart.id AS cart_id,
        category.name AS category_name,
        uploads.price
    FROM cart
    JOIN uploads ON cart.product_id = uploads.id
    JOIN category ON uploads.category_id = category.id
    WHERE cart.user_id = '$id'
";

$cart_result = mysqli_query($conn, $cart_query);

if ($cart_result) {
    while ($item = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $item;
        $total += $item['price'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php require ('../css/head.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require ('../assets/vendor/masonry/index.php'); ?>

    <div class="container py-5">

        <!-- Navigation Buttons -->
        <div class="d-flex justify-content-end mb-3">
            <a href="../index.php" class="btn btn-outline-primary me-2">Home</a>
            <a href="../auth/logout.php" class="btn btn-outline-danger">Logout</a>
        </div>

        <h2 class="mb-4 text-center">Welcome User</h2>

        <!-- Display User Info -->
        <?php if ($user): ?>
        <div class="row mb-5">
            <div class="col-md-4 text-center">
                <img src="" alt="Profile Image" class="img-fluid rounded-circle" style="max-width: 200px;">
            </div>
            <div class="col-md-8">
                <table class="table table-striped">
                    <tr>
                        <th>Name:</th>
                        <td><?php echo $user['name']; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo $user['email']; ?></td>
                    </tr>
                    <tr>
                        <th>Delete Profile:</th>
                        <td>
                            <form method="post" action="./delete_user.php"
                                onsubmit="return confirm('Are you sure you want to delete this Account ?');">
                                <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <th>Update Profile:</th>
                        <td>
                            <form method="post" action="./update_user.php">
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Display Cart Items -->
        <?php if (!empty($cart_items)): ?>
        <h4>Your Cart Items</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product (Category)</th>
                    <th>Price</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $item['category_name'] ?></td>
                    <td>₹<?= $item['price'] ?></td>
                    <td>
                        <a href="delete_product_cart.php?id=<?= $item['cart_id'] ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>Your cart is empty.</p>
        <?php endif; ?>

        <?php else: ?>
        <p class="text-danger">User data not found.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php require ('../layouts/footer.php'); ?>
    <?php require ('../js/footer_links.php'); ?>
</body>

</html>