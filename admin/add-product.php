

<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$message = "";

if(isset($_POST['submit'])){

$name = $conn->real_escape_string($_POST['name']);
$price = $conn->real_escape_string($_POST['price']);
$description = $conn->real_escape_string($_POST['description']);

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if($image != ""){

$target = "../images/" . basename($image);

move_uploaded_file($tmp,$target);

$sql = "INSERT INTO products(name,price,description,image)
VALUES('$name','$price','$description','$image')";

if($conn->query($sql)){
$message = "✅ Product Added Successfully!";
}else{
$message = "❌ Error adding product";
}

}
}
?>





<!DOCTYPE html>
<html>

<head>

<title>Add Product</title>

<style>

body{
font-family:Arial;
padding:40px;
}

input,textarea{
width:300px;
padding:10px;
margin:10px 0;
}

button{
padding:10px 20px;
background:#2bb3a3;
color:white;
border:none;
}
.admin-header{
display:flex;
justify-content:space-between;
align-items:center;
background:#0d3c55;
padding:15px 30px;
color:white;
margin-bottom:30px;
}

.admin-logo{
font-size:20px;
font-weight:bold;
}

.admin-nav a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:bold;
}

.admin-nav a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="admin-header">

<div class="admin-logo">
HydroSpa Admin
</div>

<div class="admin-nav">
<a href="dashboard.php">Dashboard</a>
<a href="add-product.php">Add Product</a>
<a href="logout.php">Logout</a>
</div>

</div>

<h2>Add New Spa Product</h2>
<?php if($message != ""){ ?>
<p style="color:green;font-weight:bold;"><?php echo $message; ?></p>
<?php } ?>



<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name" required>

<br>

<input type="number" name="price" placeholder="Price" required>

<br>

<textarea name="description" placeholder="Product Description"></textarea>

<br>

<input type="file" name="image" required>

<br>

<button name="submit">Add Product</button>

</form>

</body>

</html>