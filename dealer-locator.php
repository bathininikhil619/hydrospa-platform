<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Find a Dealer | HydroSpa</title>

<link rel="stylesheet" href="css/styles.css">

<style>

.locator{
text-align:center;
padding:60px;
}

.search-box{
margin-top:20px;
}

.search-box input{
padding:10px;
width:200px;
font-size:16px;
}

.search-box button{
padding:10px 20px;
background:#1db5a3;
color:white;
border:none;
cursor:pointer;
}

.results{
margin-top:40px;
}

.dealer-card{
background:white;
padding:20px;
margin:10px auto;
width:300px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
border-radius:8px;
}

</style>

</head>

<body>

<header class="navbar">

<h1 class="logo">HydroSpa</h1>

<nav>
<a href="index.php">Home</a>
<a href="products.php">Spas</a>
<a href="dealer-locator.php">Find Dealer</a>
<a href="contact.php">Contact</a>
</nav>

</header>

<section class="locator">

<h2>Find a HydroSpa Dealer Near You</h2>

<div class="search-box">

<form method="GET">

<input type="text" name="zipcode" placeholder="Enter ZIP Code">

<button type="submit">Search</button>

</form>

</div>

<div class="results">

<?php

if(isset($_GET['zipcode'])){

$zipcode = $_GET['zipcode'];

echo "<h3>Dealers near $zipcode</h3>";

echo "<div class='dealer-card'>
<h4>Spa World</h4>
<p>St Louis, MO</p>
<p>(314) 555-1234</p>
</div>";

echo "<div class='dealer-card'>
<h4>HydroSpa Dealers</h4>
<p>Columbia, MO</p>
<p>(573) 555-4567</p>
</div>";

}

?>

</div>

</section>

</body>
</html>