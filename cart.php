<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
<section>
<h2>Your Cart</h2>

<?php
$total = 0;

if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        echo "<p>".$item['name']." - GHS ".$item['price']."</p>";
        $total += $item['price'];
    }

    echo "<h3>Total: GHS ".$total."</h3>";
} else {
    echo "<p>Cart is empty.</p>";
}
?>

</section>
</main>
</body>
</html>