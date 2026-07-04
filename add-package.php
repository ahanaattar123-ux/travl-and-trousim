<?php

include "../includes/db.php";


if(isset($_POST['add']))
{

$title=$_POST['title'];
$location=$_POST['location'];
$days=$_POST['days'];
$price=$_POST['price'];
$image=$_POST['image'];
$description=$_POST['description'];


mysqli_query(
$conn,
"INSERT INTO packages
(title,location,days,price,image,description)

VALUES

('$title',
'$location',
'$days',
'$price',
'$image',
'$description')"
);


echo "Package Added";

}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add Package</title>

<link rel="stylesheet"
href="../css/style.css">

</head>


<body>


<div class="form-box">


<h2>Add Package</h2>


<form method="POST">


<input type="text"
name="title"
placeholder="Package Name">


<input type="text"
name="location"
placeholder="Location">


<input type="text"
name="days"
placeholder="Days">


<input type="number"
name="price"
placeholder="Price">


<input type="text"
name="image"
placeholder="Image Name">


<textarea
name="description"
placeholder="Description">
</textarea>


<button name="add">
Add Package
</button>


</form>


</div>


</body>

</html>