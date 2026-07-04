<?php

include "../includes/db.php";

$result=mysqli_query(
$conn,
"SELECT * FROM users"
);

?>


<h1>Users</h1>


<table border="1">

<tr>

<th>Name</th>
<th>Email</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['email']; ?>
</td>

</tr>

<?php } ?>


</table>