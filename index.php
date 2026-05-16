<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee Store</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function viewProduct(id) {
            window.location.href = 'product_detail.php?id=' + id;
        }
    </script>
</head>

<body>

<header>
    
<div class="top-bar">
     Free Shipping | ☕ Premium Coffee Tools
</div>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>

        <form method="GET" action="index.php" style="display:inline;">
            <input type="text" name="search" placeholder="Search..." class="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        </form>

        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admin_login.php">Admin</a></li>
            <li>
                <li><a href="past_order.php">My Purchases</a></li> 
                <a href="cart.php">🛒 
                    <span class="badge">
                        <?php 
                            $count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                            echo $count;
                        ?>
                    </span>
                </a>
            </li>
            <li><a href="help.php">Help</a></li>
                        <li><a href="login.php">login</a></li> 

        </ul>
    </nav>
</header>

<section class="hero">
    <h1>Upgrade Your Coffee Experience</h1>
    <p>Everything you need for perfect coffee ☕</p>
    <a href="#products" class="btn">Shop Now</a>
</section>

<section id="products" class="products container">
    <h2>All Products</h2>

<?php
$search_query = "";
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $search_query = " WHERE name LIKE '%$s%' OR category LIKE '%$s%'";
}

$sql = "SELECT * FROM products $search_query ORDER BY category, name";
$result = mysqli_query($conn, $sql);

$current_category = "";

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        if($current_category != $row['category']) {
            if($current_category != "") echo "</div>";
            $current_category = $row['category'];
            echo "<h3 class='category-title'>{$current_category}</h3>";
            echo "<div class='product-grid'>";
        }

        echo "<div class='card' onclick='viewProduct({$row['product_id']})' style='cursor:pointer;'>";
        echo "<img src='images/{$row['image']}' class='index-prod-img' alt='Product Image'>";
        echo "<h3>{$row['name']}</h3>";
        echo "<p class='price'>{$row['price']} SAR</p>";
        echo "<a href='product_detail.php?id={$row['product_id']}'><button>View</button></a>";
        echo "</div>";
    }
    echo "</div>";
} else {
    echo "<p style='text-align:center; padding:20px;'>No products found.</p>";
}
?>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>