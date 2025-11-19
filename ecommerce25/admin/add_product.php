<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include('../includes/db.php');

$success_message = '';
$error_message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Main image upload
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_size = $_FILES['image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($file_ext, $allowed_extensions)) {
            if($file_size <= 5242880) {
                $new_file_name = time() . '_' . $file_name;
                $upload_path = '../uploads/' . $new_file_name;
                
                if(move_uploaded_file($file_tmp, $upload_path)) {
                    $image_path = 'uploads/' . $new_file_name;
                }
            }
        }
    }
    
    // Image 2 upload
    $image2_path = '';
    if(isset($_FILES['image2']) && $_FILES['image2']['error'] == 0) {
        $file_name2 = $_FILES['image2']['name'];
        $file_tmp2 = $_FILES['image2']['tmp_name'];
        $file_size2 = $_FILES['image2']['size'];
        $file_ext2 = strtolower(pathinfo($file_name2, PATHINFO_EXTENSION));
        
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($file_ext2, $allowed_extensions)) {
            if($file_size2 <= 5242880) {
                $new_file_name2 = time() . '_2_' . $file_name2;
                $upload_path2 = '../uploads/' . $new_file_name2;
                
                if(move_uploaded_file($file_tmp2, $upload_path2)) {
                    $image2_path = 'uploads/' . $new_file_name2;
                }
            }
        }
    }
    
    // Image 3 upload
    $image3_path = '';
    if(isset($_FILES['image3']) && $_FILES['image3']['error'] == 0) {
        $file_name3 = $_FILES['image3']['name'];
        $file_tmp3 = $_FILES['image3']['tmp_name'];
        $file_size3 = $_FILES['image3']['size'];
        $file_ext3 = strtolower(pathinfo($file_name3, PATHINFO_EXTENSION));
        
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($file_ext3, $allowed_extensions)) {
            if($file_size3 <= 5242880) {
                $new_file_name3 = time() . '_3_' . $file_name3;
                $upload_path3 = '../uploads/' . $new_file_name3;
                
                if(move_uploaded_file($file_tmp3, $upload_path3)) {
                    $image3_path = 'uploads/' . $new_file_name3;
                }
            }
        }
    }
    
    // Insert into database
    $query = "INSERT INTO products (name, price, description, image, image2, image3, category, stock) 
              VALUES ('$name', '$price', '$description', '$image_path', '$image2_path', '$image3_path', '$category', '$stock')";
    
    if(mysqli_query($conn, $query)) {
        header('Location: index.php?added=success');
        exit();
    } else {
        $error_message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link rel="stylesheet" href="../includes/style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        input, textarea, select { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; }
        textarea { min-height: 100px; resize: vertical; font-family: Arial, sans-serif; }
        .btn { padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-cancel { background: #e0e0e0; color: #333; margin-left: 10px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
        .image-upload-section { border: 2px dashed #e0e0e0; padding: 20px; border-radius: 8px; background: #f9f9f9; }
        small { color: #999; display: block; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Dashboard</a>
        <h1>🛒 Add New Product</h1>
        
        <?php if($error_message): ?>
            <div style="background: #e74c3c; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <h3 style="margin-bottom: 20px; color: #667eea;">Product Details</h3>
            
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required placeholder="Enter product name">
            </div>

            <div class="form-group">
                <label>Price (₹) *</label>
                <input type="number" name="price" step="0.01" required placeholder="0.00">
            </div>

            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Home & Kitchen">Home & Kitchen</option>
                    <option value="Books">Books</option>
                    <option value="Sports">Sports</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock" required placeholder="0">
            </div>

            <div class="form-group">
                <label>Product Images (Upload 1-3 images)</label>
                <div class="image-upload-section">
                    <div style="margin-bottom: 15px;">
                        <label>Main Image * (Required)</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label>Image 2 (Optional)</label>
                        <input type="file" name="image2" accept="image/*">
                    </div>
                    
                    <div>
                        <label>Image 3 (Optional)</label>
                        <input type="file" name="image3" accept="image/*">
                    </div>
                    
                    <small>Allowed: JPG, JPEG, PNG, GIF (Max 5MB each)</small>
                </div>
            </div>

            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" required placeholder="Enter product description"></textarea>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Add Product</button>
                <a href="index.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
