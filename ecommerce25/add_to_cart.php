<?php
session_start();
include 'includes/db.php';

if (isset($_POST['product_id'])) {
  $product_id = intval($_POST['product_id']);
  $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id LIMIT 1");
  if (mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = array(); }
    if (isset($_SESSION['cart'][$product_id])) {
      $_SESSION['cart'][$product_id]['quantity'] += 1;
    } else {
      $_SESSION['cart'][$product_id] = array(
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => 1,
        'stock' => $product['stock']
      );
    }
    header('Location: cart.php');
    exit();
  }
}
header('Location: index.php?error=invalid');
exit();
?>
