<?php
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require ('../database/connectivity.php');

// Get user info
$id = $_SESSION['id'];
$user_query = "SELECT registrations.name, registrations.email, registrations.category_id FROM registrations WHERE registrations.id = '$id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get category name
$cat_id = $user['category_id'];
$cat_query = "SELECT category.name FROM category WHERE category.id = '$cat_id'";
$cat_result = mysqli_query($conn, $cat_query);
$user1 = mysqli_fetch_assoc($cat_result);

$cat_name = $user1['name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php require ('../css/head.php') ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require ('../assets/vendor/masonry/index.php'); ?>
    <div class="container py-5">
        <div class="d-flex justify-content-end mb-3">
            <a href="./post.php" class="btn btn-outline-success me-2">Upload Post</a>
            <a href="../auth/logout.php" class="btn btn-outline-danger">Logout</a>
        </div>

        <h2 class="mb-4 text-center">Welcome Member</h2>

        <?php if ($user): ?>
        <div class="row mb-5">
            <div class="col-md-4 text-center">
                <img src="" alt="Profile Image" class="img-fluid rounded-circle" style="max-width: 200px;">
            </div>
            <div class="col-md-8">
                <table class="table table-striped">
                    <tr>
                        <th>Name:</th>
                        <td><?php echo $user['name']; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo $user['email']; ?></td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td><?php echo $cat_name; ?></td>
                    </tr>
                    <tr>
                        <th>Delete Profile:</th>
                        <td>
                            <form method="post" action="./delete_member.php"
                                onsubmit="return confirm('Are you sure you want to delete this Account ?');">
                                <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <th>Update Profile:</th>
                        <td>
                            <form method="post" action="./update_member.php">
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php else: ?>
        <p class="text-danger">User data not found.</p>
        <?php endif; ?>

        <h4 class="mb-3">Your Uploads</h4>
        <div class="row">
            <?php
            $post_query = "SELECT uploads.id, uploads.image FROM uploads WHERE uploads.user_id = '$id'";
            $posts = mysqli_query($conn, $post_query);

            if (mysqli_num_rows($posts) > 0):
                while ($post = mysqli_fetch_assoc($posts)):
                    ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" class="card-img-top" alt="Post Image">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <form action="./delete_post.php" method="post"
                                onsubmit="return confirm('Delete this post?');">
                                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;
            else: ?>
            <p>No posts yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php require ('../layouts/footer.php'); ?>
    <?php require ('../js/footer_links.php') ?>
</body>

</html>