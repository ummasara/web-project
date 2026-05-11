<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role'];

$unread_count = 0;
if($role == 'customer' && isset($_SESSION['customer_id'])){
    $conn_notif = new mysqli('localhost','root','','used_car_system');
    $unread_count = $conn_notif->query(
        "SELECT COUNT(*) AS cnt FROM notifications 
         WHERE customer_id=".$_SESSION['customer_id']." AND is_read=0"
    )->fetch_assoc()['cnt'];
    $conn_notif->close();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Used Car System') ?></title>
<style>
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f0f0f0; }
.container { padding:20px; max-width:1200px; margin:auto; background:rgba(0,0,0,0.1); min-height:100vh; }
nav { margin-bottom:10px; }
nav a { margin-right:10px; text-decoration:none; padding:6px 12px; background:#333; color:white; border-radius:4px; display:inline-block; }
nav a:hover { background:#555; }
input, select, textarea { width:100%; padding:8px; margin:6px 0; border-radius:4px; border:1px solid #ccc; }
table { width:100%; border-collapse:collapse; margin:20px 0; background:#fff; }
th, td { padding:10px; border:1px solid #ccc; text-align:center; }
th { background:#333; color:white; }
.delete-btn { background:#dc3545; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; text-decoration:none; display:inline-block; }
.edit-btn { background:#ffc107; color:black; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; text-decoration:none; display:inline-block; }
.receipt-btn { background:#17a2b8; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; text-decoration:none; display:inline-block; }
</style>
</head>
<body>
<div class="container">
<nav>
    <a href="index.php">Home</a>
    <a href="cars.php">Cars</a>
    <?php if($role == 'admin'): ?>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="customer.php">Customers</a>
        <a href="dealer.php">Dealers</a>
        <a href="transaction.php">Transactions</a>
    <?php endif; ?>
    <?php if($role == 'customer'): ?>
        <a href="notifications.php">
            🔔 Notifications
            <?php if($unread_count > 0): ?>
                <span style="background:red; color:white; border-radius:50%; padding:2px 7px; font-size:11px; margin-left:4px;"><?= $unread_count ?></span>
            <?php endif; ?>
        </a>
    <?php endif; ?>
    <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username'] ?? '') ?>)</a>
</nav>
<hr>