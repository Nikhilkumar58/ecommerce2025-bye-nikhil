<?php
include 'includes/db.php';
$msg = "";
if(isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['phone'], $_POST['address'])){
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $sql = "INSERT INTO users (username, email, password, phone, address) VALUES ('$uname', '$email', '$pass', '$phone', '$address')";
    if(mysqli_query($conn, $sql)){
        $msg = "Registration successful! <a href='login.php'>Login</a>";
    } else {
        $msg = "Error: Email may already exist!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - bhawanivastraly</title>
    <style>
    body {font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;margin:0;background:#f5f7fa;}
    .user-form {max-width:420px;margin:35px auto;background:#fff;border-radius:10px;box-shadow:0 3px 16px #d5d5ef;padding:27px 7vw;}
    .user-form label{font-weight:700;margin-bottom:4px;display:block;}
    .user-form input, .user-form button {width:100%;padding:10px 13px;margin-bottom:15px;border-radius:6px;border:1.3px solid #aad;font-size:15px;}
    .user-form button {background:linear-gradient(135deg,#4776e6,#8e54e9);color:#fff;font-weight:700;border:none;cursor:pointer;margin-top:8px;transition:background 0.2s;}
    .user-form button:hover {background:linear-gradient(135deg,#8e54e9,#4776e6);}
    @media (max-width: 600px){
      .user-form {max-width:97vw;padding:18px 2vw;}
      .user-form h2 {font-size:1.27rem;}
    }
    </style>
</head>
<body>
<form method="POST" class="user-form">
    <h2 style="text-align:center;margin-top:0;">User Registration</h2>
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <label>Phone</label>
    <input type="text" name="phone" required>
    <label>Address</label>
    <input type="text" name="address" required>
    <button type="submit">Register</button>
    <?php if($msg) echo "<p>$msg</p>"; ?>
</form>
</body>
</html>
