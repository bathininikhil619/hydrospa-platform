<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";
?>

<?php

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<style>

body{
font-family:Arial;
padding:40px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:30px;
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:left;
}

th{
background:#2bb3a3;
color:white;
}

img{
width:80px;
}

button{
padding:6px 12px;
border:none;
background:#2bb3a3;
color:white;
}

.delete{
background:red;
}
.edit-btn{
background:#2bb3a3;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
}

</style>

</head>

<body>

<a href="logout.php" style="float:right">Logout</a>

<h2>Admin Dashboard</h2>

<a href="add-product.php">+ Add New Product</a>

<table>

<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td>
<img src="../images/<?php echo $row['image']; ?>">
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
$<?php echo $row['price']; ?>
</td>

<td>

<a href="edit-product.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete-product.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Are you sure you want to delete this spa product?')" 
class="delete">Delete</a>
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>