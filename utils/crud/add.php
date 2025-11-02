<?php
include('../../config/db.php');

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $email = $_POST['email'];
  $program = $_POST['program'];
  $class_section = $_POST['class_section'];

  $imageName = "Placeholder.png"; 

  if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
      $imageTmp = $_FILES['image']['tmp_name']; 
      $imageName = basename($_FILES['image']['name']); 
      $uploadPath = "uploads/" . $imageName;


      if (move_uploaded_file($imageTmp, $uploadPath)) {

      } else {

          echo "Error uploading file!";
      }
  }

  $sql = "INSERT INTO students (name, age, gender, email, program, class_section, image)
          VALUES ('$name', '$age', '$gender', '$email', '$program', '$class_section', '$imageName')";
  if ($conn->query($sql) === TRUE) {

    header("Location: ../../dashboard.php?msg=added");
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #e9f1ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      width: 400px;
      text-align: center;
    }

    h1 {
      color: #007bff;
      margin-bottom: 25px;
      font-size: 24px;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"],
    input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 14px;
    }

    button[type="submit"] {
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
      width: 100%;
    }

    button[type="submit"]:hover {
      background: #0056b3;
    }

    .back-btn {
      display: inline-block;
      text-decoration: none;
      background: #6c757d;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      margin-top: 15px;
      font-size: 14px;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #5a6268;
    }

    .button-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Add Student</h1>

    <form action="add.php" method="post" enctype="multipart/form-data">
      <label>Name</label>
      <input type="text" name="name" required>

      <label>Age</label>
      <input type="number" name="age" required>

      <label>Gender</label>
      <input type="text" name="gender" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Program</label>
      <input type="text" name="program">

      <label>Class Section</label>
      <input type="text" name="class_section">

      <label>Upload Image</label>
      <input type="file" name="image" accept="image/*">

      <div class="button-group">
        <button type="submit" name="submit">Add Student</button>
        <a href="../../dashboard.php" class="back-btn">Back to Dashboard</a>
      </div>
    </form>
  </div>
</body>
</html>
