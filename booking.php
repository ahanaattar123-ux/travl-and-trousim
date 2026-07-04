<?php

session_start();

include 'includes/db.php';

$id=$_GET['id'];

$package=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM packages WHERE id=$id"
)
);

if(isset($_POST['book']))
{

$user=$_SESSION['user'];

$date=$_POST['travel_date'];

$members=$_POST['members'];

mysqli_query(
$conn,
"INSERT INTO bookings
(user_name,package_id,
package_name,
travel_date,members)
VALUES
('$user',
'$id',
'".$package['title']."',
'$date',
'$members')"
);

$booking_id=mysqli_insert_id($conn);

header(
"Location:payment.php?id=$booking_id"
);
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Book Package</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">

<h2>
Book:
<?php echo $package['title']; ?>
</h2>

<form method="POST">

<input
type="date"
name="travel_date"
required>

<input
type="number"
name="members"
placeholder="Members"
required>

<button name="book">
Confirm Booking
</button>

</form>

</div>

</body>
</html>