<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - bhawanivastraly</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh; 
        }
        
        /* Navbar */
        .navbar { background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.08); position: sticky; top: 0; z-index: 1000; }
        .navbar h1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 28px; font-weight: 800; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: #333; font-weight: 600; padding: 10px 18px; border-radius: 25px; transition: all 0.3s; }
        .nav-links a:hover { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; transform: translateY(-2px); }
        .cart-btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; color: white !important; position: relative; box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .cart-count { position: absolute; top: -8px; right: -8px; background: #ff6b6b; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; }
        
        /* Container */
        .container { max-width: 1200px; margin: 0 auto; padding: 50px 20px; }
        
        /* Hero Section */
        .about-hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 40px; border-radius: 25px; text-align: center; margin-bottom: 50px; box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3); position: relative; overflow: hidden; }
        .about-hero::before { content: ''; position: absolute; top: -50%; right: -50%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .about-hero::after { content: ''; position: absolute; bottom: -50%; left: -50%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .about-hero h1 { font-size: 52px; color: white; margin-bottom: 20px; position: relative; z-index: 1; font-weight: 800; }
        .about-hero p { font-size: 22px; color: rgba(255,255,255,0.95); line-height: 1.6; position: relative; z-index: 1; max-width: 700px; margin: 0 auto; }
        
        /* Content Cards */
        .content-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-bottom: 50px; }
        .content-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s; }
        .content-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0,0,0,0.12); }
        .content-card h2 { font-size: 28px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 20px; font-weight: 700; }
        .content-card p { font-size: 16px; color: #555; line-height: 1.8; margin-bottom: 15px; }
        
        /* Features Grid */
        .features-section { background: white; padding: 60px 40px; border-radius: 25px; margin-bottom: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .features-section h2 { font-size: 38px; text-align: center; margin-bottom: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .feature-card { padding: 35px 25px; border-radius: 20px; text-align: center; transition: all 0.3s; background: linear-gradient(135deg, rgba(102,126,234,0.05) 0%, rgba(118,75,162,0.05) 100%); border: 2px solid rgba(102,126,234,0.1); }
        .feature-card:hover { transform: translateY(-10px); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-color: transparent; }
        .feature-card:hover .feature-icon { transform: scale(1.2) rotate(10deg); }
        .feature-card:hover h3, .feature-card:hover p { color: white; }
        .feature-icon { font-size: 52px; margin-bottom: 20px; transition: all 0.3s; }
        .feature-card h3 { font-size: 22px; color: #333; margin-bottom: 12px; font-weight: 700; transition: color 0.3s; }
        .feature-card p { font-size: 15px; color: #666; line-height: 1.6; transition: color 0.3s; }
        
        /* Stats Section */
        .stats-section { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 50px; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 50px 30px; border-radius: 20px; text-align: center; color: white; box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3); transition: all 0.3s; }
        .stat-card:hover { transform: translateY(-10px) scale(1.05); box-shadow: 0 20px 50px rgba(102, 126, 234, 0.4); }
        .stat-card h3 { font-size: 52px; font-weight: 800; margin-bottom: 15px; }
        .stat-card p { font-size: 18px; opacity: 0.95; font-weight: 500; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .about-hero h1 { font-size: 36px; }
            .about-hero p { font-size: 18px; }
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛒 bhawanivastraly</h1>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="cart.php" class="cart-btn">
                🛒 Cart
                <?php 
                $cart_count = count($_SESSION['cart']);
                if($cart_count > 0) echo "<span class='cart-count'>$cart_count</span>";
                ?>
            </a>
            <a href="admin/login.php">Admin</a>
        </div>
    </div>

    <div class="container">
        <div class="about-hero">
            <h1>About bhawanivastraly</h1>
            <p>Your trusted partner for quality products and exceptional service since day one</p>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <h2>Our Story</h2>
                <p>Welcome to <strong>MyShop</strong> - your one-stop destination for quality products! Founded with a vision to make online shopping easy and accessible, we've grown into a trusted e-commerce platform.</p>
                <p>Our journey began with a simple idea: provide the best products at competitive prices with exceptional service.</p>
            </div>

            <div class="content-card">
                <h2>Our Mission</h2>
                <p>To revolutionize online shopping by offering quality products, exceptional customer service, and a seamless shopping experience from browsing to delivery.</p>
                <p>We strive to exceed customer expectations every single day.</p>
            </div>

            <div class="content-card">
                <h2>Our Vision</h2>
                <p>To become the most trusted and preferred e-commerce platform where customers find everything they need with confidence and convenience.</p>
                <p>Building lasting relationships through quality and trust.</p>
            </div>
        </div>

        <div class="features-section">
            <h2>Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Quality Products</h3>
                    <p>Only the best from trusted manufacturers</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Best Prices</h3>
                    <p>Competitive pricing & amazing deals</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3>Fast Delivery</h3>
                    <p>Quick shipping to your doorstep</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Shopping</h3>
                    <p>100% safe & protected transactions</p>
                </div>
            </div>
        </div>

        <div class="stats-section">
            <div class="stat-card">
                <h3>10,000+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-card">
                <h3>5,000+</h3>
                <p>Products</p>
            </div>
            <div class="stat-card">
                <h3>50+</h3>
                <p>Categories</p>
            </div>
            <div class="stat-card">
                <h3>24/7</h3>
                <p>Support</p>
            </div>
        </div>
    </div>
</body>
</html>
