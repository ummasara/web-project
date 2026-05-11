<?php
session_start();
$conn = new mysqli('localhost','root','','used_car_system');

// Handle login
if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT Customer_ID, password FROM Customer WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password,$row['password'])){
            $_SESSION['customer_id'] = $row['Customer_ID'];
            header("Location: customer_dashboard.php");
            exit;
        } else { $login_error = "Invalid username or password"; }
    } else { $login_error = "Invalid username or password"; }
}

// Handle signup
if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO Customer (Name,Email,Phone,Address,username,password) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss",$name,$email,$phone,$address,$username,$password);
    if($stmt->execute()){
        $signup_success = "Account created! You can login now.";
    } else { $signup_error = "Username may already exist."; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Portal</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content:center; align-items:flex-start; padding-top:50px; }
        .container { width: 400px; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);}
        h2 { text-align:center; }
        input, button { width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; }
        button { border:none; background:#28a745; color:white; font-weight:bold; cursor:pointer; }
        button:hover { background:#218838; }
        .error { color:red; text-align:center; }
        .success { color:green; text-align:center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Customer Portal</h2>

    <?php if(isset($login_error)) echo "<div class='error'>$login_error</div>"; ?>
    <form method="post">
        <h3>Login</h3>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if(isset($signup_error)) echo "<div class='error'>$signup_error</div>"; ?>
    <?php if(isset($signup_success)) echo "<div class='success'>$signup_success</div>"; ?>
    <form method="post">
        <h3>Sign Up</h3>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup">Sign Up</button>
    </form>
</div>
</body>
</html>