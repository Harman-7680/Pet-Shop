<?php
if (isset($_POST['submit'])) {
    // server side validation
    if (empty($_POST['email']) || empty($_POST['password'])) {
?>
<script>
alert("Please fill all fields");
window.location.href = "../layouts/5th_section.php";
</script>
<?php
    } else {
        require('../database/connectivity.php');

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Fetching category_id, password, and id for verification
        $sql = "SELECT category_id, password, id FROM registrations WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $result1 = mysqli_fetch_assoc($result);
            $category_id = $result1['category_id'];

            if ($category_id == 1) {
                if (password_verify($password, $result1['password'])) {
                    session_start();
                    $_SESSION['id'] = $result1['id'];
?>
<script>
alert("Welcome user");
window.location.href = './dashboard.php';
</script>
<?php
                } else {
?>
<script>
alert("Invalid Username or password");
window.location.href = '../index.php';
</script>
<?php
                }
            } else if ($category_id > 1) {
                if (password_verify($password, $result1['password'])) {
                    session_start();
                    $_SESSION['id'] = $result1['id'];
?>
<script>
alert("Welcome Member");
window.location.href = '../member/dashboard.php';
</script>
<?php
                } else {
?>
<script>
alert("Invalid Username or password");
window.location.href = '../index.php';
</script>
<?php
                }
            }
        } else {
?>
<script>
alert("Invalid Username or password");
window.location.href = '../index.php';
</script>
<?php
        }
    }
}
?>