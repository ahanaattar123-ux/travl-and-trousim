<?php

session_start();

include 'includes/db.php';

if(!isset($_SESSION['user']))
{
header("Location:login.php");
exit();
}

$id=$_GET['id'];

$vehicle=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT * FROM vehicles WHERE id='$id'")

);

if(isset($_POST['book']))
{

$user=$_SESSION['user'];

$date=$_POST['travel_date'];

$days=$_POST['days'];

mysqli_query($conn,

"INSERT INTO vehicle_bookings

(user_name,vehicle_id,vehicle_name,travel_date,days)

VALUES

('$user',

'$id',

'".$vehicle['name']."',

'$date',

'$days')"

);

echo "<script>

alert('Vehicle Booked Successfully');

window.location='vehicle.php';

</script>";

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Book Vehicle</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-box">

<h2>

Book Vehicle

<br>

<?php echo $vehicle['name']; ?>

</h2>

<form method="POST">

<label>Travel Date</label>

<input
type="date"
name="travel_date"
required>

<label>Number of Days</label>

<input
type="number"
name="days"
min="1"
required>

<button name="book">

Confirm Booking

</button>

</form>

</div>

</body>

</html>