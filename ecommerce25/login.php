<?php
include 'includes/db.php';
session_start();
$msg = "";
if(isset($_POST['email'], $_POST['password'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($res);
    if($row && password_verify($_POST['password'], $row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_role'] = isset($row['role']) ? $row['role'] : 'user';
        // Admin ko admin panel, user ko index par bhejo
        if($_SESSION['user_role'] === 'admin'){
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $msg = "Invalid email or password!";
    }
}
?>
<!-- ...[rest of your login form with style, same as before]... -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyShop</title>
    <style>
    body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f5f7fa;}
    .user-form {max-width:420px;margin:44px auto;background:#fff;border-radius:10px;box-shadow:0 3px 16px #eeddf3;padding:27px 7vw;}
    .user-form label{font-weight:700;margin-bottom:4px;display:block;}
    .user-form input, .user-form button {width:100%;padding:10px 13px;margin-bottom:15px;border-radius:6px;border:1.3px solid #aad;font-size:15px;}
    .user-form button {background:linear-gradient(135deg,#4776e6,#8e54e9);color:#fff;font-weight:700;border:none;cursor:pointer;margin-top:8px;transition:background 0.2s;}
    .user-form button:hover {background:linear-gradient(135deg,#8e54e9,#4776e6);}
    @media (max-width: 600px){
      .user-form {max-width:97vw;padding:18px 2vw;}
      .user-form h2 {font-size:1.2rem;}
    }
    </style>
</head>
<body>
<form method="POST" class="user-form">
    <h2 style="text-align:center;margin-top:0;">User Login</h2>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
    <?php if($msg) echo "<p style='color:crimson;'>$msg</p>"; ?>
</form>
</body>
</html>
