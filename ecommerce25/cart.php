<?php
session_start();
include('includes/db.php');

// Initialize cart
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Remove product from cart
if(isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    if(isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        header('Location: cart.php?removed=success');
        exit();
    }
}

// Update quantity
if(isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if($quantity > 0) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header('Location: cart.php?updated=success');
    exit();
}

// Calculate total
$total_amount = 0;
foreach($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart  bhawanivastraly</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar h1 {
            color: #667eea;
            font-size: 28px;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-links a:hover {
            background: #667eea;
            color: white;
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .cart-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .cart-header h2 {
            font-size: 32px;
            color: #333;
        }
        
        .cart-table {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 20px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }
        
        .product-price {
            color: #27ae60;
            font-weight: bold;
            font-size: 18px;
        }
        
        .quantity-input {
            width: 70px;
            padding: 8px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            text-align: center;
            font-size: 16px;
        }
        
        .btn-remove {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-remove:hover {
            background: #c0392b;
            transform: scale(1.05);
        }
        
        .cart-summary {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            font-size: 18px;
        }
        
        .summary-row.total {
            border-top: 2px solid #dee2e6;
            margin-top: 15px;
            font-size: 24px;
            font-weight: bold;
            color: #27ae60;
        }
        
        .btn-update {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn-update:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 18px;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn-checkout:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-continue {
            background: #95a5a6;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-continue:hover {
            background: #7f8c8d;
        }
        
        .empty-cart {
            background: white;
            padding: 60px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .empty-cart h3 {
            color: #666;
            font-size: 24px;
            margin-bottom: 20px;
        }
        
        .success-msg {
            background: #27ae60;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .info-msg {
            background: #3498db;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>🛒 MyShop</h1>
        <div class="nav-links">
            <a href="index.php">← Continue Shopping</a>
            <a href="cart.php">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
        </div>
    </div>

    <div class="container">
        <div class="cart-header">
            <h2>🛒 Shopping Cart</h2>
        </div>

        <?php if(isset($_GET['updated'])): ?>
            <div class="success-msg">✅ Cart updated successfully!</div>
        <?php endif; ?>

        <?php if(isset($_GET['removed'])): ?>
            <div class="info-msg">🗑️ Product removed from cart</div>
        <?php endif; ?>

        <?php if(count($_SESSION['cart']) > 0): ?>
            <form method="POST" action="cart.php">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($_SESSION['cart'] as $product_id => $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                            ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             class="product-img"
                                             onerror="this.src='https://via.placeholder.com/80'">
                                    </td>
                                    <td>
                                        <div class="product-name">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="product-price">
                                            ₹<?php echo number_format($item['price'], 2); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               name="quantity[<?php echo $product_id; ?>]" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1" 
                                               max="<?php echo $item['stock']; ?>"
                                               class="quantity-input">
                                    </td>
                                    <td>
                                        <div class="product-price">
                                            ₹<?php echo number_format($subtotal, 2); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="cart.php?remove=<?php echo $product_id; ?>" 
                                           class="btn-remove"
                                           onclick="return confirm('Remove this product?')">
                                            🗑️ Remove
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="submit" name="update_cart" class="btn-update">
                        🔄 Update Cart
                    </button>
                </div>
            </form>

            <div class="cart-summary">
                <h3 style="margin-bottom: 20px; color: #333;">Order Summary</h3>
                <div class="summary-row">
                    <span>Items:</span>
                    <span><?php echo count($_SESSION['cart']); ?> product(s)</span>
                </div>
                <div class="summary-row total">
                    <span>Total Amount:</span>
                    <span>₹<?php echo number_format($total_amount, 2); ?></span>
                </div>
                <a href="checkout.php">
                    <button class="btn-checkout">
                        Proceed to Checkout 💳
                    </button>
                </a>
            </div>

        <?php else: ?>
            <div class="empty-cart">
                <h3>🛒 Your cart is empty!</h3>
                <p style="color: #999; margin: 20px 0;">Add some products to get started</p>
                <a href="index.php" class="btn-continue">Continue Shopping →</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
