<?php
if (isset($_FILES['image'])) {
    $image = $_FILES['image'];
    $imageName = $image['name']; // real name
    $imageTmpName = $image['tmp_name']; // fake name

    // my directry creation for store image
    $uploadDirectory = "../uploads/";
    $newImageName = basename($imageName);

    // Move the image to the uploads folder
    if (move_uploaded_file($imageTmpName, $uploadDirectory . $newImageName)) {

        $imagePath = $newImageName;
    } else {
        echo "Error.................";
    }
}