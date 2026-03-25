<?php
include 'db.php';

$vehicle = $_POST['vehicle_number'];
$entry = $_POST['entry_time'];

$sql = "INSERT INTO tickets (vehicle_number, entry_time, status)
        VALUES ('$vehicle', '$entry', 'Active')";

if ($conn->query($sql)) {
    echo "Ticket Generated Successfully!";
    echo "<br><a href='payment.php'>Proceed to Exit</a>";
} else {
    echo "Error: " . $conn->error;
}
?>