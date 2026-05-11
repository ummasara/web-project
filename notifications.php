<?php
$pageTitle = 'My Notifications';
include 'header.php';

if($role != 'customer') {
    echo "<p style='color:red;'>Access denied.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
$customer_id = $_SESSION['customer_id'];

// Mark all as read when page is opened
$conn->query("UPDATE notifications SET is_read=1 WHERE customer_id=$customer_id");

// Fetch all notifications
$result = $conn->query("SELECT * FROM notifications WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<h2>My Notifications</h2>

<?php if($result->num_rows == 0): ?>
    <p style="color:#888; text-align:center; margin-top:30px;">No notifications yet.</p>
<?php else: ?>
<table style="width:100%; border-collapse:collapse; background:white;">
    <thead style="background:#333; color:white;">
        <tr>
            <th style="padding:10px;">Message</th>
            <th style="padding:10px;">Date</th>
        </tr>
    </thead>
    <tbody>
    <?php while($n = $result->fetch_assoc()): ?>
    <tr style="background:<?= $n['is_read'] ? '#fff' : '#fffde7' ?>; border-bottom:1px solid #ddd;">
        <td style="padding:12px; font-size:16px;"><?= htmlspecialchars($n['message']) ?></td>
        <td style="padding:12px; text-align:center; color:#666;"><?= $n['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include 'footer.php'; ?>