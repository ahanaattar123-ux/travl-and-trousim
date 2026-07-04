<?php

include 'includes/db.php';

if(isset($_POST['register']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$sql="INSERT INTO users
(name,email,password)
VALUES
('$name','$email','$password')";

mysqli_query($conn,$sql);

header("Location:login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">

<h2>Register</h2>

<form method="POST">

<input type="text"
name="name"
placeholder="Full Name"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button name="register">
Register
</button>

</form>

</div>

</body>
</html>