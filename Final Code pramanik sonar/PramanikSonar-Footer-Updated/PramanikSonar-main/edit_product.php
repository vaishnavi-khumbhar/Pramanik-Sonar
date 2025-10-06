<?php
include "db.php";
header("Content-Type: application/json");

// Get product ID
$id = $_POST['id'] ?? 0;
$id = intval($id);

if ($id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid product ID"]);
    exit;
}

// Get fields
$name = $_POST['name'] ?? '';
$type = $_POST['type'] ?? '';
$huid = $_POST['huid'] ?? '';
$jewelleryType = $_POST['jewelleryType'] ?? '';
$weight = $_POST['weight'] ?? '';
$purity = $_POST['purity'] ?? '';
$description = $_POST['description'] ?? '';
$image = null;

// Handle optional image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $image = $fileName;
    }
}

if ($image) {
    // Update all including image
    $stmt = $conn->prepare("UPDATE jewellery SET name=?, type=?, huid=?, jewellery_type=?, weight=?, purity=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssssi", $name, $type, $huid, $jewelleryType, $weight, $purity, $description, $image, $id);
} else {
    // Update without changing image
    $stmt = $conn->prepare("UPDATE jewellery SET name=?, type=?, huid=?, jewellery_type=?, weight=?, purity=?, description=? WHERE id=?");
    $stmt->bind_param("sssssssi", $name, $type, $huid, $jewelleryType, $weight, $purity, $description, $id);
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
