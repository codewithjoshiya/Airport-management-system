<?php
// Include the database connection file
include('dbconnect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form data
    $staff_name = $_POST['staff_name'];
    $staff_role = $_POST['staff_role'];
    $staff_email = $_POST['staff_email'];
    $staff_phone = $_POST['staff_phone'];

    // Prepare the SQL query to insert the new staff member
    $sql = "INSERT INTO staff (staff_name, staff_role, staff_email, staff_phone)
            VALUES (:staff_name, :staff_role, :staff_email, :staff_phone)";

    // Prepare the statement
    $stmt = $pdo->prepare($sql);

    // Bind parameters to the statement
    $stmt->bindParam(':staff_name', $staff_name);
    $stmt->bindParam(':staff_role', $staff_role);
    $stmt->bindParam(':staff_email', $staff_email);
    $stmt->bindParam(':staff_phone', $staff_phone);

    // Execute the query
    if ($stmt->execute()) {
        echo "Staff member added successfully!";
    } else {
        echo "Error adding staff member.";
    }
}
?>
