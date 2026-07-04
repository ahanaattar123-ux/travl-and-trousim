<?php

include "../includes/db.php";


$result=mysqli_query(
$conn,
"SELECT * FROM bookings"
);

?>


<h1>
All Bookings
</h1>


<table border="1">


<tr>

<th>User</th>
<th>Package</th>
<th>Date</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($result))
{

?>


<tr>

<td>
<?php echo $row['user_name']; ?>
</td>


<td>
<?php echo $row['package_name']; ?>
</td>


<td>
<?php echo $row['travel_date']; ?>
</td>


</tr>


<?php } ?>


</table>