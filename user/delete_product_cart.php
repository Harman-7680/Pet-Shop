<?php
include ('../database/connectivity.php');
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: ../auth/login.php');
} else {
    $id = $_SESSION['id'];
    $product_id =  $_GET['id'];
    $sql = "DELETE FROM cart WHERE id = $product_id";
?>
<script>
<?php
    if (mysqli_query($conn, $sql)) {
?>
alert("Product deleted Successfully");
window.location.href = "./dashboard.php";
<?php
    } else {
        echo 'Error deleting product: ' . mysqli_error($conn);
    }
?>
</script>
<?php
}
?>
?>