<?php
session_start();

// If user is already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Management System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 400px;
    }
    a {
      text-decoration: none;
      display: inline-block;
      margin: 10px;
      padding: 10px 20px;
      border-radius: 5px;
      background: #007bff;
      color: white;
    }
    a:hover { background: #0056b3; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome to Student Management System</h2>
    <p>Please login or register to continue.</p>
    <a href="utils/login/login.php">Login</a>
    <a href="utils/login/register.php">Register</a>
  </div>
</body>
</html>
