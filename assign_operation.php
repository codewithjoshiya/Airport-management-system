<?php
// Include the database connection file
include('dbconnect.php');

// Check if the form is submitted via POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form data
    $staff_id = $_POST['staff_id'];
    $operation_task = $_POST['operation_task'];
    $task_date = $_POST['task_date'];
    $task_time = $_POST['task_time'];

    // Validate the inputs to prevent any malicious data from being entered
    if (empty($staff_id) || empty($operation_task) || empty($task_date) || empty($task_time)) {
        echo "All fields are required.";
        exit();
    }

    // Prepare the SQL query to insert the operation task into the database
    $sql = "INSERT INTO operations (staff_id, operation_task, task_date, task_time)
            VALUES (:staff_id, :operation_task, :task_date, :task_time)";

    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);

    // Bind the form data to the prepared SQL statement
    $stmt->bindParam(':staff_id', $staff_id, PDO::PARAM_INT);
    $stmt->bindParam(':operation_task', $operation_task, PDO::PARAM_STR);
    $stmt->bindParam(':task_date', $task_date, PDO::PARAM_STR);
    $stmt->bindParam(':task_time', $task_time, PDO::PARAM_STR);

    // Execute the query and check if the insertion is successful
    if ($stmt->execute()) {
        echo "Operation task assigned successfully!";
    } else {
        echo "Error assigning operation task.";
    }
}
?>
