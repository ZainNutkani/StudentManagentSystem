<?php
include('../../../config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students List</title>
</head>
<body>
  <h1>All Students</h1>
  <a href="add.php">Add New Student</a><br><br>

<?php
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<table border='1' cellpadding='8'>";
  echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Class</th><th>Image</th><th>Actions</th></tr>";
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row["id"]."</td>";
    echo "<td>".$row["name"]."</td>";
    echo "<td>".$row["age"]."</td>";
    echo "<td>".$row["class"]."</td>";
    echo "<td><img src='../../../assets/images/students/".$row["image"]."' width='60'></td>";
    echo "<td>
            <a href='view.php?id=".$row["id"]."'>View</a> | 
            <a href='edit.php?id=".$row["id"]."'>Edit</a> | 
            <a href='delete.php?id=".$row["id"]."'>Delete</a>
          </td>";
    echo "</tr>";
  }
  echo "</table>";
} else {
  echo "No students found.";
}
$conn->close();
?>
</body>
</html>
