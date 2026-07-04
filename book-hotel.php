<?php
session_start();

include 'includes/db.php';

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

$id = $_GET['id'];

$hotel = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM hotels WHERE id='$id'")
);

if(isset($_POST['book']))
{

$user = $_SESSION['user'];

$check_in = $_POST['check_in'];

$check_out = $_POST['check_out'];

$rooms = $_POST['rooms'];

mysqli_query($conn,

"INSERT INTO hotel_bookings
(user_name,hotel_id,hotel_name,check_in,check_out,rooms)

VALUES

('$user',
'$id',
'".$hotel['hotel_name']."',
'$check_in',
'$check_out',
'$rooms')"

);

echo "<script>
alert('Hotel Booked Successfully');
window.location='hotel.php';
</script>";

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Book Hotel</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-box">

<h2>

Book Hotel

<br>

<?php echo $hotel['hotel_name']; ?>

</h2>

<form method="POST">

<label>Check In</label>

<input
type="date"
name="check_in"
required>

<label>Check Out</label>

<input
type="date"
name="check_out"
required>

<label>Rooms</label>

<input
type="number"
name="rooms"
min="1"
required>

<button name="book">

Confirm Booking

</button>

</form>

</div>

</body>

</html>