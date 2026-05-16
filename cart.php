<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateQty(input, maxStock) {
            let quantity = parseInt(input.value);

            if (quantity > parseInt(maxStock)) {
                alert("Only " + maxStock + " units available in stock.");
                input.value = maxStock;
            }

            if (quantity < 1 || isNaN(quantity)) {
                input.value = 1;
            }

            input.form.submit();
        }
    </script>
</head>

<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="help.php">Help</a></li>
        </ul>
    </nav>
</header>

<section class="container" style="padding: 40px 0;">
    <div class="cart-wrapper">
        <h1 style="margin-bottom: 30px; color: #3b141c;">Your Shopping Cart</h1>

        <?php
        if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "
            <div style='text-align:center; padding:50px;'>
                <p>Your cart is empty.</p>
                <a href='index.php' class='btn-continue' style='margin-top:20px; display:inline-block;'>
                   ← Continue Shopping
                </a>
            </div>";
        } else {
            echo "<table class='cart-table'>";
            echo "
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>";
            echo "<tbody>";

            $total = 0;

            foreach($_SESSION['cart'] as $id => $qty) {
                $product_id = intval($id);
                $sql = "SELECT * FROM products WHERE product_id = $product_id";
                $result = mysqli_query($conn, $sql);
                $product = mysqli_fetch_assoc($result);

                if($product) {
                    $subtotal = $product['price'] * $qty;
                    $total += $subtotal;

                    echo "<tr>";
                    
                    echo "<td>";
                    if(!empty($product['image']) && file_exists("images/" . $product['image'])) {
                        echo "<img src='images/" . htmlspecialchars($product['image']) . "' class='cart-product-img' alt='product'>";
                    } else {
                        echo "🛍️";
                    }
                    echo "</td>";

                    echo "<td class='product-name-cell'>" . htmlspecialchars($product['name']) . "</td>";

                    echo "<td>" . number_format($product['price'], 2) . " SAR</td>";

                    echo "<td>
                        <form method='POST' action='update_cart.php'>
                            <input type='hidden' name='product_id' value='$product_id'>
                            <input type='number' name='quantity' value='$qty' min='1' max='{$product['quantity']}' class='qty-input-small' onchange='validateQty(this, {$product['quantity']})'>
                        </form>
                    </td>";

                    echo "<td>" . number_format($subtotal, 2) . " SAR</td>";

                    echo "<td>
                        <a href='remove_from_cart.php?id=$product_id' class='btn-danger-remove' onclick=\"return confirm('Remove this item?')\">
                        Remove
                        </a>
                    </td>";

                    echo "</tr>";
                }
            }

            echo "</tbody></table>";

            echo "
            <div class='cart-total-bar'>
                <div class='total-text-left'>Total: " . number_format($total, 2) . " SAR</div>
            </div>

            <div class='cart-action-bar-bottom'>
                <a href='index.php' class='btn-continue'>← Continue Shopping</a>
                <div class='right-buttons'>
                    <a href='clear_cart.php' class='btn-clear-all-gray' onclick=\"return confirm('Clear entire cart?')\">Clear Cart</a>
                    <a href='checkout.php' class='btn-checkout-green'>Proceed to Checkout →</a>
                </div>
            </div>";
        }
        ?>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>