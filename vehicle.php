<?php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Transport Services</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav>

<div class="logo">VoyageX</div>

<ul>

<li><a href="index.php">Home</a></li>
<li><a href="packages.php">Packages</a></li>
<li><a href="hotel.php">Hotels</a></li>
<li><a href="vehicle.php">Transport</a></li>

</ul>

</nav>

<section class="hero" style="height:350px;">

<div>

<h1>Transport Services</h1>

<p>Choose Your Comfortable Ride</p>

</div>

</section>

<div class="container">

<h2 style="text-align:center;">Available Vehicles</h2>

<br>

<div class="cards">

<?php

$query=mysqli_query($conn,"SELECT * FROM vehicles");

while($row=mysqli_fetch_assoc($query))
{

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-content">

<h3><?php echo $row['name']; ?></h3>

<p><b>Vehicle Type:</b> <?php echo $row['type']; ?></p>

<p><b>Price:</b> ₹<?php echo $row['price']; ?></p>

<p style="color:#16a34a;font-weight:bold;">
✔ AC Available
</p>

<p style="color:#2563eb;">
👨‍✈ Professional Driver
</p>

<a href="book-vehicle.php?id=<?php echo $row['id']; ?>" class="book-btn">
Book Vehicle
</a>


</div>

</div>

<?php } ?>

</div>

</div>

<footer>

<p style="text-align:center;padding:20px;background:#0f172a;color:white;">

© 2026 VoyageX Travel & Tourism

</p>

</footer>

</body>

</html>