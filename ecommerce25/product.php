<?php
session_start();
include 'includes/db.php';

if (!isset($_GET['id'])) {
    die("Product ID is missing.");
}
$id = intval($_GET['id']);
$productQuery = "SELECT * FROM products WHERE id = $id LIMIT 1";
$productResult = mysqli_query($conn, $productQuery);
if (!$productResult || mysqli_num_rows($productResult) == 0) {
    die("Product not found.");
}
$product = mysqli_fetch_assoc($productResult);

// ---- MULTIPLE IMAGES: fallback safe ----
$raw_images = [
  isset($product['image1']) ? $product['image1'] : '',
  isset($product['image2']) ? $product['image2'] : '',
  isset($product['image3']) ? $product['image3'] : ''
];
$images = [];
foreach($raw_images as $img){
  if(!empty($img)) $images[] = $img;
}
if(empty($images)) $images[] = "images/default.png";
$first_image = $images[0];

// ---- Related products ----
$category = $product['category'];
$relatedQuery = "SELECT * FROM products WHERE category='" . mysqli_real_escape_string($conn, $category) . "' AND id != $id LIMIT 4";
$relatedResult = mysqli_query($conn, $relatedQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo htmlspecialchars($product['name']); ?> -Product </title>
<style>
body{background:#f8faff;margin:0;font-family:'Segoe UI',Tahoma,Verdana,sans-serif;}
/* NAV, SEARCH, HAMBURGER */
.top-nav{background:#fff;box-shadow:0 2px 10px #d7dffa6e;padding:14px 18px;position:sticky;top:0;z-index:990;display:flex;align-items:center;justify-content:space-between;}
.logo{color:#6d68fb;font-weight:800;font-size:1.6rem;letter-spacing:1px;cursor:pointer;}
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
/* MAIN PRODUCT FLEX */
.container-main{max-width:1000px;margin:28px auto 36px;padding:22px 13px 35px;background:#fff;border-radius:14px;box-shadow:0 4px 21px #bdc4fe27;}
.product-flex{display:flex;gap:35px;flex-wrap:wrap;align-items:flex-start;}
.images-side{display:flex;flex-direction:column;gap:18px;}
.images-container{display:flex;gap:11px;overflow-x:auto;}
.images-container img{flex:0 0 auto;width:80px;height:80px;border-radius:9px;object-fit:contain;background:#f4f4f4;cursor:pointer;box-shadow:0 1px 6px rgba(0,0,0,0.1);border:2px solid #e9e8f6;}
.images-container img.selected,.images-container img:hover{border:2px solid #635ad9;}
.main-image-box{margin-bottom:5px;}
.main-image-box img{width:325px;height:325px;object-fit:contain;border-radius:14px;background:#fafaff;box-shadow:0 7px 19px #b9b9ef24;}
@media(max-width:850px){
  .main-image-box img{width:95vw;height:43vw;max-width:360px;max-height:340px;}
}
.product-info{flex:1;min-width:290px;}
.product-info h1{font-size:2rem;font-weight:800;color:#323271;margin-bottom:16px;}
.product-info p{color:#555;font-size:1.1rem;line-height:1.45;margin-bottom:22px;}
.product-price{font-weight:700;font-size:1.6rem;margin-bottom:18px;margin-top:15px;}
.product-stock{color:darkgreen;font-size:1rem;margin-bottom:20px;}
.cart-form{display:flex;gap:16px;align-items:center;}
.cart-form label{font-weight:600;font-size:1rem;}
.cart-form input[type="number"]{width:60px;padding:7px 12px;border-radius:8px;border:1px solid #b0b0b0;}
.cart-form button{padding:9px 20px;font-size:1rem;font-weight:700;background:#6d68fb;border:none;border-radius:8px;color:white;cursor:pointer;box-shadow:0 5px 15px #6d68fb90;transition:background 0.3s;}
.cart-form button:hover{background:#344;}
/* Related products */
h2.related-title{font-size:1.7rem;font-weight:700;color:#615ad9;margin:42px 0 22px;}
.related-flex{display:flex;gap:16px;overflow-x:auto;padding-bottom:12px;}
.related-card{flex:0 0 auto;min-width:150px;background:#f4f6fb;border-radius:10px;padding:8px 7px 12px;box-shadow:0 2px 8px #99a6fc37;text-align:center;}
.related-card img{width:100%;height:100px;object-fit:contain;border-radius:8px;background:white;}
.related-title-card{font-weight:600;font-size:1rem;color:#2f2f2f;margin:7px 0 2px;}
.related-price{font-weight:700;color:#0a0a0a;}
/* FOOTER */
footer{background:#23232f;color:#eee;padding:0;margin-top:auto;font-size:15px;}
.footer-flex{max-width:720px;margin:auto;padding:23px 7px 13px 7px;display:flex;flex-direction:column;align-items:center;gap:15px;}
.footer-brand{font-weight:700;color:#fff;font-size:21px;margin-bottom:3px;letter-spacing:.7px;}
.footer-links{display:flex;gap:28px;flex-wrap:wrap;justify-content:center;font-size:16px;}
.footer-links a{color:#bcbcd6;text-decoration:none;margin:0 11px;transition:.2s;}
.footer-links a:hover{color:#fff;}
.footer-bar{background:#191925;color:#bbb;text-align:center;padding:11px 0;font-size:14px;}
</style>
<script>
function switchImage(clickedImg) {
  document.getElementById('mainProdImage').src = clickedImg.src;
  let thumbnails = document.querySelectorAll('.images-container img');
  thumbnails.forEach(img => img.classList.remove('selected'));
  clickedImg.classList.add('selected');
}
</script>
</head>
<body>
<!-- NAV + SEARCH -->
<nav class="top-nav">
  <span class="logo" onclick="location.href='index.php'">MyShop</span>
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

<div class="container-main">
  <div class="product-flex">
    <div class="images-side">
      <div class="main-image-box">
        <img id="mainProdImage" src="<?php echo htmlspecialchars($first_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
      </div>
      <div class="images-container">
        <?php foreach($images as $img): ?>
          <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onclick="switchImage(this)">
        <?php endforeach; ?>
      </div>
    </div>
    <div class="product-info">
      <h1><?php echo htmlspecialchars($product['name']); ?></h1>
      <p><?php echo htmlspecialchars($product['description']); ?></p>
      <div class="product-price">₹<?php echo $product['price']; ?></div>
      <div class="product-stock">Stock: <?php echo $product['stock']; ?></div>
      <form class="cart-form" action="add_to_cart.php" method="post">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>" />
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" min="1" value="1" />
        <button type="submit">Add to Cart</button>
      </form>
    </div>
  </div>
  <!-- Related products -->
  <h2 class="related-title">Related Products</h2>
  <div class="related-flex">
    <?php while ($rel = mysqli_fetch_assoc($relatedResult)): ?>
      <div class="related-card">
        <a href="product.php?id=<?php echo $rel['id']; ?>">
          <img src="<?php echo !empty($rel['image']) ? $rel['image'] : 'images/default.png'; ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" />
          <div class="related-title-card"><?php echo htmlspecialchars($rel['name']); ?></div>
        </a>
        <div class="related-price">₹<?php echo $rel['price']; ?></div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<!-- FOOTER -->
<footer>
  <div class="footer-flex">
    <div class="footer-brand">MyShop</div>
    <div>MyShop is your favorite place to shop online with best deals and fast delivery.</div>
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
