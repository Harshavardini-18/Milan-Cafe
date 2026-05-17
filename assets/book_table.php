<?php
include "db.php";


$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone_number'];
$guests = $_POST['guests'];
$booking_date = $_POST['booking_date'];


if (!$name || !$email || !$phone || !$guests || !$booking_date) {
    die("Please fill all fields.");
}


$sql = "INSERT INTO bookings (name, email, phone_number, guests, booking_date)
        VALUES ('$name', '$email', '$phone', $guests, '$booking_date')";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='text-align:center; color:green;'>🎉 Table booked successfully!</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Back to Home</a></p>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
