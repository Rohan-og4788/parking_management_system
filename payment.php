
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fine = $_POST['fine'];

    echo "<h3>Payment Successful!</h3>";
    echo "Amount Paid: ₹" . $fine;
}

<?php
include 'db.php';

$id = 1; // demo ticket

$result = $conn->query("SELECT * FROM tickets WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <script src="script.js"></script>
</head>
<body>

<h2>Exit & Payment</h2>

Vehicle: <?php echo $row['vehicle_number']; ?><br>

Entry Time: <span id="entry"><?php echo $row['entry_time']; ?></span><br>

Exit Time:
<input type="datetime-local" id="exit"><br><br>

<button onclick="calculateFine()">Calculate Fine</button>

<h3>Fine: ₹<span id="fine">0</span></h3>

<form action="payment.php" method="POST">
    <input type="hidden" name="fine" id="fine_input">
    <button type="submit">Pay Now</button>
</form>

</body>
</html>