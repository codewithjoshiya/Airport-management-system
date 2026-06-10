<?php

include('db connection for baggage.php');


function generateBaggageId() {
    return "BAG" . rand(1000, 9999);
}


function handleBaggageAction($action, $baggageId) {
    global $conn;
    $statusMessage = '';
    
    if (empty($baggageId)) {
        return "Please enter a valid Baggage ID!";
    }

    
    $sql = "SELECT * FROM baggage WHERE baggage_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $baggageId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($action === 'checkIn') {
        
        $sql = "INSERT INTO baggage (baggage_id, status) VALUES (?, 'Checked-in')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $baggageId);
        if ($stmt->execute()) {
            return "Baggage {$baggageId} checked-in successfully.";
        } else {
            return "Failed to check in baggage {$baggageId}.";
        }
    }

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $currentStatus = $row['status'];

        switch ($action) {
            case 'scan':
                $newStatus = 'Scanned';
                break;
            case 'load':
                $newStatus = 'Loaded onto Plane';
                break;
            case 'unload':
                $newStatus = 'Unloaded';
                break;
            case 'track':
                return "Current status of Baggage {$baggageId}: {$currentStatus}";
            default:
                return "Unknown action!";
        }

        $sql = "UPDATE baggage SET status = ? WHERE baggage_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $newStatus, $baggageId);

        if ($stmt->execute()) {
            return "Baggage {$baggageId} {$newStatus} successfully.";
        } else {
            return "Failed to update baggage {$baggageId}.";
        }
    } else {
        return "Invalid or non-existent Baggage ID!";
    }
}

$statusMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['baggageId']) && isset($_POST['action'])) {
        $baggageId = $_POST['baggageId'];
        $action = $_POST['action'];
        $statusMessage = handleBaggageAction($action, $baggageId);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airport Baggage Handling System</title>
    <style>
    </style>
</head>
<body>

<div class="container">
    <h1>Advanced Airport Baggage Handling System</h1> 

    <div class="input-container">
        <form method="POST">
            <label for="baggageId">Enter Baggage ID:</label>
            <input type="text" name="baggageId" id="baggageId" placeholder="Baggage ID (e.g. BAG123)" required />
            <br /><br />
            <div class="button-container">
                <button type="submit" name="action" value="checkIn">Check-in Baggage</button>
                <button type="submit" name="action" value="scan">Scan Baggage</button>
                <button type="submit" name="action" value="load">Load Baggage onto Plane</button>
                <button type="submit" name="action" value="unload">Unload Baggage</button>
                <button type="submit" name="action" value="track">Track Baggage</button>
            </div>
        </form>
    </div>

    <div id="status" class="status">
        <?php
        if ($statusMessage) {
            echo "<span class='" . (strpos($statusMessage, 'successfully') ? 'success' : 'error') . "'>$statusMessage</span>";
        }
        ?>
    </div>

    <div class="log">
        <h3>Action Logs:</h3>
        <ul id="actionLogs">
            <?php
            $sql = "SELECT baggage_id, status FROM baggage";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<li><span class='baggage'>{$row['baggage_id']}</span>: {$row['status']}</li>";
                }
            }
            ?>
        </ul>
    </div>
</div>

</body>
</html>
