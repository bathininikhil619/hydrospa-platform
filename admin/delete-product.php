<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if(isset($_GET['id'])){

$id = $_GET['id'];

/* get product image first */
$result = $conn->query("SELECT image FROM products WHERE id=$id");
$row = $result->fetch_assoc();

$image = $row['image'];

/* delete image file */
if($image && file_exists("../images/".$image)){
unlink("../images/".$image);
}

/* delete product from database */
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: dashboard.php");
exit();

}
?>