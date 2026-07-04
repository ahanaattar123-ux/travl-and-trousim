<?php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Tour Packages</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
<div class="logo">VoyageX</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="packages.php">Packages</a></li>
<li><a href="my-bookings.php">My Bookings</a></li>
</ul>
</nav>

<div class="container">

<h1>Tour Packages</h1>

<div class="cards">

<?php

$result=mysqli_query(
$conn,
"SELECT * FROM packages"
);

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-content">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['location']; ?></p>

<p><?php echo $row['days']; ?></p>

<h2>₹<?php echo $row['price']; ?></h2>

<a class="btn"
href="package-details.php?id=<?php echo $row['id']; ?>">
View Details
</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>