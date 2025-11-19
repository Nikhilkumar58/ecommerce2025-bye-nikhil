<?php
// Session start karo
session_start();

// Check karo ki admin logged in hai ya nahi
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Database connection
require_once '../includes/db.php';

// URL se product ID lo (?id=5 wali)
if(isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Pehle product ki image path lo (image file delete karne ke liye)
    $query = "SELECT image FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $image_path = '../' . $product['image'];
        
        // Agar image file exist karti hai to delete karo
        if(file_exists($image_path) && !empty($product['image'])) {
            unlink($image_path);  // File ko permanently delete kar do
        }
        
        // Ab database se product delete karo
        $delete_query = "DELETE FROM products WHERE id = '$product_id'";
        
        if(mysqli_query($conn, $delete_query)) {
            // Success - dashboard pe redirect karo
            header('Location: index.php?deleted=success');
            exit();
        } else {
            // Error - dashboard pe redirect with error message
            header('Location: index.php?deleted=error');
            exit();
        }
    } else {
        // Product nahi mila
        header('Location: index.php?deleted=notfound');
        exit();
    }
} else {
    // ID nahi mili URL mein
    header('Location: index.php');
    exit();
}

mysqli_close($conn);
?>
