<?php

include "../includes/db.php";


$result=mysqli_query(
$conn,
"SELECT * FROM packages"
);

?>


<!DOCTYPE html>

<html>

<head>

<title>Packages</title>

<link rel="stylesheet"
href="../css/style.css">

</head>


<body>


<div class="container">


<h1>
Manage Packages
</h1>


<table border="1" width="100%" cellpadding="10">


<tr>

<th>ID</th>
<th>Name</th>
<th>Location</th>
<th>Price</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($result))
{

?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['title']; ?>
</td>


<td>
<?php echo $row['location']; ?>
</td>


<td>
₹<?php echo $row['price']; ?>
</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>