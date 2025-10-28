<?php
include(__DIR__ . '/../../config/config.php');
include(__DIR__ . '/../../config/db.php');

if (isset($_POST['register'])) {
  $admin_id = $_POST['admin_id'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];


  // Validate admin ID from .env
  if ($admin_id !== $_ENV['ADMIN_ID']) {
    $error = "Invalid Admin ID!";
  } else {

    $check = "SELECT * FROM admins WHERE email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
      $error = "Email already registered!";
    } else {
      $sql = "INSERT INTO admins (name, email, password) VALUES ('$name', '$email', '$password')";
      if ($conn->query($sql)) {
        $success = "Admin registered successfully! <a href='login.php'>Login now</a>";
      } else {
        $error = "Error: " . $conn->error;
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Register</title>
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
    .success { color: green; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Admin Registration</h2>
    <p>Enter your Admin ID to register.</p>

    <?php
      if (!empty($error)) echo "<p class='error'>$error</p>";
      if (!empty($success)) echo "<p class='success'>$success</p>";
    ?>

    <form action="register.php" method="post">
      <input type="text" name="admin_id" placeholder="Admin ID" required><br>
      <input type="text" name="name" placeholder="Full Name" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>
