<?php
include '../includes/db.php';
$result = mysqli_query($conn, "SELECT * FROM return_requests ORDER BY request_date DESC");
echo "<h2>Return Requests</h2><table border='1'><tr><th>ID</th><th>Order ID</th><th>Message</th><th>Status</th><th>Action</th></tr>";
while($r = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$r['id']}</td>
        <td>{$r['order_id']}</td>
        <td>{$r['customer_msg']}</td>
        <td>{$r['status']}</td>
        <td>
          <a href='view_returns.php?change=approve&id={$r['id']}'>Approve</a> | 
          <a href='view_returns.php?change=reject&id={$r['id']}'>Reject</a>
        </td>
    </tr>";
    // Approve/Reject links
    if(isset($_GET['change'], $_GET['id'])){
        $id = intval($_GET['id']);
        $status = ($_GET['change'] === 'approve') ? 'Approved' : 'Rejected';
        mysqli_query($conn, "UPDATE return_requests SET status='$status' WHERE id=$id");
        header("Location: view_returns.php");
        exit;
    }
}
echo "</table>";
?>
