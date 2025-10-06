<?php
include "db.php";

$msg = "";

// HANDLE DELETE FIRST
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // 1. Fetch image path
    $res = $conn->query("SELECT image_url FROM slider_images WHERE id=$id LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $filePath = $row['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath); // delete the file
        }
    }

    // 2. Delete database record
    if ($conn->query("DELETE FROM slider_images WHERE id=$id")) {
        // Success
        header("Location: " . $_SERVER['PHP_SELF']); // redirect to same page
        exit;
    } else {
        $msg = "❌ DB Error: " . $conn->error;
    }
}

// Handle upload (your existing code) ...
