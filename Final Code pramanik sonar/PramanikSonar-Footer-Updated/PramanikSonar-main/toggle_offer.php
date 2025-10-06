<?php
include "db.php";

$id = intval($_GET['id']);
$status = intval($_GET['status']);
$newStatus = $status ? 0 : 1;

$conn->query("UPDATE offers SET status=$newStatus WHERE id=$id");
header("Location: offers_admin.php");
?>
