<?php

session_start();

include 'includes/db.php';

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$query=mysqli_query(
$conn,
"SELECT * FROM users
WHERE email='$email'"
);

$user=mysqli_fetch_assoc($query);

if($user && password_verify($password, $user['password']))
{
    $_SESSION['user'] = $user['name'];
    header("Location:index.php");
    exit;
}
else
{
    echo "Invalid Login";
}
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">

<h2>Login</h2>

<form method="POST">

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>