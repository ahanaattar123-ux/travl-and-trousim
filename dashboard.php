<?php

session_start();

if(!isset($_SESSION['admin']))
{
header("Location:login.php");
}

include "../includes/db.php";


$users=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);


$packages=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM packages")
);


$bookings=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM bookings")
);

?>


<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet"
href="../css/style.css">

</head>


<body>


<nav>

<div class="logo">
Admin Panel
</div>


<ul>

<li>
<a href="dashboard.php">
Dashboard
</a>
</li>


<li>
<a href="add-package.php">
Add Package
</a>
</li>


<li>
<a href="manage-packages.php">
Packages
</a>
</li>


<li>
<a href="users.php">
Users
</a>
</li>


<li>
<a href="bookings.php">
Bookings
</a>
</li>


<li>
<a href="logout.php">
Logout
</a>
</li>


</ul>


</nav>



<div class="container">


<h1>
Dashboard
</h1>


<div class="cards">


<div class="card">

<div class="card-content">

<h2>
<?php echo $users; ?>
</h2>

<p>
Total Users
</p>

</div>

</div>



<div class="card">

<div class="card-content">

<h2>
<?php echo $packages; ?>
</h2>

<p>
Total Packages
</p>

</div>

</div>



<div class="card">

<div class="card-content">

<h2>
<?php echo $bookings; ?>
</h2>

<p>
Total Bookings
</p>

</div>

</div>



</div>


</div>


</body>

</html>