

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


<?php
include "../config/db.php";

if(isset($_POST['submit'])){

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../images/".$image);

$sql = "INSERT INTO products(name,price,description,image)
VALUES('$name','$price','$description','$image')";

$conn->query($sql);

echo "Product Added Successfully!";
}
?>
<a href="dashboard.php">← Back to Dashboard</a>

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

</style>

</head>

<body>

<a href="logout.php" style="float:right;margin:20px;">Logout</a>

<h2>Add New Spa Product</h2>

<?php if($message != ""){ ?>
<p style="color:green;"><?php echo $message; ?></p>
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