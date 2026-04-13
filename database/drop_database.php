<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'waggy';
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn) {
    // database deleting
    $sql = 'DROP DATABASE waggy';
    if (mysqli_query($conn, $sql)) {
        echo 'Database deleted';
    } else {
        echo 'Failed to delete Database';
    }
} else {
    echo 'Connection Failed ... Error while deleting Database..';
}