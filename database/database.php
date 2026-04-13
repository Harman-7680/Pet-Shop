<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$conn = new mysqli($servername, $username, $password);
if ($conn) {
    // database creating
    $sql = 'CREATE DATABASE waggy';
    if (mysqli_query($conn, $sql)) {
        echo 'Database created';
        header('Location: ./table.php');
    } else {
        echo 'Failed to create Database';
    }
} else {
    echo 'Connection Failed ... Error while creating Database..';
}