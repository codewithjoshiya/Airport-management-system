<?php
include 'db__connection.php'; // Make sure this file correctly connects to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passport_number_security = $_POST['passport_number_security'];
    $security_status = $_POST['security_status'];
    $security_comments = $_POST['security_comments'];

    $sql = "INSERT INTO security_check (passport_number, security_status, comments) 
            VALUES (?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind the parameters
        $stmt->bind_param("sss", $passport_number_security, $security_status, $security_comments);

        // Execute the query
        if ($stmt->execute()) {
            echo "<p>Security check submitted successfully!</p>";
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }

    // Close the database connection
    $conn->close();
}
?>
