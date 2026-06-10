<?php
include 'db__connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passport_number = $_POST['passport_number'];
    $passenger_name = $_POST['passenger_name'];
    $flight_number = $_POST['flight_number'];
    $seat_preference = $_POST['seat_preference'];
    $baggage_weight = $_POST['baggage_weight'];

    $sql = "INSERT INTO check_in (passport_number, passenger_name, flight_number, seat_preference, baggage_weight)
            VALUES ('$passport_number', '$passenger_name', '$flight_number', '$seat_preference', '$baggage_weight')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
