<?php
// Session start karna zaroori hai - ye admin logged in hai ya nahi check karne ke liye
session_start();

// Agar admin logged in nahi hai, to use login page pe bhej do
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');  // Redirect to login page
    exit();  // Script ko yahan rok do
}

// Database connection file include karo
require_once '../includes/db.php';

// Database se saare products fetch karo (latest pehle dikhenge - DESC order mein)
$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);  // Query run karo
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Basic reset - saare elements ka margin aur padding 0 kar do */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Body ka background aur font set karo */
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        /* Header bar - top pe admin name aur logout button ke liye */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;  /* Left-right spacing */
            align-items: center;  /* Vertically center */
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        /* Logout link ki styling */
        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 5px;
        }
        
        /* Main container - content ko center mein rakhne ke liye */
        .container {
            max-width: 1200px;
            margin: 30px auto;  /* Auto margin se center ho jayega */
            padding: 0 20px;
        }
        
        /* Top bar - "Manage Products" heading aur "Add Product" button ke liye */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        /* Button styling */
        .btn {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .btn:hover {
            background: #5568d3;  /* Hover pe thoda dark */
        }
        
        /* Table styling */
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Table cells ka padding */
        th, td {
            padding: 15px;
            text-align: left;
        }
        
        /* Table header styling */
        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        
        /* Alternate rows ko different color (zebra striping) */
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        /* Product image ko chhota aur round corners */
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;  /* Image ko fit kar do without stretching */
            border-radius: 5px;
        }
        
        /* Edit aur Delete buttons ki styling */
        .actions a {
            padding: 6px 12px;
            margin-right: 5px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
        }
        
        .edit-btn {
            background: #3498db;  /* Blue color */
            color: white;
        }
        
        .delete-btn {
            background: #e74c3c;  /* Red color */
            color: white;
        }
        
        /* Jab koi product nahi hai to ye message */
        .no-products {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <!-- Top header bar -->
    <div class="header">
        <h1>🛒 Admin Dashboard</h1>
        <div>
            <!-- Admin ka naam show karo (session se) -->
            <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span> | 
            <!-- Logout link -->
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Main content container -->
    <div class="container">
        <!-- Top bar with heading and add button -->
        <div class="top-bar">
            <h2>Manage Products</h2>
            <!-- Add new product button -->
            <a href="add_product.php" class="btn">+ Add New Product</a>
            <a href="orders.php" class="btn" style="background: #e67e22;">📦 Manage Orders</a>
 <a href="view_returns.php" class="btn">+Return manage </a>
 <a href="view_users.php" class="btn">All user  </a>
        </div>

        <!-- Products table -->
        <table>
            <thead>
                <tr>
                    <!-- Table headers -->
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock</th>  <!-- Stock column -->
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Check karo ki database mein products hain ya nahi
                if (mysqli_num_rows($result) > 0) {
                    // Har ek product ko loop karke display karo
                    while ($product = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <!-- Product ID -->
                            <td><?php echo $product['id']; ?></td>
                            
                            <!-- Product Image - UPDATED PATH -->
                            <td>
                                <?php if($product['image']): ?>
                                    <!-- Image path mein ../ add kiya (parent directory ke liye) -->
                                    <img src="../<?php echo $product['image']; ?>" class="product-img" alt="<?php echo $product['name']; ?>">
                                <?php else: ?>
                                    <!-- Nahi to placeholder image dikhao -->
                                    <img src="https://via.placeholder.com/60" class="product-img" alt="No Image">
                                <?php endif; ?>
                            </td>
                            
                            <!-- Product Name -->
                            <td><?php echo $product['name']; ?></td>
                            
                            <!-- Product Price (formatted with comma) -->
                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                            
                            <!-- Product Category -->
                            <td><?php echo $product['category']; ?></td>
                            
                            <!-- STOCK COLUMN with color coding -->
                            <td>
                                <?php 
                                // Agar stock 0 hai to red color mein "Out of Stock" dikhao
                                if($product['stock'] == 0): 
                                ?>
                                    <span style="color: red; font-weight: bold;">Out of Stock</span>
                                <?php 
                                // Agar stock 5 se kam hai to orange warning dikhao
                                elseif($product['stock'] < 5): 
                                ?>
                                    <span style="color: orange; font-weight: bold;"><?php echo $product['stock']; ?> (Low)</span>
                                <?php 
                                // Normal stock hai to green mein dikhao
                                else: 
                                ?>
                                    <span style="color: green; font-weight: bold;"><?php echo $product['stock']; ?></span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Product Description (first 50 characters only) -->
                            <td><?php echo substr($product['description'], 0, 50); ?>...</td>
                            
                            <!-- Action buttons - Edit aur Delete -->
                            <td class="actions">
                                <!-- Edit button - product ki ID pass karo URL mein -->
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="edit-btn">Edit</a>
                                
                                <!-- Delete button - confirmation alert ke saath -->
                                <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    // Agar koi product nahi hai to ye message dikhao (8 columns kyunki ab stock bhi hai)
                    echo '<tr><td colspan="8" class="no-products">No products found. Add your first product!</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Database connection close karo (good practice)
mysqli_close($conn);
?>
