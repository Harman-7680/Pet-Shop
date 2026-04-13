<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'waggy';
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn) {
    // data inserting
    $sql = "INSERT INTO category (name) VALUES ('NORMAL USER')";
    $sql1 = "INSERT INTO category (name) VALUES ('PET SELL')";
    $sql2 = "INSERT INTO category (name) VALUES ('PET FOOD')";
    $sql3 = "INSERT INTO category (name) VALUES ('PET CLOTH')";
    if (mysqli_query($conn, $sql) && mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2) && mysqli_query($conn, $sql3)) {
        echo 'data inserted';
    } else {
        echo 'data not inserted';
    }
} else {
    echo 'Error';
}
?>