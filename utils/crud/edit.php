<?php
include('../../../config/db.php');
$id = $_GET['id'];

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $class = $_POST['class'];

  $sql = "UPDATE students SET name='$name', age='$age', class='$class' WHERE id=$id";
  if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green;'>Student updated successfully!</p>";
  } else {
    echo "Error updating record: " . $conn->error;
  }
}

$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
</head>
<body>
  <h1>Edit Student</h1>

  <form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

    <label>Age:</label><br>
    <input type="number" name="age" value="<?php echo $row['age']; ?>" required><br><br>

    <label>Class:</label><br>
    <input type="text" name="class" value="<?php echo $row['class']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
  </form>

  <br><a href="list.php">Back to List</a>
</body>
</html>
