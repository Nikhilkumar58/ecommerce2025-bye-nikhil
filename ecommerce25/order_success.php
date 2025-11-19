<?php
session_start();
if(!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit();
}
$order_id = intval($_GET['order_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .success-container { background: white; padding: 60px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; max-width: 500px; }
        .success-icon { font-size: 80px; margin-bottom: 20px; }
        h1 { color: #27ae60; margin-bottom: 15px; }
        .order-number { background: #f0f0f0; padding: 15px; border-radius: 10px; margin: 20px 0; font-size: 20px; font-weight: bold; }
        .btn-home { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; padding: 15px 40px; border-radius: 25px; display: inline-block; margin-top: 20px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">🎉</div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your order</p>
        <div class="order-number">Order ID: #<?php echo $order_id; ?></div>
        <p style="color: #999; margin: 20px 0;">We will contact you soon</p>
        <a href="index.php" class="btn-home">Continue Shopping 🛒</a>
    </div>
</body>
</html>
