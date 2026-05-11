<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    die("Access denied.");
}

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$id = intval($_GET['id']);
$sql = "
SELECT t.Transaction_ID, c.Make, c.Model, c.Year,
       cu.Name AS Customer, d.Name AS Dealer,
       t.Date_of_Sale, t.Sale_Price, t.Payment_Method
FROM Transaction t
JOIN Car c ON t.Car_ID = c.Car_ID
JOIN Customer cu ON t.Customer_ID = cu.Customer_ID
JOIN Dealer d ON t.Dealer_ID = d.Dealer_ID
WHERE t.Transaction_ID=$id";
$data = $conn->query($sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaction Receipt</title>
<style>
body { font-family: Arial; padding: 20px; }
.receipt { width:600px; margin:auto; border:1px solid #000; padding:20px; }
h2 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:15px; }
td, th { border:1px solid black; padding:8px; text-align:left; }
.btn { margin-top:20px; padding:10px 20px; }
</style>
</head>
<body>
<div class="receipt" id="printableArea">
<h2>Transaction Receipt</h2>
<table>
<tr><th>Transaction ID</th><td><?= $data['Transaction_ID'] ?></td></tr>
<tr><th>Car</th><td><?= htmlspecialchars("{$data['Make']} {$data['Model']} ({$data['Year']})") ?></td></tr>
<tr><th>Customer</th><td><?= htmlspecialchars($data['Customer']) ?></td></tr>
<tr><th>Dealer</th><td><?= htmlspecialchars($data['Dealer']) ?></td></tr>
<tr><th>Date</th><td><?= htmlspecialchars($data['Date_of_Sale']) ?></td></tr>
<tr><th>Price</th><td>$<?= number_format($data['Sale_Price'],2) ?></td></tr>
<tr><th>Payment Method</th><td><?= htmlspecialchars($data['Payment_Method']) ?></td></tr>
</table>
</div>

<center>
<button class="btn" onclick="printDiv('printableArea')">Print / Save as PDF</button>
</center>

<script>
function printDiv(divName){
var printContents=document.getElementById(divName).innerHTML;
var originalContents=document.body.innerHTML;
document.body.innerHTML=printContents;
window.print();
document.body.innerHTML=originalContents;
}
</script>
</body>
</html>