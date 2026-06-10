<?php
$host = 'localhost'; 
$dbname = 'airport_flights';  
$username = 'root';  
$password = '';  // Your MySQL password (default is empty for localhost)

try {
    // PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // Handle errors as exceptions
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
