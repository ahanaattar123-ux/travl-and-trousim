 <?php
 session_start();

include 'includes/db.php';

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

$user = $_SESSION['user'];
$result = mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE user_name='$user'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h1>My Bookings</h1>

<table border="1"
width="100%"
cellpadding="10">

<tr>

<th>ID</th>
<th>Package</th>
<th>Travel Date</th>
<th>Members</th>
<th>Payment</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php echo $row['package_name']; ?>
</td>

<td>
<?php echo $row['travel_date']; ?>
</td>

<td>
<?php echo $row['members']; ?>
</td>
<td>

<a href="payment.php?id=<?php echo $row['id']; ?>">

Pay Now

</a>
<a href="cancel-booking.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure? 20% cancellation charges will be deducted.');"
style="background:red;color:white;padding:8px 12px;text-decoration:none;border-radius:5px;margin-left:10px;">
Cancel Booking
</a>
<a href="review.php?id=<?php echo $row['package_id']; ?>"
style="background:orange;color:white;padding:8px 12px;text-decoration:none;border-radius:5px;margin-left:10px;">
⭐ Give Review
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>