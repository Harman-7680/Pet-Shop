<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'waggy';

// Create connection
$conn = mysqli_connect($servername, $username, $password);

// Check connection
if (!$conn) {
    die('Connection failed');
}

// Create category table
$sql = 'CREATE TABLE category (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30),
    action INT(5) DEFAULT 0
)';
mysqli_query($conn, $sql);

// Create registrations table
$sql = 'CREATE TABLE registrations (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    category_id INT(5),
    name VARCHAR(30),
    email VARCHAR(30),
    password VARCHAR(255),
    FOREIGN KEY (category_id) REFERENCES category(id)
)';
mysqli_query($conn, $sql);

// Create uploads table
$sql = 'CREATE TABLE uploads (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(5),
    category_id INT(5),
    image VARCHAR(255),
    price VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES registrations(id),
    FOREIGN KEY (category_id) REFERENCES category(id)
)';
mysqli_query($conn, $sql);

// Create cart table
$sql = 'CREATE TABLE cart (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(5),
    product_id INT(5),
    added_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES registrations(id),
    FOREIGN KEY (product_id) REFERENCES uploads(id)
)';
mysqli_query($conn, $sql);

echo 'All tables created successfully.';

mysqli_close($conn);
?>