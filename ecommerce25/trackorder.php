<?php
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Order - bhawanivastraly</title>
    <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      margin: 0;
      min-height: 100vh;
    }
    .track-order-form {
      max-width: 400px;
      background: #fff;
      margin: 60px auto 0 auto;
      padding: 25px 30px 18px 30px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .track-order-form label {
      font-weight: 700;
      margin-bottom: 8px;
      display: block;
      font-size: 15px;
    }
    .track-order-form input {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 14px;
      border-radius: 8px;
      border: 1.3px solid #ddd;
      font-size: 14px;
      font-family: inherit;
      box-sizing: border-box;
    }
    .track-order-form button {
      background: linear-gradient(135deg,#4776e6, #8e54e9);
      border: none;
      color: #fff;
      font-weight: 700;
      padding: 12px 0;
      border-radius: 8px;
      font-size: 16px;
      width: 100%;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.3s;
    }
    .track-order-form button:hover {
      background: linear-gradient(135deg, #8e54e9, #4776e6);
    }
    .order-details {
      max-width: 400px;
      background: #fafaff;
      padding: 18px 24px 10px 24px;
      border-radius: 15px;
      margin: 30px auto 0 auto;
      box-shadow: inset 3px 3px 10px #e6e6ff, inset -3px -3px 10px #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }
    .order-details p {
      margin-bottom: 9px;
      font-size: 15px;
    }
    .form-message {
      max-width: 400px;
      margin: 22px auto 0 auto;
      text-align: center;
      font-size: 15px;
      color: #e14444;
      background: #fff3f4;
      border-radius: 8px;
      padding: 10px 0 8px 0;
      border: 1px solid #efcace;
    }
    </style>
</head>
<body>
    <form method="POST" class="track-order-form">
        <label for="order_id">Enter Order ID to Track:</label>
        <input type="number" id="order_id" name="order_id" required placeholder="e.g. 12345">
        <button type="submit">Track Order</button>
    </form>
    <?php
    if(isset($_POST['order_id'])) {
        $order_id = intval($_POST['order_id']);
        $result = mysqli_query($conn,"SELECT * FROM orders WHERE id=$order_id");
        if($order = mysqli_fetch_assoc($result)){
            echo "<div class='order-details'>";
            echo "<p><strong>Order ID:</strong> {$order['id']}</p>";
            echo "<p><strong>Status:</strong> {$order['order_status']}</p>";
            echo "<p><strong>Total Amount:</strong> ₹{$order['total_amount']}</p>";
            echo "<p><strong>Customer:</strong> {$order['customer_name']} ({$order['customer_email']})</p>";
            echo "</div>";
        } else {
            echo "<div class='form-message'>Order not found!</div>";
        }
    }
    ?>
</body>
</html>
