<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include('../../config/config.php');
include('../../config/db.php');

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM admins WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($password === $row['password']) {
      $_SESSION['admin_id'] = $row['id'];
      $_SESSION['admin_name'] = $row['name'];

      header("Location: /Projects/Student-Management-System/dashboard.php");
      exit;
    } else {
      $error = "Incorrect password!";
    }
  } else {
    $error = "No admin found with that email.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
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
    input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #0056b3; }
    .error { color: red; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Admin Login</h2>
    <p>Welcome back, Admin!</p>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form action="login.php" method="post">
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" name="login">Login</button>
    </form>

    <p><a href="register.php">Register as Admin</a></p>
  </div>
</body>
</html>
