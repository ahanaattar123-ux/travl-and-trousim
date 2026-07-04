<?php

session_start();

include 'includes/db.php';

$id=$_GET['id'];

$booking=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM bookings WHERE id=$id"
)
);


if(isset($_POST['pay']))
{

$method=$_POST['method'];

mysqli_query(
$conn,
"INSERT INTO payments
(booking_id,user_name,amount,payment_method,payment_status)

VALUES

('$id',
'".$booking['user_name']."',
'0',
'$method',
'Paid')"
);


header(
"Location:ticket.php?id=$id"
);

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Payment</title>

<link rel="stylesheet"
href="css/style.css">

</head>


<body>


<div class="form-box">


<h2>
Payment
</h2>


<h3>
Package:
<?php echo $booking['package_name']; ?>
</h3>


<form method="POST">


<select name="method">

<option>
UPI
</option>

<option>
Credit Card
</option>

<option>
Debit Card
</option>

<option>
Net Banking
</option>

</select>


<br><br>


<button name="pay">
Pay Now
</button>


</form>


</div>


</body>

</html>