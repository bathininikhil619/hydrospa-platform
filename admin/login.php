<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "hydrospa123"){
        $_SESSION['admin'] = true;
        header("Location: add-product.php");
        exit();
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../css/styles.css">
</head>

<body>

<section style="padding:120px;text-align:center;">

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST" style="max-width:300px;margin:auto;">

<input type="text" name="username" placeholder="Username" required style="width:100%;padding:10px;margin:10px 0;">

<input type="password" name="password" placeholder="Password" required style="width:100%;padding:10px;margin:10px 0;">

<button type="submit" style="padding:10px 20px;background:#2aa79b;color:white;border:none;border-radius:5px;">
Login
</button>

</form>

</section>

</body>
</html>