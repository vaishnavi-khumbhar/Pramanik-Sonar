<?php
include "db.php";

$title = $_POST['title'];
$description = $_POST['description'];
$valid_until = $_POST['valid_until'];

// ✅ Handle image upload
$image = "";
if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // create folder if not exists
    }

    $image = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $image;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        // file uploaded successfully
    } else {
        $image = "";
    }
}

// ✅ Insert into DB
$sql = "INSERT INTO offers (title, description, valid_until, image, status) 
        VALUES ('$title', '$description', '$valid_until', '$image', 1)";

if ($conn->query($sql)) {
    header("Location: offers_admin.php");
} else {
    echo "Error: " . $conn->error;
}
?>
