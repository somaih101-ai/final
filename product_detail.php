<?php
session_start();
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();

$sql_similar = "SELECT * FROM products WHERE category = ? AND product_id != ? LIMIT 4";
$stmt_similar = $conn->prepare($sql_similar);
$stmt_similar->bind_param("si", $product['category'], $id);
$stmt_similar->execute();
$similar_products = $stmt_similar->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#products">Products</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="past_order.php">My Purchases</a></li>
            <li><a href="help.php">Help</a></li>
            <li><a href="cart.php">🛒 <span class="badge"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span></a></li>
            <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                <li><a href="logout.php" style="color: #e74c3c; font-weight: bold;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" style="font-weight: bold;">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main class="container details-container">
    <div class="details-image-box">
        <img src="images/<?php echo htmlspecialchars(trim($product['image'])); ?>" alt="Product Image">
    </div>

    <div class="details-info-box">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-price"><?php echo number_format($product['price'], 2); ?> SAR</p>
        
        <div class="description-text">
            <p><?php echo htmlspecialchars($product['description']); ?></p>
        </div>

        <p class="stock-info">Available Stock: <?php echo $product['quantity']; ?></p>

        <form method="POST" action="add_to_cart.php" id="addToCartForm">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <div class="action-row">
                <input id="qty" name="quantity" type="number" value="1" min="1" max="<?php echo $product['quantity']; ?>" class="qty-input">
                <button type="submit" class="btn-add">Add to Cart</button>
            </div>
        </form>

        <div class="help-guide-box">
            <h3>💡 Help & Guide:</h3>
            <p>
                <?php
                $category = $product['category'];
                if($category == "Coffee Machines"){
                    echo "Clean the machine regularly and use filtered water for the best coffee quality.";
                } elseif($category == "Coffee Grinders"){
                    echo "Adjust the grind size depending on your brewing method for perfect extraction.";
                } elseif($category == "Brewing Tools"){
                    echo "Use precise measurements and proper brewing temperature for better taste.";
                } elseif($category == "Coffee Filters"){
                    echo "Rinse paper filters before use to remove paper taste and improve flavor.";
                } else {
                    echo "Enjoy your premium coffee experience ☕";
                }
                ?>
            </p>
        </div>
    </div>
</main>

<?php if($similar_products->num_rows > 0): ?>
<section class="container similar-products-section">
    <h2>You May Also Like</h2>
    <div class="similar-products-row">
        <?php while($similar = $similar_products->fetch_assoc()): ?>
            <div class="similar-product-card">
                <img src="images/<?php echo htmlspecialchars(trim($similar['image'])); ?>" alt="<?php echo htmlspecialchars($similar['name']); ?>">
                <h3><?php echo htmlspecialchars($similar['name']); ?></h3>
                <p class="price"><?php echo number_format($similar['price'], 2); ?> SAR</p>
                <a href="product_detail.php?id=<?php echo $similar['product_id']; ?>" class="view-btn">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>

<footer>
    <p>© 2026 CoffeeTools Store - All Rights Reserved</p>
</footer>

<script>
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    let qty = parseInt(document.getElementById('qty').value);
    let max = parseInt(document.getElementById('qty').getAttribute('max'));
    
    if(qty < 1 || isNaN(qty)) {
        e.preventDefault();
        alert('Please enter a valid quantity.');
    } else if(qty > max) {
        e.preventDefault();
        alert('Sorry, only ' + max + ' units available in stock.');
    }
});
</script>

</body>
</html>