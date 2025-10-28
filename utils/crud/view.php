<?php
include('../../../config/db.php');
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Student</title>
</head>
<body>
  <h1>Student Details</h1>
  <p><strong>ID:</strong> <?php echo $row['id']; ?></p>
  <p><strong>Name:</strong> <?php echo $row['name']; ?></p>
  <p><strong>Age:</strong> <?php echo $row['age']; ?></p>
  <p><strong>Class:</strong> <?php echo $row['class']; ?></p>
  <p><strong>Image:</strong><br> <img src='../../../assets/images/students/<?php echo $row['image']; ?>' width='150'></p>
  <a href="list.php">Back</a>
</body>
</html>
