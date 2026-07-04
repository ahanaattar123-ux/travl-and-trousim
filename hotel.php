<?php

include 'includes/db.php';

$result=mysqli_query(
$conn,
"SELECT * FROM hotels"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Hotels</title>

<link rel="stylesheet"
href="css/style.css">

</head>

<body>


<div class="container">

<h1>
Hotels
</h1>


<div class="cards">


<?php

while($row=mysqli_fetch_assoc($result))

{

?>


<div class="card">


<img src="images/<?php echo $row['image']; ?>">


<div class="card-content">

<h2>
<?php echo $row['hotel_name']; ?>
</h2>


<p>
<?php echo $row['location']; ?>
</p>


<h3>
₹<?php echo $row['price']; ?>/Night
</h3>


<button>
<a href="book-hotel.php?id=<?php echo $row['id']; ?>" class="book-btn">
Book Hotel
</a>
</button>


</div>


</div>


<?php } ?>


</div>


</div>


</body>

</html>