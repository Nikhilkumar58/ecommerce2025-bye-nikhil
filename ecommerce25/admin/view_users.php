<?php
include '../includes/db.php';
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users - Admin Panel</title>
    <style>
    body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f6f8fa; margin:0;}
    .user-table {width:97vw;max-width:950px;margin:30px auto;background:#fff;border-radius:12px;box-shadow:0 2px 16px #d3d3ef;padding:25px 18px;}
    table {border-collapse:collapse;width:100%;}
    th, td {padding:10px 6px;border-bottom:1px solid #eff2f6;text-align:left;}
    th {background:linear-gradient(90deg,#4776e6 0,#8e54e9 100%);color:#fff;font-size:16px;}
    tr:last-child td {border-bottom:0;}
    h2 {margin-top:0;}
    .actions a {color:#fff;padding:5px 13px;border-radius:6px;font-size:13px;text-decoration:none;margin-right:4px;}
    .edit-btn {background:#49c;}
    .del-btn {background:#e43;}
    .actions a:hover {box-shadow:0 2px 8px #ccc;}
    form.edit-form input, form.edit-form select {padding:6px;border-radius:6px;border:1px solid #aaa;margin-right:7px;}
    form.edit-form button {padding:6px 14px;border-radius:6px;background:#4776e6;color:#fff;border:none;font-weight:700;cursor:pointer;}
    @media (max-width: 700px){
      .user-table {padding:8px 1vw;}
      table, th, td{font-size:12px;}
    }
    </style>
</head>
<body>
<div class="user-table">
    <h2>All Registered Users</h2>
    <table>
        <tr>
            <th>ID</th><th>Username</th><th>Email</th><th>Phone</th><th>Address</th><th>Role</th><th>Joined At</th>
        </tr>
        <?php while($user = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo htmlspecialchars($user['phone']); ?></td>
            <td><?php echo htmlspecialchars($user['address']); ?></td>
            <td><?php echo isset($user['role']) ? htmlspecialchars($user['role']) : 'user'; ?></td>
            <td><?php echo $user['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
