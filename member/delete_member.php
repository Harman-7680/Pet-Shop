<?php
include ('../database/connectivity.php');
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: ../index.php');
} else {
    $id = $_SESSION['id'];
    $sql = "DELETE FROM registrations WHERE id = $id";
?>
<script>
<?php
    if (mysqli_query($conn, $sql)) {
        session_destroy();
?>
alert("Account Deleted Successfully");
window.location.href = "../index.php";
<?php
    } else {
        echo 'Error deleting account: ' . mysqli_error($conn);
    }
?>
</script>
<?php
}
?>