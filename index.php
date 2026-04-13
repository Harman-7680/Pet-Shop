<!DOCTYPE html>
<html lang="en">

<head>
    <?php require ('./css/head.php'); ?>
</head>

<body>

    <?php
    require ('./database/connectivity.php');
    session_start();

    // Check if user is logged in
    $logged_in = isset($_SESSION['id']);

    // Check if a category is selected
    $category_selected = isset($_GET['category']) ? $_GET['category'] : null;

    // Include header and navbar
    require ('./layouts/header.php');
    require ('./layouts/navbar.php');

    // Show first section only if user is not logged in and no category is selected
    if (!$logged_in) {
        if (!$category_selected) {
            require ('./layouts/1st_section.php');
        }
    }

    // If user is not logged in
    if (!$logged_in) {
        // If a category is selected, show related section
        if ($category_selected) {
            if ($category_selected == 'food') {
                require ('./layouts/2nd_section.php');
            } else if ($category_selected == 'clothes') {
                require ('./layouts/after_2nd.php');
            } else if ($category_selected == 'petsell') {
                require ('./layouts/after_3rd.php');
            } else {
                echo "<p class='text-center text-muted mt-4'>No content available for this category.</p>";
            }
        } else {
            // No category selected, show all sections to guest
            require ('./layouts/2nd_section.php');
            require ('./layouts/after_2nd.php');
            require ('./layouts/3rd_section.php');
            require ('./layouts/after_3rd.php');
            require ('./layouts/4th_section.php');
            require ('./layouts/5th_section.php');
            require ('./layouts/6th_section.php');
        }
    } else {
        // If user is logged in, show selected sections
        require ('./layouts/2nd_section.php');
        require ('./layouts/after_2nd.php');
        require ('./layouts/after_3rd.php');
    }

    // Include footer and scripts
    require ('./layouts/footer.php');
    require ('./js/footer_links.php');
    ?>

    <script src="./js/login.js"></script>

</body>

</html>