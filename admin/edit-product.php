<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include "../config/db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];

$sql = "UPDATE products 
SET name='$name', price='$price', description='$description'
WHERE id=$id";

$conn->query($sql);

header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Edit Product</title>
</head>

<body>

<h2>Edit Spa Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" value="<?php echo $product['name']; ?>">

<br><br>

<input type="number" name="price" value="<?php echo $product['price']; ?>">

<br><br>

<textarea name="description"><?php echo $product['description']; ?></textarea>

<br><br>

<br><br>

Current Image:<br>
<img src="../images/<?php echo $product['image']; ?>" width="150">

<br><br>

Change Image:
<input type="file" name="image">

<button name="update">Update Product</button>

</form>

</body>

</html>