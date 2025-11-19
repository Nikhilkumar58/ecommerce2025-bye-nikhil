<?php
include 'includes/db.php';
$msg = "";
if(isset($_POST['order_id'], $_POST['reason'])){
    $oid = intval($_POST['order_id']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $insert = "INSERT INTO return_requests(order_id, customer_msg) VALUES($oid, '$reason')";
    if(mysqli_query($conn, $insert)){
        $msg = "Return request submitted successfully!";
    } else {
        $msg = "Failed to submit return request.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Request - bhawanivastralyreturn</title>
    <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      margin: 0;
      min-height: 100vh;
    }
    .return-request-form {
      max-width: 400px;
      background: #fff;
      margin: 60px auto 0 auto;
      padding: 25px 30px 18px 30px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .return-request-form label {
      font-weight: 700;
      margin-bottom: 8px;
      display: block;
      font-size: 15px;
    }
    .return-request-form input {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 13px;
      border-radius: 8px;
      border: 1.3px solid #ddd;
      font-size: 14px;
      font-family: inherit;
      box-sizing: border-box;
    }
    .return-request-form button {
      background: linear-gradient(135deg,#4776e6, #8e54e9);
      border: none;
      color: #fff;
      font-weight: 700;
      padding: 12px 0;
      border-radius: 8px;
      font-size: 16px;
      width: 100%;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.3s;
    }
    .return-request-form button:hover {
      background: linear-gradient(135deg, #8e54e9, #4776e6);
    }
    .form-message {
      max-width: 400px;
      margin: 20px auto 0 auto;
      text-align: center;
      font-size: 15px;
      color: #2e8a2a;
      background: #f2fdf2;
      border-radius: 8px;
      padding: 10px 0 8px 0;
      border: 1px solid #b7dfbc;
    }
    </style>
</head>
<body>
    <form method="POST" class="return-request-form">
        <label for="order_id">Order ID</label>
        <input type="number" name="order_id" id="order_id" required>
        <label for="reason">Reason for Return</label>
        <input type="text" name="reason" id="reason" required>
        <button type="submit">Submit Return Request</button>
    </form>
    <?php if($msg) echo "<div class='form-message'>$msg</div>"; ?>
</body>
</html>
