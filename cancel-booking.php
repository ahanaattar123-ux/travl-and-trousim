<?php
include 'includes/db.php';

$id = $_GET['id'];

// Booking ki details nikalo
$result = mysqli_query($conn,
"SELECT * FROM bookings WHERE id='$id'");

$row = mysqli_fetch_assoc($result);

// Package ki price nikalo
$package = mysqli_query($conn,
"SELECT price FROM packages WHERE id='".$row['package_id']."'");

$packageRow = mysqli_fetch_assoc($package);

$price = $packageRow['price'];

// 20% cancellation charge
$charge = $price * 0.20;

// Refund
$refund = $price - $charge;

// Booking cancel karo
mysqli_query($conn,
"UPDATE bookings
SET status='Cancelled'
WHERE id='$id'");

echo "<h2>Booking Cancelled Successfully</h2>";

echo "Package Price : ₹".$price."<br>";

echo "Cancellation Charge (20%) : ₹".$charge."<br>";

echo "Refund Amount : ₹".$refund."<br><br>";

echo "<a href='my-bookings.php'>Back to My Bookings</a>";
?>