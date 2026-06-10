<?php
include 'db connection.php';

$sql = "SELECT * FROM security_check";
$result = $conn->query($sql);

echo "<h2>Security Checks</h2>";
echo "<table class='security-table'>
        <thead>
            <tr>
                <th>Passport Number</th>
                <th>Security Status</th>
                <th>Comments</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['passport_number'] . "</td>
                <td>" . $row['security_status'] . "</td>
                <td>" . $row['comments'] . "</td>
                <td>" . $row['status'] . "</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "No security check data found.";
}

$conn->close();
?>
