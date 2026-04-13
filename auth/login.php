<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require ('../css/head.php') ?>
    <!-- <title>Waggy Pet Shop - Login</title> -->
    <link rel="stylesheet" href="../css/login.css">
    <script src="../js/login.js"></script>

</head>

<body>
    <header>
        <?php require ('../layouts/header.php'); ?>
    </header>
    <!-- Login Form -->
    <div class="auth-container">
        <div class="auth-header">
            <h2>Login to Your Account</h2>
            <p>Welcome back! Please enter your details</p>
        </div>

        <form id="loginForm" action="../user/login.php" method="post" onsubmit="return check()">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Enter your email" name="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Enter your password" name="password" password>
            </div>

            <button type="submit" class="auth-button" name="submit">Login</button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="../member/register.php">Sign up</a>
        </div>
    </div>

    <!-- Footer -->
    <?php require ('../layouts/footer.php'); ?>
    <?php require ('../js/footer_links.php') ?>
</body>

</html>