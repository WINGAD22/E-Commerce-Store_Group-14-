<?php
session_start();

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$_SESSION['user'] = [
"name"=>$name,
"email"=>$email,
"password"=>$password
];

header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form-container">
<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="register" value="Register">

</form>

<p>Already registered? <a href="login.php">Login</a></p>

</div>

</body>
</html>