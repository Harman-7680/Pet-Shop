<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require ('../css/head.php') ?>
    <link rel="stylesheet" href="../css/register.css">
    <script src="../js/registration.js"></script>
</head>

<body>
    <!-- Header -->
    <header>
        <?php require ('../layouts/header.php'); ?>
    </header>
    <!-- Register Form -->
    <div class="auth-container">
        <div class="auth-header">
            <h2>Create an Account</h2>
            <p>Join Waggy Pet Shop today</p>
        </div>

        <form id="registerForm" action="./register.php" method="post" onsubmit="return check()">
            <div class="form-row">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="name" placeholder="Enter first name" name="name">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Enter your email" name="email">
            </div>

            <div class="form-group">
                <label for="category">Select Category</label>
                <select id="category" name="category">
                    <option value="" disabled selected>Choose a category</option>
                    <option value="2">Pet Seller</option>
                    <option value="3">Pet Food Provider</option>
                    <option value="4">Pet Accessories</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Create a password" name="password">
            </div>

            <button type="submit" id="registerBtn" class="auth-button" name="submit">Register</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="../auth/login.php">Sign in</a>
        </div>
    </div>

    <!-- Footer -->
    <?php require ('../layouts/footer.php'); ?>
    <?php require ('../js/footer_links.php') ?>
</body>

</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['password']) ||
        empty($_POST['category'])
    ) {
        echo "<script>alert('Please fill all fields'); window.history.back();</script>";
        exit();
    }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $category_id = $_POST['category'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    require ('../database/connectivity.php');

    $sql = "INSERT INTO registrations (name, email, password, category_id) 
            VALUES ('$name', '$email', '$hashed_password', '$category_id')";

    if ($conn->query($sql) === TRUE) {
        // Send email
        require '../assets/vendor/php mailer/PHPMailer.php';
        require '../assets/vendor/php mailer/SMTP.php';
        require '../assets/vendor/php mailer/Exception.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jaggi4414@gmail.com';
        $mail->Password = 'irdqnclwsshxmljt';  // Use app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('jaggi4414@gmail.com', 'Waggy Pet Shop');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Waggy Pet Shop!';
        $mail->Body = "Hi $name,<br>Thanks for registering at <b>Waggy Pet Shop</b>!";

        if ($mail->send()) {
            echo "<script>alert('Registration successful! Email sent.'); window.location.href = '../index.php';</script>";
        } else {
            echo "<script>alert('Registered, but email not sent.'); window.location.href = '../index.php';</script>";
        }
        exit();
    } else {
        echo "<script>alert('Error: " . addslashes($conn->error) . "'); window.history.back();</script>";
        exit();
    }

    $conn->close();
}
?>