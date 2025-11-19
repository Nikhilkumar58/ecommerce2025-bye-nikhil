<?php
session_start();
include 'includes/db.php';
if(!isset($_SESSION['cart'])) { $_SESSION['cart'] = array(); }
$query = "SELECT * FROM products WHERE stock > 0 ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Bhawani Vastraly - Home</title>
<style>
body{background:#f8faff;margin:0;font-family:"Segoe UI",Tahoma,Verdana,sans-serif;}
/* ---- NAVBAR ---- */
.top-nav{background:#fff;box-shadow:0 2px 10px #d7dffa6e;padding:14px 18px;position:sticky;top:0;z-index:990;display:flex;align-items:center;justify-content:space-between;}
.logo{color:#6d68fb;font-weight:800;font-size:1.6rem;letter-spacing:1px;margin-right:17px;cursor:pointer;}
.nav-center{display:flex;align-items:center;width:100%;}
.search-box{flex:1;max-width:340px;background:#f3f4fa;border-radius:40px;overflow:hidden;margin-left:23px;margin-right:15px;}
.search-box form{display:flex;}
.search-box input[type="text"]{border:none;padding:9px 19px 9px 16px;flex:1;font-size:16px;outline:none;background:transparent;}
.search-box button{background:#6d68fb;border:none;color:#fff;padding:8px 15px;font-size:1.08rem;border-top-right-radius:40px;border-bottom-right-radius:40px;cursor:pointer;}
.nav-links-hamburger{display:flex;align-items:center;gap:13px;}
.cart-btn{background:#6d68fb;color:white;border-radius:40px;font-weight:700;padding:7px 16px;border:none;margin-left:10px;font-size:1.06rem;box-shadow:0 0 7px #9facfe69;cursor:pointer;}
.hamburger{display:none;flex-direction:column;gap:6px;cursor:pointer;margin-left:11px;}
.hamburger span{width:30px;height:3px;background:#6d68fb;display:block;border-radius:2px;}
.nav-menu-mobile{display:none;position:fixed;left:0;top:0;width:220px;height:100vh;background:#fff;box-shadow:2px 0 16px #d9e0fc8c;padding:25px 0 15px 19px;z-index:1600;flex-direction:column;gap:12px;transition:transform .23s;}
.nav-menu-mobile a{color:#3a3895;display:block;margin-bottom:13px;font-weight:500;font-size:1.11rem;text-decoration:none;}
.nav-menu-mobile .close-btn{background:none;border:none;font-size:1.6rem;color:#8177f5;align-self:flex-end;cursor:pointer;margin-bottom:11px;}
@media(max-width:800px){
  .nav-links-hamburger{display:none;}
  .hamburger{display:flex;}
  .search-box{max-width:99vw;margin-left:0;}
}
@media(max-width:600px){
  .top-nav{flex-direction:column;align-items:stretch;gap:6px;}
}

/* ---- SLIDER ---- */
.slider-section{width:100%;max-width:1050px;margin:18px auto 24px auto;overflow:hidden;border-radius:18px;box-shadow:0 8px 20px #8ea0ff22;background:#f8faff;}
.slider-wrapper{display:flex;width:400%;animation:slide 12s infinite linear;}
.slider-img{flex:1 0 100%;width:100%;height:260px;object-fit:cover;border-radius:18px;transition:0.3s;}
@keyframes slide {
  0%,20% {margin-left:0;}
  25%,45% {margin-left:-100%;}
  50%,70% {margin-left:-200%;}
  75%,95% {margin-left:-300%;}
  100% {margin-left:0;}
}
@media(max-width:800px){
  .slider-img{height:140px;}
  .slider-section{max-width:98%;}
}

/* ---- PRODUCTS GRID ---- */
.product-grid{max-width:1200px;margin:20px auto 60px;padding:0 15px;display:grid;gap:18px;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));}
.product-card{background:#fff;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.07);padding:12px;display:flex;flex-direction:column;position:relative;transition:transform 0.25s;min-height:260px;}
.product-card:hover{transform:translateY(-4px);box-shadow:0 8px 20px rgba(102,126,234,0.3);}
.product-img{height:160px;object-fit:contain;border-radius:10px;margin-bottom:10px;width:100%;display:block;}
.product-title{font-weight:600;font-size:16px;color:#222;margin-bottom:6px;line-height:1.1;min-height:38px;}
.product-pricing{display:flex;align-items:center;gap:8px;margin-bottom:10px;}
.product-price{font-weight:700;font-size:18px;color:#111;}
.add-btn{position:absolute;bottom:12px;right:12px;background:#ffe033;color:#222;border:none;width:34px;height:34px;border-radius:50%;font-size:22px;display:flex;justify-content:center;align-items:center;cursor:pointer;box-shadow:0 2px 6px #ddd;transition:background 0.2s;}
.add-btn:hover{background:#ffbb00;}
@media(max-width:480px){
  .product-grid{grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:14px;}
  .product-title{font-size:14px;min-height:46px;}
}

/* ---- FOOTER ---- */
footer{background:#23232f;color:#eee;padding:0;margin-top:auto;font-size:15px;}
.footer-flex{max-width:720px;margin:auto;padding:23px 7px 13px 7px;display:flex;flex-direction:column;align-items:center;gap:15px;}
.footer-brand{font-weight:700;color:#fff;font-size:21px;margin-bottom:3px;letter-spacing:.7px;}
.footer-links{display:flex;gap:28px;flex-wrap:wrap;justify-content:center;font-size:16px;}
.footer-links a{color:#bcbcd6;text-decoration:none;margin:0 11px;transition:.2s;}
.footer-links a:hover{color:#fff;}
.footer-bar{background:#191925;color:#bbb;text-align:center;padding:11px 0;font-size:14px;}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="top-nav">
  <span class="logo" onclick="location.href='index.php'">Bhawani Vastraly</span>
  <div class="nav-center">
    <div class="search-box">
      <form action="search.php" method="get"><input type="text" name="q" placeholder="Search for products..." /><button type="submit">🔍</button></form>
    </div>
    <div class="nav-links-hamburger">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="trackorder.php">Track Order</a>
      <a href="return_request.php">Return</a>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
      <a href="admin/login.php">Admin</a>
      <?php if(isset($_SESSION['user'])): ?>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
      <?php endif; ?>
      <button class="cart-btn" onclick="location.href='cart.php';">🛒 Cart</button>
    </div>
    <div class="hamburger" onclick="event.stopPropagation();document.getElementById('mobileMenu').style.display='flex'">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>
<div class="nav-menu-mobile" id="mobileMenu">
  <button class="close-btn" onclick="document.getElementById('mobileMenu').style.display='none';event.stopPropagation();">&times;</button>
  <a href="index.php">Home</a>
  <a href="about.php">About</a>
  <a href="contact.php">Contact</a>
  <a href="trackorder.php">Track Order</a>
  <a href="return_request.php">Return</a>
  <a href="register.php">Register</a>
  <a href="login.php">Login</a>
  <a href="admin/login.php">Admin</a>
  <?php if(isset($_SESSION['user'])): ?>
    <a href="profile.php">My Profile</a>
    <a href="logout.php">Logout</a>
  <?php endif; ?>
  <a href="cart.php" style="color:#fff; background:#6d68fb; border-radius:7px; padding:6px 17px;">🛒 Cart</a>
</div>
<script>
document.addEventListener("click",function(e){
 let menu=document.getElementById("mobileMenu");
 if(menu.style.display==='flex' && !menu.contains(e.target) && !e.target.classList.contains('hamburger')){
   menu.style.display='none';
 }
});
</script>
<!-- END NAVBAR -->

<!-- SLIDER -->
<div class="slider-section">
  <div class="slider-wrapper">
    <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?fit=crop&w=700&q=80" class="slider-img" alt="Saree Shopping 1">
    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&w=700&q=80" class="slider-img" alt="Saree Shopping 2">
    <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?fit=crop&w=700&q=80" class="slider-img" alt="Saree Shopping 3">
    <img src="https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?fit=crop&w=700&q=80" class="slider-img" alt="Saree Shopping 4">
  </div>
</div>

<!-- PRODUCTS -->
<main>
  <section class="product-grid">
    <?php while($product = mysqli_fetch_assoc($result)): ?>
      <div class="product-card">
        <a href="product.php?id=<?php echo $product['id']; ?>">
          <img class="product-img" src="<?php echo !empty($product['image']) ? $product['image'] : 'images/default.png'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
          <p class="product-title"><?php echo htmlspecialchars($product['name']); ?></p>
        </a>
        <div class="product-pricing">
          <span class="product-price">₹<?php echo number_format($product['price']); ?></span>
        </div>
        <form action="add_to_cart.php" method="post">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <button type="submit" class="add-btn">+</button>
        </form>
      </div>
    <?php endwhile; ?>
  </section>
</main>

<!-- FOOTER (centered) -->
<footer>
  <div class="footer-flex">
    <div class="footer-brand">MyShop</div>
    <div>MyShop is your favorite place to shop online with best deals and fast delivery.</div>
    <div class="footer-links">
      <a href="index.php">Home</a>
      <a href="contact.php">Contact</a>
      <a href="privacy_policy.php">Privacy Policy</a>
      <a href="fffff.php">FAQ</a>
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>
  </div>
  <div class="footer-bar">&copy; 2025 Bhawani Vastraly. All rights reserved.</div>
</footer>
</body>
</html>
