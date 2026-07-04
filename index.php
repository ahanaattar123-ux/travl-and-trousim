<?php include 'includes/db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
<title>Travel Tourism</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
<div class="logo">VoyageX</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="register.php">Register</a></li>
<li><a href="login.php">Login</a></li>
</ul>
</nav>

</section>

<section class="quick-links">

<h2>Explore More</h2>

<div class="quick-grid">

<a href="packages.php" class="quick-card">
📦
<h3>Packages</h3>
<p>Explore amazing travel packages.</p>
</a>

<a href="my-bookings.php" class="quick-card">
🧾
<h3>My Bookings</h3>
<p>View your booking history.</p>
</a>

<a href="hotel.php" class="quick-card">
🏨
<h3>Hotels</h3>
<p>Book luxury hotels.</p>
</a>

<a href="vehicle.php" class="quick-card">
🚗
<h3>Transport</h3>
<p>Choose cars, buses & taxis.</p>
</a>

<a href="about.php" class="quick-card">
🌍
<h3>About Us</h3>
<p>Know more about VoyageX.</p>
</a>

<a href="contact.php" class="quick-card">
📞
<h3>Contact</h3>
<p>Need help? Contact us.</p>
</a>

<a href="faq.php" class="quick-card">
❓
<h3>FAQ</h3>
<p>Frequently Asked Questions.</p>
</a>

<a href="logout.php" class="quick-card">
🚪
<h3>Logout</h3>
<p>Sign out safely.</p>
</a>

</div>

</section>

<div class="container">

<h2>Popular Packages</h2>
<br>

<div class="cards">

<?php

$query=mysqli_query($conn,"SELECT * FROM packages");

while($row=mysqli_fetch_assoc($query))
{

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-content">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['location']; ?></p>

<p><?php echo $row['days']; ?></p>

<h2>₹<?php echo $row['price']; ?></h2>
<?php

$rating = mysqli_query($conn,
"SELECT AVG(rating) AS avg_rating,
COUNT(id) AS total_reviews
FROM reviews
WHERE package_id='".$row['id']."'");

$data = mysqli_fetch_assoc($rating);

?>

<p style="color:orange;font-size:18px;">

⭐
<?php

if($data['avg_rating'] != NULL)
{
    echo round($data['avg_rating'],1);
}
else
{
    echo "5.0";
}

?>

/5

(<?php echo $data['total_reviews']; ?> Reviews)

</p>

</div>

</div>

<?php } ?>

</div>

</div>
<footer>

<div class="footer-container">

<div class="footer-box">
<h3>VoyageX</h3>
<p>Your trusted travel partner for amazing trips across India.</p>
</div>

<div class="footer-box">
<h3>Quick Links</h3>
<a href="index.php">Home</a><br>
<a href="packages.php">Packages</a><br>
<a href="hotel.php">Hotels</a><br>
<a href="vehicle.php">Transport</a>
</div>

<div class="footer-box">
<h3>Support</h3>
<a href="about.php">About Us</a><br>
<a href="contact.php">Contact Us</a><br>
<a href="faq.php">FAQ</a>
</div>

<div class="footer-box">
<h3>Contact</h3>
<p>📞 +91 8888088156</p>
<p>✉ saniyaattar2130@gmail.com</p>
<p>📍 Solapur, Maharashtra</p>
</div>

</div>

<hr>

<p class="copyright">
© 2026 VoyageX. All Rights Reserved.
</p>

</footer>


</body>
</html>