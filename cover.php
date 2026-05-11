<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome - Used Car System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
    }
    body {
      background: url('NkA3cP.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column; /* stack content vertically */
      font-family: Arial, sans-serif;
    }
    .content {
      flex: 1; /* take available space */
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .button-container {
      text-align: center;
      background-color: rgba(0,0,0,0.6);
      padding: 40px;
      border-radius: 12px;
    }
    h1 {
      color: white;
      margin-bottom: 30px;
      font-size: 36px;
    }
    .enter-btn {
      font-size: 20px;
      padding: 15px 40px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
    }
    .enter-btn:hover {
      background-color: #218838;
    }
    footer {
      text-align: center;
      padding: 15px;
      color: white;
      background: rgba(0,0,0,0.6);
    }
  </style>
</head>
<body>
  <div class="content">
    <div class="button-container">
      <h1>Welcome to the Used Car Management System</h1>
      <a href="index.php" class="enter-btn">Enter System</a>
    </div>
  </div>

  <footer>
    MD. ISRAFIL JOARDAR-23303154-B
  </footer>
</body>
</html>

