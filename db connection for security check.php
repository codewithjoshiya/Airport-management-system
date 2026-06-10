<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "airport management system";

$conn = airport_management ($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
