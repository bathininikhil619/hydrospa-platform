<?php
include "config/db.php";
?>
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

$sql = "SELECT * FROM dealers WHERE zipcode LIKE '$zipcode%'";

$result = $conn->query($sql);

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<div class='dealer-card'>";
echo "<h4>".$row['name']."</h4>";
echo "<p>".$row['city'].", ".$row['state']."</p>";
echo "<p>".$row['phone']."</p>";
echo "<a href='https://maps.google.com/?q=".$row['city']." ".$row['state']."' target='_blank'>View Map</a>";
echo "</div>";

}

}else{

echo "<p>No dealers found near this ZIP code.</p>";

}

}

?>

</div>

</section>

</body>
</html>