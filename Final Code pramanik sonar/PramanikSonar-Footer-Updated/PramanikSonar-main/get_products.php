<?php
include "db.php";
header("Content-Type: application/json");

$result = $conn->query("SELECT * FROM jewellery ORDER BY id DESC");

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['available'] = intval($row['available']); // force int
        $products[] = $row;
    }
}

// Return products as JSON
echo json_encode($products); // 👈 Return the array
$conn->close();
?>
