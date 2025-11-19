<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
include('../includes/db.php');

// Update status
if(isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $update_query = "UPDATE orders SET order_status = '$new_status' WHERE id = $order_id";
    mysqli_query($conn, $update_query);
    header('Location: orders.php?updated=success');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 50px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; }
        .container { max-width: 1400px; margin: 40px auto; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #667eea; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #e0e0e0; }
        .status-badge { padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cfe2ff; color: #084298; }
        .status-shipped { background: #e2d9f3; color: #6f42c1; }
        .status-delivered { background: #d1e7dd; color: #0f5132; }
        .status-cancelled { background: #f8d7da; color: #842029; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; margin: 2px; }
        .btn-view { background: #3498db; color: white; }
        .btn-update { background: #f39c12; color: white; }
        .success-msg { background: #27ae60; color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
        .modal-content { background: white; margin: 50px auto; padding: 30px; border-radius: 10px; width: 80%; max-width: 800px; max-height: 80vh; overflow-y: auto; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛒 Admin Panel - Orders</h1>
        <div>
            <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
            <a href="index.php">Products</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>📦 All Orders</h2>
            
            <?php if(isset($_GET['updated'])): ?>
                <div class="success-msg">✅ Order status updated!</div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM orders ORDER BY created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0) {
                        while($order = mysqli_fetch_assoc($result)) {
                            $status_class = 'status-' . strtolower($order['order_status']);
                            ?>
                            <tr>
                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                <td style="color: #27ae60; font-weight: bold;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><?php echo $order['payment_method']; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo $order['order_status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-view" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                        👁️ View
                                    </button>
                                    <button class="btn btn-update" onclick="updateStatus(<?php echo $order['id']; ?>, '<?php echo $order['order_status']; ?>')">
                                        📝 Update
                                    </button>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center; padding: 40px;'>No orders yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="orderDetails"></div>
        </div>
    </div>

    <script>
        function viewOrder(orderId) {
            fetch('view_order.php?id=' + orderId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('orderDetails').innerHTML = data;
                    document.getElementById('orderModal').style.display = 'block';
                });
        }

        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }

        function updateStatus(orderId, currentStatus) {
            const statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
            const newStatus = prompt('Enter new status:\n\nPending\nProcessing\nShipped\nDelivered\nCancelled\n\nCurrent: ' + currentStatus);
            
            if(newStatus && statuses.includes(newStatus)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="order_id" value="' + orderId + '">' +
                                '<input type="hidden" name="status" value="' + newStatus + '">' +
                                '<input type="hidden" name="update_status" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
