<?php

include('db connection.php');


$departure_airport = '';
$arrival_airport = '';
$departure_date = '';
$departure_time = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $departure_airport = $_POST['departure_airport'];
    $arrival_airport = $_POST['arrival_airport'];
    $departure_date = $_POST['departure_date'];
    $departure_time = $_POST['departure_time'];
}


try {
    $sql = "SELECT * FROM flights WHERE departure_airport LIKE :departure_airport
            AND arrival_airport LIKE :arrival_airport
            AND departure_date = :departure_date";

    
    if (!empty($departure_time)) {
        $sql .= " AND departure_time >= :departure_time";
    }

    
    $stmt = $conn->prepare($sql);
   
    $stmt->bindParam(':departure_airport', $departure_airport);
    $stmt->bindParam(':arrival_airport', $arrival_airport);
    $stmt->bindParam(':departure_date', $departure_date);

    
    if (!empty($departure_time)) {
        $stmt->bindParam(':departure_time', $departure_time);
    }

    
    $stmt->execute();

    
    $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
