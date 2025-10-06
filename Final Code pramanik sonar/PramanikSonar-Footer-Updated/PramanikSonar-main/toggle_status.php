<?php
include "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id']);
    $available = intval($_POST['available']);

    $stmt = $conn->prepare("UPDATE jewellery SET available=? WHERE id=?");
    $stmt->bind_param("ii", $available, $id);

    if($stmt->execute()){
        echo json_encode(["success" => true, "message" => "Status updated"]);
    } else {
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}

$conn->close();
?>
