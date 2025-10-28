<?php
include('../../../config/db.php');
$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";
if ($conn->query($sql) === TRUE) {
  echo "Student deleted successfully.<br>";
  echo "<a href='list.php'>Go Back</a>";
} else {
  echo "Error deleting record: " . $conn->error;
}
$conn->close();
?>
