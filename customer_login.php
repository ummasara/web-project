<?php
session_start();
$conn = new mysqli('localhost','root','','used_car_system');

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT Customer_ID, password FROM Customer WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])) {
            $_SESSION['customer_id'] = $row['Customer_ID'];
            header("Location: customer_dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content:center; align-items:center; height:100vh; }
        .login-container { background: white; padding: 30px; border-radius: 10px; box-shadow:0 0 10px rgba(0,0,0,0.2); width:300px; }
        input { width: 100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; }
        button { width: 100%; padding:10px; border:none; background:#28a745; color:white; font-weight:bold; cursor:pointer; border-radius:5px; }
        button:hover { background:#218838; }
        .error { color:red; text-align:center; }
        .signup { text-align:center; margin-top:10px; }
        .signup a { text-decoration:none; color:#007bff; }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Customer Login</h2>
    <?php if(isset($error)) echo "<div class='error'>{$error}</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <div class="signup">
        <p>New here? <a href="customer_signup.php">Sign Up</a></p>
    </div>
</div>
</body>
</html>