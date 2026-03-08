<?php
include "config/db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id=$id";
$result = $conn->query($sql);

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Twilight Series Spa | HydroSpa</title>

<link rel="stylesheet" href="css/styles.css">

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

<img src="images/<?php echo $row['image']; ?>" alt="spa">

</div>


<div class="product-info">

<h2><?php echo $row['name']; ?></h2>

<p class="price">$<?php echo $row['price']; ?></p>

<p>
<?php echo $row['description']; ?>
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