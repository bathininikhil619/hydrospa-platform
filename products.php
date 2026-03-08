<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Spa Collection | HydroSpa</title>

<link rel="stylesheet" href="css/styles.css">

<style>
.products{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
padding:50px;
}

.product-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
text-align:center;
}

.product-card img{
width:100%;
border-radius:8px;
}

.product-card h3{
margin:15px 0;
}

.price{
color:#1db5a3;
font-weight:bold;
font-size:18px;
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

<section class="products">

<div class="product-card">

<img src="https://images.unsplash.com/photo-1588854337118-1c1a6c16c8c5">

<h3>Twilight Series Spa</h3>

<p class="price">$8,999</p>

<a class="btn" href="#">View Details</a>

</div>


<div class="product-card">

<img src="https://images.unsplash.com/photo-1572331165267-854da2b10ccc">

<h3>Legend Swim Spa</h3>

<p class="price">$15,499</p>

<a class="btn" href="#">View Details</a>

</div>


<div class="product-card">

<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c">

<h3>Challenger Hydro Spa</h3>

<p class="price">$11,250</p>

<a class="btn" href="#">View Details</a>

</div>

</section>

</body>
</html>