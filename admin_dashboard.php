<?php
$pageTitle = 'Admin Dashboard';
include 'header.php';

$conn = new mysqli('localhost', 'root', '', 'used_car_system');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "
  SELECT pr.Request_ID, pr.Customer_ID, pr.Car_ID, pr.Request_Date, pr.Status,
         c.Make, c.Model, c.Year,
         cu.Name AS CustomerName
  FROM purchase_requests pr
  JOIN car c ON pr.Car_ID = c.Car_ID
  JOIN customer cu ON pr.Customer_ID = cu.Customer_ID
  ORDER BY pr.Request_Date DESC
";

$result = $conn->query($sql);
if (!$result) {
    die("Query failed: " . $conn->error);
}

$total    = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests")->fetch_assoc()['cnt'];
$pending  = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Pending'")->fetch_assoc()['cnt'];
$approved = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Approved'")->fetch_assoc()['cnt'];
$rejected = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Rejected'")->fetch_assoc()['cnt'];
?>

<h1>Admin Dashboard - Purchase Requests</h1>

<!-- Summary Cards -->
<div style="display:flex; gap:15px; margin-bottom:20px; flex-wrap:wrap;">
  <div style="background:#007bff; color:white; padding:20px 30px; border-radius:8px; text-align:center;">
    <div style="font-size:28px; font-weight:bold;"><?= $total ?></div>
    <div>Total Requests</div>
  </div>
  <div style="background:#ffc107; color:black; padding:20px 30px; border-radius:8px; text-align:center;">
    <div style="font-size:28px; font-weight:bold;"><?= $pending ?></div>
    <div>Pending</div>
  </div>
  <div style="background:#28a745; color:white; padding:20px 30px; border-radius:8px; text-align:center;">
    <div style="font-size:28px; font-weight:bold;"><?= $approved ?></div>
    <div>Approved</div>
  </div>
  <div style="background:#dc3545; color:white; padding:20px 30px; border-radius:8px; text-align:center;">
    <div style="font-size:28px; font-weight:bold;"><?= $rejected ?></div>
    <div>Rejected</div>
  </div>
</div>

<!-- Filter Tabs -->
<div style="margin-bottom:15px;">
  <?php $filter = $_GET['filter'] ?? 'All'; ?>
  <a href="?filter=All"      style="margin-right:8px; padding:6px 14px; background:<?= $filter=='All'      ? '#333' : '#aaa' ?>; color:white; border-radius:4px; text-decoration:none;">All</a>
  <a href="?filter=Pending"  style="margin-right:8px; padding:6px 14px; background:<?= $filter=='Pending'  ? '#ffc107' : '#aaa' ?>; color:<?= $filter=='Pending' ? 'black' : 'white' ?>; border-radius:4px; text-decoration:none;">Pending</a>
  <a href="?filter=Approved" style="margin-right:8px; padding:6px 14px; background:<?= $filter=='Approved' ? '#28a745' : '#aaa' ?>; color:white; border-radius:4px; text-decoration:none;">Approved</a>
  <a href="?filter=Rejected" style="margin-right:8px; padding:6px 14px; background:<?= $filter=='Rejected' ? '#dc3545' : '#aaa' ?>; color:white; border-radius:4px; text-decoration:none;">Rejected</a>
</div>

<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; background:white;">
  <thead style="background:#333; color:white;">
    <tr>
      <th>Request ID</th>
      <th>Customer</th>
      <th>Car</th>
      <th>Year</th>
      <th>Request Date</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $found = false;
    while ($row = $result->fetch_assoc()):
      if($filter != 'All' && $row['Status'] != $filter) continue;
      $found = true;

      // Row color based on status
      if($row['Status'] == 'Approved') $bg = '#d4edda';
      elseif($row['Status'] == 'Rejected') $bg = '#f8d7da';
      else $bg = '#fff3cd';
    ?>
    <tr style="background:<?= $bg ?>;">
      <td style="text-align:center;"><?= htmlspecialchars($row['Request_ID']) ?></td>
      <td><?= htmlspecialchars($row['CustomerName']) ?></td>
      <td><?= htmlspecialchars($row['Make'] . ' ' . $row['Model']) ?></td>
      <td style="text-align:center;"><?= htmlspecialchars($row['Year']) ?></td>
      <td style="text-align:center;"><?= htmlspecialchars($row['Request_Date']) ?></td>
      <td style="text-align:center;">
        <?php
        if($row['Status'] == 'Approved')
          echo "<span style='color:green; font-weight:bold;'>Approved</span>";
        elseif($row['Status'] == 'Rejected')
          echo "<span style='color:red; font-weight:bold;'>Rejected</span>";
        else
          echo "<span style='color:orange; font-weight:bold;'>Pending</span>";
        ?>
      </td>
      <td style="text-align:center;">
        <?php if($row['Status'] == 'Pending'): ?>
          <a href="approve_request.php?id=<?= $row['Request_ID'] ?>"
             style="background:#28a745; color:white; padding:5px 10px; border-radius:4px; text-decoration:none; margin-right:5px;"
             onclick="return confirm('Approve this request?')">Approve</a>
          <a href="reject_request.php?id=<?= $row['Request_ID'] ?>"
             style="background:#dc3545; color:white; padding:5px 10px; border-radius:4px; text-decoration:none;"
             onclick="return confirm('Reject this request?')">Reject</a>
        <?php else: ?>
          <span style="color:#888;">No actions</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
    <?php if(!$found): ?>
    <tr>
      <td colspan="7" style="text-align:center; padding:20px; color:#888;">
        No <?= $filter == 'All' ? '' : $filter ?> requests found.
      </td>
    </tr>
    <?php endif; ?>
  </tbody>
</table>

<?php
$conn->close();
include 'footer.php';
?>