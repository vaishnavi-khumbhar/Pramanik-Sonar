<?php
include "db.php";

$id = intval($_GET['id']);
$conn->query("DELETE FROM offers WHERE id=$id");
header("Location: offers_admin.php");
?>
