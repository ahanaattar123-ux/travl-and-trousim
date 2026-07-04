<?php

include 'includes/db.php';

if(isset($_POST['send']))
{

$name=$_POST['name'];

$email=$_POST['email'];

$message=$_POST['message'];

mysqli_query($conn,

"INSERT INTO contact(name,email,message)

VALUES('$name','$email','$message')");

echo "<script>alert('Message Sent Successfully');</script>";

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Contact Us</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav>

<div class="logo">VoyageX</div>

<ul>

<li><a href="index.php">Home</a></li>

<li><a href="packages.php">Packages</a></li>

<li><a href="about.php">About</a></li>

<li><a href="faq.php">FAQ</a></li>

</ul>

</nav>

<div class="form-box">

<h2>Contact Us</h2>

<form method="POST">

<input
type="text"
name="name"
placeholder="Your Name"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<textarea
name="message"
placeholder="Write your message..."
required
style="width:100%;height:150px;padding:10px;">
</textarea>

<br><br>

<button name="send">

Send Message

</button>

</form>

</div>

</body>

</html>