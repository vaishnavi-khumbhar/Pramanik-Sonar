<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
$host = "localhost";   
$user = "root";        
$pass = "";            
$db   = "sonar_db";  

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB Connection failed: " . $conn->connect_error]));
}

$conn->set_charset("utf8");
?>
