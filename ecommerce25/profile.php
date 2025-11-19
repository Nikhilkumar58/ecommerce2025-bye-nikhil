<?php
include 'includes/db.php';
session_start();
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$uid");
$user = mysqli_fetch_assoc($res);
// Email ko compare karne se pehle lower case bana lo UNIQUE ke liye
$user_email = strtolower(trim($user['email']));
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE LOWER(customer_email)='".mysqli_real_escape_string($conn, $user_email)."' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - bhawanivastraly</title>
    <style>
    body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f5f7fa;}
    .profile-box {max-width:430px;margin:25px auto;background:#fff;border-radius:12px;box-shadow:0 3px 18px #d3d3ef;padding:21px 7vw;}
    .profile-box h2 {margin-top:0;font-size:1.33rem;}
    .profile-box h3 {margin-top:21px;}
    .profile-box p {margin:9px 0;}
    ul {padding-left:19px;}
    .btn {display:inline-block;color:#fff;margin-top:12px;padding:10px 19px;border-radius:7px;text-decoration:none;background:linear-gradient(135deg,#4776e6,#8e54e9);}
    .btn:hover {background:linear-gradient(135deg,#8e54e9,#4776e6);}
    @media (max-width:600px){
      .profile-box {max-width:98vw;padding:13px 2vw;}
      .profile-box h2 {font-size:1.1rem;}
    }
    </style>
</head>
<body>
<div class="profile-box">
    <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    <h3>Your Orders</h3>
    <ul>
    <?php
    if(mysqli_num_rows($orders) == 0){
        echo "<li>No orders found!</li>";
    } else {
        while($order = mysqli_fetch_assoc($orders)){
            echo "<li>Order #{$order['id']}: ₹{$order['total_amount']} (Status: {$order['order_status']})</li>";
        }
    }
    ?>
    </ul>
    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'){ ?>
      <a href="admin/index.php" class="btn">👑 Go to Admin Panel</a>
    <?php } ?>
    <a href="logout.php" class="btn">Logout</a>
</div>
</body>
</html>
