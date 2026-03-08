<?php
include "config/db.php";

$type = $_GET['type'] ?? '';

if($type == 'hot'){
    $sql = "SELECT * FROM products WHERE category='hot'";
}
elseif($type == 'swim'){
    $sql = "SELECT * FROM products WHERE category='swim'";
}
else{
    $sql = "SELECT * FROM products";
}

$result = $conn->query($sql);
$result = $conn->query($sql);
?>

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

<?php while($row = $result->fetch_assoc()) { ?>

<div class="product-card">

<img src="images/<?php echo $row['image']; ?>" alt="spa">

<h3><?php echo $row['name']; ?></h3>

<p class="price">$<?php echo $row['price']; ?></p>

<a href="product.php?id=<?php echo $row['id']; ?>" class="btn">
View Details
</a>

</div>

<?php } ?>

</section>


</body>
</html>