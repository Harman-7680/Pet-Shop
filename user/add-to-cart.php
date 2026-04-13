<?php
session_start();
require '../database/connectivity.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];
$product_id = $_GET['product_id'];

// Check if product already in cart
$check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id) VALUES ('$user_id', '$product_id')");
    header("Location: ./cart.php");
} else {
    ?>
<script>
alert("Product Already added");
window.location.href = '../index.php';
</script>
<?php
}
?>