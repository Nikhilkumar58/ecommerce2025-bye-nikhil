<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    if(!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $success = "Thank you! We'll get back to you soon.";
    } else {
        $error = "Please fill all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - bhawanivastraly</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh; 
        }
        
        /* Navbar - Same as About */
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
        .contact-hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 40px; border-radius: 25px; text-align: center; margin-bottom: 50px; box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3); position: relative; overflow: hidden; }
        .contact-hero::before { content: ''; position: absolute; top: -50%; right: -50%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .contact-hero h1 { font-size: 52px; color: white; margin-bottom: 20px; position: relative; z-index: 1; font-weight: 800; }
        .contact-hero p { font-size: 22px; color: rgba(255,255,255,0.95); position: relative; z-index: 1; }
        
        /* Contact Content */
        .contact-content { display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; }
        
        /* Contact Form */
        .contact-form { background: white; padding: 50px; border-radius: 25px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .contact-form h2 { font-size: 32px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 30px; font-weight: 700; }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; color: #333; font-size: 15px; }
        .form-group input,
        .form-group textarea { width: 100%; padding: 15px; border: 2px solid #e8eef5; border-radius: 12px; font-size: 16px; font-family: inherit; transition: all 0.3s; }
        .form-group input:focus,
        .form-group textarea:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1); }
        .form-group textarea { resize: vertical; min-height: 140px; }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 18px 40px; border-radius: 30px; font-size: 17px; font-weight: 700; cursor: pointer; width: 100%; transition: all 0.3s; box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4); }
        
        /* Contact Info */
        .contact-info { display: flex; flex-direction: column; gap: 25px; }
        .info-card { background: white; padding: 35px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s; }
        .info-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
        .info-card h3 { font-size: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 15px; font-weight: 700; }
        .info-card p { font-size: 16px; color: #555; line-height: 1.8; }
        
        /* Messages */
        .success-msg { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 18px 25px; border-radius: 15px; margin-bottom: 25px; font-weight: 600; box-shadow: 0 10px 25px rgba(72, 187, 120, 0.3); }
        .error-msg { background: linear-gradient(135deg, #fc8181 0%, #f56565 100%); color: white; padding: 18px 25px; border-radius: 15px; margin-bottom: 25px; font-weight: 600; box-shadow: 0 10px 25px rgba(252, 129, 129, 0.3); }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contact-hero h1 { font-size: 36px; }
            .contact-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛒Bhawani Vastraly</h1>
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
        <div class="contact-hero">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you! Get in touch with us</p>
        </div>

        <div class="contact-content">
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                
                <?php if($success): ?>
                    <div class="success-msg">âœ… <?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="error-msg">âš ï¸ <?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" required placeholder="Enter your name">
                    </div>
                    
                    <div class="form-group">
                        <label>Your Email *</label>
                        <input type="email" name="email" required placeholder="Enter your email">
                    </div>
                    
                    <div class="form-group">
                        <label>Subject *</label>
                        <input type="text" name="subject" required placeholder="Enter subject">
                    </div>
                    
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" required placeholder="Enter your message"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>

            <div class="contact-info">
                <div class="info-card">
                    <h3>📧 Email</h3>
                    <p>support@bhawanivastraly.com<br>info@bhawanivastraly.com</p>
                </div>
                
                <div class="info-card">
                    <h3>📞 Phone</h3>
                    <p>+91-8181812197<br>+91-8181812197</p>
                </div>
                
                <div class="info-card">
                    <h3>📍 Address</h3>
                    <p>Imambara Chaurha Near BUPB BANK Rudraur<br>Uttar Pradesh, India - 27424</p>
                </div>
                
                <div class="info-card">
                    <h3>🕐Business Hours</h3>
                    <p>Mon - Sat: 9AM - 8PM<br>Sunday: 10AM - 6PM</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>