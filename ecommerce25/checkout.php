<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header('Location: cart.php');
    exit();
}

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
    <title>Checkout</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .navbar { background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar h1 { color: #667eea; }
        .navbar a { color: #333; text-decoration: none; padding: 8px 15px; }
        .container { max-width: 1200px; margin: 40px auto; padding: 20px; display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        .checkout-form, .order-summary { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; }
        input, textarea, select { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; }
        textarea { min-height: 100px; }
        .btn-place-order { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 15px; border-radius: 25px; cursor: pointer; font-weight: 600; font-size: 18px; width: 100%; margin-top: 20px; }
        .order-item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #e0e0e0; }
        .summary-row { display: flex; justify-content: space-between; padding: 15px 0; }
        .summary-row.total { border-top: 2px solid #e0e0e0; font-size: 24px; font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛒 @bhawanivastraly</h1>
        <a href="cart.php">← Back to Cart</a>
    </div>

    <div class="container">
        <div class="checkout-form">
            <h2>📋 Billing Details</h2>
            <form action="place_order.php" method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="customer_name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="customer_email" required>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="tel" name="customer_phone" required>
                </div>
                <div class="form-group">
                    <label>Address *</label>
                    <textarea name="customer_address" required></textarea>
                </div>
                <div class="form-group">
                    <label>Payment Method *</label>
                    <select name="payment_method" required>
                        <option value="COD">Cash on Delivery</option>
                        <option value="Online">Online Payment</option>
                    </select>
                </div>
                <button type="submit" class="btn-place-order">🎉 Place Order</button>
            </form>
        </div>

        <div class="order-summary">
            <h2>📦 Order Summary</h2>
            <?php foreach($_SESSION['cart'] as $item): ?>
                <div class="order-item">
                    <div><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</div>
                    <div>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </div>
            <?php endforeach; ?>
            <div class="summary-row total">
                <span>Total:</span>
                <span>₹<?php echo number_format($total_amount, 2); ?></span>
            </div>
        </div>
    </div>
</body>
</html>


