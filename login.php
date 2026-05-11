<?php
session_start();
$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$role = $_GET['role'] ?? '';
if(!in_array($role, ['admin', 'customer'])) {
    header("Location: index.php"); exit;
}

// LOGIN
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // ✅ For customers, also fetch and store Customer_ID
            if($role == 'customer'){
                $s = $conn->prepare("SELECT Customer_ID FROM Customer WHERE username=?");
                $s->bind_param("s", $username);
                $s->execute();
                $crow = $s->get_result()->fetch_assoc();
                if($crow){
                    $_SESSION['customer_id'] = $crow['Customer_ID'];
                } else {
                    $login_error = "Customer profile not found. Please contact admin.";
                    session_destroy();
                    goto show_form;
                }
            }

            header("Location: " . ($role == 'admin' ? 'admin_dashboard.php' : 'cars.php'));
            exit;
        }
    }
    $login_error = "Invalid username or password";
}

// SIGNUP (customers only)
if(isset($_POST['signup']) && $role == 'customer'){
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into users table
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'customer')");
    $stmt->bind_param("ss", $username, $password);
    $users_ok = $stmt->execute();

    // Insert into Customer table
    $stmt2 = $conn->prepare("INSERT INTO Customer (Name, Email, Phone, Address, username, password) VALUES (?,?,?,?,?,?)");
    $stmt2->bind_param("ssssss", $name, $email, $phone, $address, $username, $password);
    $customer_ok = $stmt2->execute();

    if($users_ok && $customer_ok){
        $signup_success = "Account created! You can now log in.";
    } else {
        $signup_error = "Username may already exist.";
    }
}

show_form:
?>
<!DOCTYPE html>
<html>
<head>
<title><?= ucfirst(htmlspecialchars($role)) ?> Portal</title>
<style>
body { font-family: Arial; background: #f5f5f5; display:flex; justify-content:center; align-items:flex-start; padding-top:50px; }
.container { width:400px; background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px #0003; }
h2 { text-align:center; }
h3 { margin-top:20px; border-top:1px solid #ccc; padding-top:15px; }
input, button { width:100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; box-sizing:border-box; }
button { border:none; background:#007bff; color:white; font-weight:bold; cursor:pointer; }
button:hover { background:#0056b3; }
.error   { color:red;   text-align:center; }
.success { color:green; text-align:center; }
.back { text-align:center; margin-top:15px; }
.back a { color:#007bff; text-decoration:none; }
</style>
</head>
<body>
<div class="container">
    <h2><?= ucfirst(htmlspecialchars($role)) ?> Portal</h2>

    <!-- LOGIN -->
    <h3>Login</h3>
    <?php if(isset($login_error)) echo "<p class='error'>".htmlspecialchars($login_error)."</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <!-- SIGNUP (customers only) -->
    <?php if($role == 'customer'): ?>
    <h3>Sign Up</h3>
    <?php if(isset($signup_error))   echo "<p class='error'>".htmlspecialchars($signup_error)."</p>"; ?>
    <?php if(isset($signup_success)) echo "<p class='success'>".htmlspecialchars($signup_success)."</p>"; ?>
    <form method="post">
        <input type="text"     name="name"     placeholder="Full Name" required>
        <input type="email"    name="email"    placeholder="Email" required>
        <input type="text"     name="phone"    placeholder="Phone" required>
        <input type="text"     name="address"  placeholder="Address" required>
        <input type="text"     name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup" style="background:#28a745;">Sign Up</button>
    </form>
    <?php endif; ?>

    <div class="back"><a href="index.php">← Back to Home</a></div>
</div>
</body>
</html>