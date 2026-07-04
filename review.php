<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

$package_id = $_GET['id'];

if(isset($_POST['submit']))
{
    $user = $_SESSION['user'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    mysqli_query($conn,
    "INSERT INTO reviews
    (package_id,user_name,rating,review)
    VALUES
    ('$package_id','$user','$rating','$review')");

    echo "<script>
    alert('Thank You For Your Review!');
    window.location='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Give Review</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">

<h2>Rate This Package</h2>

<form method="POST">

<label>Rating</label><br><br>

<select name="rating" required>

<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐ Excellent</option>
<option value="4">⭐⭐⭐⭐ Very Good</option>
<option value="3">⭐⭐⭐ Good</option>
<option value="2">⭐⭐ Average</option>
<option value="1">⭐ Poor</option>

</select>

<br><br>

<textarea
name="review"
placeholder="Write Your Review"
rows="5"
cols="35"
required></textarea>

<br><br>

<button name="submit">
Submit Review
</button>

</form>

</div>

</body>
</html>