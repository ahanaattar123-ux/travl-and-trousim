<?php

include 'includes/db.php';


$id=$_GET['id'];


$data=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT * FROM bookings
WHERE id=$id"

)

);


?>


<!DOCTYPE html>

<html>

<head>

<title>Travel Ticket</title>

<link rel="stylesheet"
href="css/style.css">


<style>

.ticket{

width:500px;
margin:50px auto;
padding:30px;
background:white;
box-shadow:0 5px 20px gray;
border-radius:15px;

}


@media print{

button{

display:none;

}

}


</style>


</head>


<body>


<div class="ticket">


<h1>
✈ VoyageX Ticket
</h1>


<hr>


<h3>
Booking ID:
<?php echo $data['id']; ?>
</h3>


<p>
Name:
<?php echo $data['user_name']; ?>
</p>


<p>
Package:
<?php echo $data['package_name']; ?>
</p>


<p>
Travel Date:
<?php echo $data['travel_date']; ?>
</p>


<p>
Members:
<?php echo $data['members']; ?>
</p>


<h2>
Status: Confirmed
</h2>


<button onclick="window.print()">

Download Ticket

</button>


</div>


</body>


</html>