<?php
session_start();
include ('../database/connectivity.php');
if (!isset($_SESSION['id'])) {
    header('Location: ../auth/login.php');
} else {
    $id = $_SESSION['id'];
    $sql = "SELECT * FROM registrations WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);
    $array = mysqli_fetch_assoc($result);
    $name = $array['name'];
    $email = $array['email'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/registration.css">
    <script src="../js/registration.js"></script>
    <title>Update Profile</title>
</head>

<body>
    <div class="container">
        <div class="d-flex justify-content-end ">
            <a href="./dashboard.php">
                <button name="profile" type="login" class="btn btn-primary" id="profile">Dashboard</button>
            </a>
        </div>
        <form action="./update_member.php" method="post" onsubmit="return check()">
            <h1>Update Details</h1>

            <label for="email">Update Your Email:</label>
            <input type="email" name="email" id="email" value="<?php echo $email ?>" required>

            <label for="name">Update Your Name:</label>
            <input type="text" name="name" id="name" value="<?php echo $name ?>" required>

            <label for="password">Update Your Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>

</html>
<?php
    if (isset($_POST['submit'])) {
        // here i did server side validation
        if (empty($_POST['email']) || empty($_POST['name']) || empty($_POST['password'])) {
?>
<script>
alert('Please fill all fields');
window.open('./update_member.php', '_self');
</script>
<?php
        } else {
            $email = $_POST['email'];
            $name = $_POST['name'];
            $password = $_POST['password'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE registrations SET email = '$email', name = '$name', password = '$hashed_password' WHERE id = '$id'";
            if (mysqli_query($conn, $sql)) {
?>
<script>
alert("Data Updated");
window.location.href = "./dashboard.php";
</script>
<?php
            } else {
?>
<script>
alert("Error");
window.location.href = "./dashboard.php";
</script>
<?php
            }
        }
    }
}

?>