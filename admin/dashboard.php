<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

$latest = $conn->query("SELECT name FROM products ORDER BY id DESC LIMIT 1")->fetch_assoc();
$latestProduct = $latest ? $latest['name'] : "None";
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
.dashboard-cards{
display:flex;
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 3px 8px rgba(0,0,0,0.1);
flex:1;
text-align:center;
}

.card h3{
margin-bottom:10px;
color:#0d3c55;
}

.card p{
font-size:22px;
font-weight:bold;
color:#2bb3a3;
}

</style>

</head>

<body>

<a href="logout.php" style="float:right">Logout</a>

<h2>Admin Dashboard</h2>
<div class="dashboard-cards">

<div class="card">
<h3>Total Products</h3>
<p><?php echo $totalProducts; ?></p>
</div>

<div class="card">
<h3>Latest Product</h3>
<p><?php echo $latestProduct; ?></p>
</div>

<div class="card">
<h3>System Status</h3>
<p>Online</p>
</div>

</div>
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


</td>

</tr>

<?php } ?>

</table>

</body>
</html>