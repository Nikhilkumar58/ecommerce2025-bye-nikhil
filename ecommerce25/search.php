<?php
session_start();
include 'includes/db.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if($keyword == '') {
    $result = false;
} else {
    $query = "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%' ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Search - search</title>
<!-- ==== CSS BELOW IS SAME AS INDEX.PHP ==== -->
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
/* ---- PRODUCTS GRID ---- */
.product-grid{max-width:1200px;margin:20px auto 60px;padding:0 15px;display:grid;gap:18px;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));}
.product-card{background:#fff;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.07);padding:12px;display:flex;flex-direction:column;position:relative;transition:transform 0.25s;min-height:260px;}
.product-card:hover{transform:translateY(-4px);box-shadow:0 8px 20px rgba(102,126,234,0.3);}
.product-img{height:160px;object-fit:contain;border-radius:10px;margin-bottom:10px;width:100%;display:block;}
.product-title{font-weight:600;font-size:16px;color:#222;margin-bottom:6px;line-height:1.1;min-height:38px;}
.product-pricing{display:flex;align-items:center;gap:8px;margin-bottom:10px;}
.product-price{font-weight:700;font-size:18px;color:#111;}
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

<!-- ---- NAVBAR ---- -->
<nav class="top-nav">
  <span class="logo" onclick="location.href='index.php'">MyShop</span>
  <div class="nav-center">
    <div class="search-box">
      <form action="search.php" method="get"><input type="text" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($keyword); ?>" /><button type="submit">🔍</button></form>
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
<!-- ---- NAVBAR END ---- -->


<!-- ---- PRODUCT GRID (like index.php) ---- -->
<main>
  <h2 style="text-align:center;margin-top:26px;margin-bottom:15px;">Results for <span style="color:#635AD9;">"<?php echo htmlspecialchars($keyword); ?>"</span></h2>
  <section class="product-grid">
    <?php
    $count = 0;
    if($result && mysqli_num_rows($result) > 0):
      while($row = mysqli_fetch_assoc($result)): $count++; ?>
        <div class="product-card">
          <a href="product.php?id=<?php echo $row['id']; ?>">
            <img class="product-img" src="<?php echo !empty($row['image']) ? $row['image'] : 'images/default.png'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <p class="product-title"><?php echo htmlspecialchars($row['name']); ?></p>
          </a>
          <div class="product-pricing">
            <span class="product-price">₹<?php echo number_format($row['price']); ?></span>
          </div>
          <form action="add_to_cart.php" method="post">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <button type="submit" class="add-btn">+</button>
          </form>
        </div>
      <?php endwhile;
    endif; ?>
    <?php if($count==0): ?>
      <div style="grid-column:1/-1;text-align:center;font-size:1.25rem;color:#ae0e0e;margin:45px 0 37px;">No products matched your search.</div>
    <?php endif; ?>
  </section>
</main>

<!-- FOOTER (copy from index.php - centered) -->
<footer>
  <div class="footer-flex">
    <div class="footer-brand">MyShop</div>
    <div>bhawanivastraly is your favorite place to shop online with best deals and fast delivery.</div>
    <div class="footer-links">
      <a href="index.php">Home</a>
      <a href="contact.php">Contact</a>
      <a href="privacy.php">Privacy Policy</a>
      <a href="faq.php">FAQ</a>
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>
  </div>
  <div class="footer-bar">&copy; 2025 MyShop. All rights reserved.</div>
</footer>
</body>
</html>
