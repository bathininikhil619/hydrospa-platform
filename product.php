<?php
include "config/db.php";

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Twilight Series Spa | HydroSpa</title>

<link rel="stylesheet" href="css/style.css">

<style>

.product-container{
display:flex;
gap:40px;
padding:60px;
flex-wrap:wrap;
}

.product-image{
flex:1;
}

.product-image img{
width:100%;
border-radius:10px;
}

.product-info{
flex:1;
}

.price{
font-size:28px;
color:#1db5a3;
margin:10px 0;
}

.features{
margin-top:20px;
}

.features li{
margin-bottom:8px;
}

.cta{
margin-top:30px;
}

</style>

</head>

<body>

<header class="navbar">

<h1 class="logo">HydroSpa</h1>

<nav>
<a href="index.php">Home</a>
<a href="products.php">Spas</a>
<a href="#">Find Dealer</a>
<a href="#">Contact</a>
</nav>

</header>


<section class="product-container">

<div class="product-image">

<img src="https://images.unsplash.com/photo-1588854337118-1c1a6c16c8c5">

</div>


<div class="product-info">

<h2>Twilight Series Spa</h2>

<p class="price">$8,999</p>

<p>
The Twilight Series Spa delivers advanced hydrotherapy and luxury comfort. 
Designed with powerful massage jets, LED lighting, and energy-efficient 
insulation for year-round relaxation.
</p>

<h3>Key Features</h3>

<ul class="features">

<li>Hydrotherapy massage jets</li>
<li>LED mood lighting</li>
<li>Energy efficient insulation</li>
<li>Smart spa digital controls</li>
<li>Premium acrylic shell</li>

</ul>

<div class="cta">

<a class="btn" href="#">Find a Dealer</a>

</div>

</div>

</section>

</body>
</html>