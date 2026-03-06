<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Products array
$products = [
    1 => ["name" => "HP Laptop", "price" => 4500, "image" => "laptop1.jpg"],
    2 => ["name" => "Mobile", "price" => 5200, "image" => "phone.png"],
    3 => ["name" => "Tablet", "price" => 3900, "image" => "tablet.jpg"]
];

// Add to cart
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][] = $products[$id];
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">MyStore</div>
    <nav>
        <a href="index.html">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="products-page">
    <h2>Our Products</h2>
    <div class="products-container">
        <?php foreach($products as $id => $product): ?>
        <div class="product-card">
            <img src="product_images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            <h3><?php echo $product['name']; ?></h3>
            <p>GHS <?php echo $product['price']; ?></p>
            <a href="products.php?add=<?php echo $id; ?>" class="btn">Add to Cart</a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    <p>© 2026 MyStore. All rights reserved.</p>
</footer>

</body>
</html>