<?php

include 'includes/db.php';

$id=$_GET['id'];

$query=mysqli_query(
$conn,
"SELECT * FROM packages WHERE id=$id"
);

$package=mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<head>
<title>Package Details</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<div class="card"
style="width:700px;margin:auto;">

<img src="images/<?php
echo $package['image'];
?>">

<div class="card-content">

<h1>
<?php echo $package['title']; ?>
</h1>

<p>
Location:
<?php echo $package['location']; ?>
</p>

<p>
Duration:
<?php echo $package['days']; ?>
</p>

<p>
<?php echo $package['description']; ?>
</p>

<h2>
₹<?php echo $package['price']; ?>
</h2>

<a class="btn"
href="booking.php?id=<?php
echo $package['id'];
?>">
Book Now
</a>

</div>

</div>

</div>

</body>
</html>