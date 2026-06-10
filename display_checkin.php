<?php
include 'db connection.php';

$sql = "SELECT * FROM check_in";
$result = $conn->query($sql);

echo "<h2>Checked-in Passengers</h2>";
echo "<table class='check-in-table'>
        <thead>
            <tr>
                <th>Passport Number</th>
                <th>Passenger Name</th>
                <th>Flight Number</th>
                <th>Seat Preference</th>
                <th>Baggage Weight (kg)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['passport_number'] . "</td>
                <td>" . $row['passenger_name'] . "</td>
                <td>" . $row['flight_number'] . "</td>
                <td>" . $row['seat_preference'] . "</td>
                <td>" . $row['baggage_weight'] . "</td>
                <td>" . $row['status'] . "</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "No check-in data found.";
}

$conn->close();
?>
