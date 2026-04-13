<?php
include ('../database/connectivity.php');
session_start();

if (!isset($_SESSION['id'])) {
    header('location: ../index.php');
    exit();
}
    $id = $_SESSION['id'];
    $post_id = $_POST['id'];

    $sql = "DELETE FROM uploads WHERE id = '$post_id' AND user_id = '$id'";
    if (mysqli_query($conn, $sql)) {
        $imagePath = "../uploads/$imageName";
        if (file_exists($imagePath)) unlink($imagePath);
    }

header("Location: ./dashboard.php");
exit();
?>