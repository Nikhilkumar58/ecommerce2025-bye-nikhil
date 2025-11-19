<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    exit('Unauthorized');
}
include('../includes/db.php');

if(isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    
    $order_query = "SELECT * FROM orders WHERE id = $order_id";
    $order_result = mysqli_query($conn, $order_query);
    $order = mysqli_fetch_assoc($order_result);
    
    if($order) {
        echo "<h2>Order #" . $order['id'] . " Details</h2>";
        echo "<hr style='margin: 20px 0;'>";
        
        echo "<h3>📋 Customer Information</h3>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($order['customer_name']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($order['customer_email']) . "</p>";
        echo "<p><strong>Phone:</strong> " . htmlspecialchars($order['customer_phone']) . "</p>";
        echo "<p><strong>Address:</strong><br>" . nl2br(htmlspecialchars($order['customer_address'])) . "</p>";
        echo "<p><strong>Payment:</strong> " . $order['payment_method'] . "</p>";
        echo "<p><strong>Status:</strong> <span style='color: #e74c3c; font-weight: bold;'>" . $order['order_status'] . "</span></p>";
        echo "<p><strong>Date:</strong> " . date('d M Y, h:i A', strtotime($order['created_at'])) . "</p>";
        
        echo "<hr style='margin: 20px 0;'>";
        echo "<h3>📦 Ordered Products</h3>";
        
        $items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
        $items_result = mysqli_query($conn, $items_query);
        
        echo "<table border='1' style='width:100%; border-collapse: collapse; margin-top: 20px;'>";
        echo "<tr style='background: #667eea; color: white;'>
                <th style='padding: 10px;'>Product</th>
                <th style='padding: 10px;'>Price</th>
                <th style='padding: 10px;'>Qty</th>
                <th style='padding: 10px;'>Subtotal</th>
              </tr>";
        
        while($item = mysqli_fetch_assoc($items_result)) {
            echo "<tr>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($item['product_name']) . "</td>";
            echo "<td style='padding: 10px;'>₹" . number_format($item['product_price'], 2) . "</td>";
            echo "<td style='padding: 10px; text-align: center;'>" . $item['quantity'] . "</td>";
            echo "<td style='padding: 10px; font-weight: bold;'>₹" . number_format($item['subtotal'], 2) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<h3 style='text-align: right; margin-top: 20px; color: #27ae60;'>Total: ₹" . number_format($order['total_amount'], 2) . "</h3>";
    }
}
?>
