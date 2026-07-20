<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mini Netflix</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ======================================
HEADER
====================================== -->

<header>

<div class="logo">

MINI NETFLIX

</div>

<nav>

<a href="index.php">Home</a>

<a href="#">Trending</a>

<a href="#">Movies</a>

<a href="admin.php">Admin</a>

</nav>

</header>

<!-- ======================================
HERO SECTION
====================================== -->

<section class="hero">

<div class="hero-content">

<h1>Unlimited Movies,<br>Unlimited Entertainment</h1>

<p>

Welcome to Mini Netflix.

Browse your favourite movies uploaded by the administrator.

Powered by Apache, PHP, MySQL and AWS.

</p>

<button onclick="window.location='#movies'">

Explore Movies

</button>

</div>

</section>

<!-- ======================================
MOVIES
====================================== -->

<h2 class="section-title" id="movies">

Trending Movies

</h2>

<div class="movies">

<?php

$sql="SELECT * FROM movies ORDER BY id DESC";

$result=$conn->query($sql);

if($result->num_rows>0)
{

while($row=$result->fetch_assoc())
{

?>

<div class="card">

<div class="card-body">

<h2>

<?php echo htmlspecialchars($row['title']); ?>

</h2>

<p class="genre">

Genre :
<?php echo htmlspecialchars($row['genre']); ?>

</p>

<p class="description">

<?php echo htmlspecialchars($row['description']); ?>

</p>

<?php
if(!empty($row['release_year']))
{
?>

<p>

<b>Release Year :</b>

<?php echo $row['release_year']; ?>

</p>

<?php
}
?>

<?php
if(!empty($row['language']))
{
?>

<p>

<b>Language :</b>

<?php echo htmlspecialchars($row['language']); ?>

</p>

<?php
}
?>

<?php
if(!empty($row['duration']))
{
?>

<p>

<b>Duration :</b>

<?php echo htmlspecialchars($row['duration']); ?>

</p>

<?php
}
?>

<?php
if(!empty($row['rating']))
{
?>

<p>

<b>Rating :</b>

⭐ <?php echo htmlspecialchars($row['rating']); ?>/10

</p>

<?php
}
?>

<br>

<a href="<?php echo htmlspecialchars($row['movie_url']); ?>" target="_blank">

<button class="watch-btn">

▶ Watch Movie

</button>

</a>

</div>

</div>

<?php

}

}

else

{

?>

<div class="card">

<div class="card-body">

<h2>

No Movies Available

</h2>

<p class="description">

The library is currently empty.

Please login to the Admin Portal and upload your first movie.

</p>

<a href="admin.php">

<button class="watch-btn">

Go To Admin

</button>

</a>

</div>

</div>

<?php

}

?>

</div>

<!-- ======================================
FOOTER
====================================== -->

<footer>

<h3>

Mini Netflix

</h3>

<br>

<p>

AWS Capstone Project

</p>

<br>

<p>

Built with

Apache |
PHP |
MySQL |
Amazon EC2

</p>

<br>

<p>

© 2026 Mini Netflix

</p>

</footer>

</body>

</html>