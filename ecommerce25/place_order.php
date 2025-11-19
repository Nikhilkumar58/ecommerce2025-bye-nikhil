<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header('Location: cart.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $customer_address = mysqli_real_escape_string($conn, $_POST['customer_address']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    $total_amount = 0;
    foreach($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    $order_query = "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, payment_method) 
                    VALUES ('$customer_name', '$customer_email', '$customer_phone', '$customer_address', '$total_amount', '$payment_method')";
    
    if(mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);
        
        foreach($_SESSION['cart'] as $product_id => $item) {
            $product_name = mysqli_real_escape_string($conn, $item['name']);
            $product_price = $item['price'];
            $quantity = $item['quantity'];
            $subtotal = $product_price * $quantity;
            
            $item_query = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) 
                          VALUES ('$order_id', '$product_id', '$product_name', '$product_price', '$quantity', '$subtotal')";
            mysqli_query($conn, $item_query);
            
            $update_stock = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
            mysqli_query($conn, $update_stock);
        }
        
        $_SESSION['cart'] = array();
        header('Location: order_success.php?order_id=' . $order_id);
        exit();
    }
}
?>
