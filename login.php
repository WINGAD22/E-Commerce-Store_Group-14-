<?php
session_start();

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (isset($_SESSION['user'])) {

        if (
            $email == $_SESSION['user']['email'] &&
            $password == $_SESSION['user']['password']
        ) {
            $_SESSION['logged_in'] = true;
            header("Location: products.php");
            exit();
        } else {
            $error = "Invalid Email or Password!";
        }
    } else {
        $error = "No user found. Please register first.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>



<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<div class="form-container">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
    <p>No account? <a href="register.php">Register</a></p>
</div>
<p>No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>