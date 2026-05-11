<?php
$conn = new mysqli('localhost','root','','used_car_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT Customer_ID, password FROM Customer");
while($row = $result->fetch_assoc()) {
    $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE Customer SET password='$hashed' WHERE Customer_ID=".$row['Customer_ID']);
}

echo "Passwords hashed!";
?>