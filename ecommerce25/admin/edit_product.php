<?php
// Session start karo
session_start();

// Check admin logged in hai ya nahi
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Database connection
require_once '../includes/db.php';

$success = '';
$error = '';
$product = null;

// URL se product ID lo
if(isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Product ki details fetch karo
    $query = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}

// Agar form submit hua (UPDATE request)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    $image_path = $product['image'];  // Purani image by default
    
    // Check karo ki nayi image upload hui hai ya nahi
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_size = $_FILES['image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($file_ext, $allowed_extensions)) {
            if($file_size < 5242880) {
                $new_filename = time() . '_' . $file_name;
                $upload_path = '../uploads/' . $new_filename;
                
                if(move_uploaded_file($file_tmp, $upload_path)) {
                    // Purani image delete karo
                    if(!empty($product['image']) && file_exists('../' . $product['image'])) {
                        unlink('../' . $product['image']);
                    }
                    // Nayi image path set karo
                    $image_path = 'uploads/' . $new_filename;
                }
            } else {
                $error = "Image size should be less than 5MB!";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed!";
        }
    }
    
    // Agar koi error nahi hai to product update karo
    if(empty($error)) {
        $update_query = "UPDATE products SET 
                        name='$name', 
                        price='$price', 
                        description='$description', 
                        image='$image_path', 
                        category='$category', 
                        stock='$stock' 
                        WHERE id='$product_id'";
        
        if (mysqli_query($conn, $update_query)) {
            $success = "Product updated successfully! Redirecting...";
            header("refresh:2;url=index.php");
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        /* Same styling as add_product.php */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 5px;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        input[type="file"] {
            padding: 10px;
            cursor: pointer;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 12px;
        }
        
        .current-image {
            margin-top: 10px;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        
        .current-image img {
            max-width: 150px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.4);
        }
        
        .btn-back {
            background: #95a5a6;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-back:hover {
            background: #7f8c8d;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✏️ Edit Product</h1>
        <a href="index.php">← Back to Dashboard</a>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Edit Product Details</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Edit Form - enctype zaroori hai file upload ke liye -->
            <form method="POST" action="" enctype="multipart/form-data">
                
                <!-- Product Name - Purani value pre-filled -->
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                </div>
                
                <!-- Product Price -->
                <div class="form-group">
                    <label>Price (₹) *</label>
                    <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
                </div>
                
                <!-- Product Category -->
                <div class="form-group">
                    <label>Category *</label>
                    <input type="text" name="category" value="<?php echo $product['category']; ?>" required>
                </div>
                
                <!-- Product Stock -->
                <div class="form-group">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
                </div>
                
                <!-- Product Image - Optional (nayi image upload karna optional hai) -->
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" accept="image/*">
                    <small>Leave empty to keep current image. Allowed: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                    
                    <!-- Current image dikhao -->
                    <?php if($product['image']): ?>
                        <div class="current-image">
                            <strong>Current Image:</strong>
                            <br>
                            <img src="../<?php echo $product['image']; ?>" alt="Current Product Image">
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Description -->
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required><?php echo $product['description']; ?></textarea>
                </div>
                
                <!-- Buttons -->
                <div class="btn-group">
                    <a href="index.php" class="btn-back">Cancel</a>
                    <button type="submit" class="btn-submit">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
