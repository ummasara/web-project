<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Used Car System</title>
<style>
  body {
    margin: 0; padding: 0;
    font-family: Arial, sans-serif;
    background: url('NkA3cP.jpg') no-repeat center center fixed;
    background-size: cover;
  }
  .container {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .buttons {
    text-align: center;
    background: rgba(0,0,0,0.6);
    padding: 50px;
    border-radius: 12px;
  }
  .buttons h1 {
    color: white;
    margin-bottom: 40px;
  }
  .btn {
    display: block;
    width: 200px;
    margin: 15px auto;
    padding: 20px;
    font-size: 20px;
    font-weight: bold;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.3s;
  }
  .admin-btn { background-color: #007bff; }
  .admin-btn:hover { background-color: #0056b3; }
  .customer-btn { background-color: #28a745; }
  .customer-btn:hover { background-color: #1e7e34; }
</style>
</head>
<body>
<div class="container">
  <div class="buttons">
    <h1>Welcome to Used Car System</h1>
    <a href="login.php?role=admin" class="btn admin-btn">Admin Login</a>
    <a href="login.php?role=customer" class="btn customer-btn">Customer Login</a>
  </div>
</div>
</body>
</html>