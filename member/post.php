<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require ('../database/connectivity.php');
$id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require ('../css/head.php') ?>
    <style>
    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    label {
        font-weight: 500;
        display: block;
        margin-top: 15px;
        margin-bottom: 5px;
        color: #444;
    }

    input[type="text"],
    input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    button[type="submit"] {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
        background-color: #0056b3;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        color: white;
        padding: 8px 14px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .d-flex {
        display: flex;
    }

    .justify-content-end {
        justify-content: flex-end;
    }

    .p-3 {
        padding: 16px;
    }
    </style>
</head>

<body>
    <?php require ('../assets/vendor/masonry/index.php'); ?>
    <div class="container" style="height: 300px; width: 600px;">
        <div class=" d-flex justify-content-end">
            <a href="./dashboard.php">
                <div class="p-3">
                    <button name="back" type="button" class="btn-primary">Dashboard</button>
                </div>
            </a>
        </div>
        <form action="./post.php" method="post" enctype="multipart/form-data" onsubmit="return check()">
            <h1>PET FOOD</h1>

            <label for="price">Add Price</label>
            <input type="text" name="price" id="price" required>

            <label for="image">Upload Image</label>
            <input type="file" name="image" id="image" accept="image/*" required>

            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>

</html>

<?php
if (isset($_POST['submit'])) {
    // server side validation
    if (empty($_POST['price']) || empty($_FILES['image']['name'])) {
        echo 'Please fill all fields...';
    } else {
        $id = $_SESSION['id'];
        $price = $_POST['price'];

        include ('./file.php');

        $sql1 = "SELECT category_id FROM registrations WHERE id = '$id'";
        $result1 = mysqli_query($conn, $sql1);
        $data = mysqli_fetch_assoc($result1);
        $category_id = $data['category_id'];

        $sql = "INSERT INTO uploads (user_id, category_id, price, image) VALUES ('$id', '$category_id', '$price', '$imagePath')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
?>
<script>
alert("Image Uploaded");
window.open('./dashboard.php', '_self');
</script>
<?php
        } else {
            echo 'Error while inserting data';
        }
    }
}
?>