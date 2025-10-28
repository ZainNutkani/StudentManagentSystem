
<?php
include('../../../config/db.php');

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $class = $_POST['class'];
  
  $imageName = $_FILES['image']['name'];

  //   $imageTmp = $_FILES['image']['tmp_name'];
//   $imagePath = "../../../assets/images/students/" . $imageName;

//   if (!empty($imageName)) {
//     move_uploaded_file($imageTmp, $imagePath);
//   }

  $sql = "INSERT INTO students (name, age, class, image) VALUES ('$name', '$age', '$class', '$imageName')";
  if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green;'>Student added successfully!</p>";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
</head>
<body>
  <h1>Add Student</h1>

  <form action="add.php" method="post">
    <label for="name">Name:</label><br>
    <input type="text" name="Name" id="name" required><br><br>

    <label for="age">Age:</label><br>
    <input type="number" name="Age" id="age" required><br><br>

    <label for="gender">Gender:</label><br>
    <input type="text" name="Gender" id="gender" required><br><br>

    <label for="class">Class:</label><br>
    <input type="text" name="class" required><br><br>

    <label>Upload Image:</label><br>
    <input type="file" name="image" accept="image/*"><br><br>

    <button type="submit" name="submit">Add Student</button>
  </form>

  <br><a href="list.php">Back to List</a>

</body>
</html>
