<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS student_management";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully.<br>";
} else {
  echo "Error creating database: " . $conn->error;
}

// Select the database
$conn->select_db("student_management");

// Create table
$std_table = "CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  program VARCHAR(50),
  class_section VARCHAR(50),
  image VARCHAR(255)
)";

if ($conn->query($std_table) === TRUE) {
  echo "Table 'students' created successfully.";
} else {
  echo "Error creating table: " . $conn->error;
}

$admin_table = "CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
)";

if ($conn->query($admin_table) === TRUE) {
  echo "Table 'admins' created successfully.";
} else {
  echo "Error creating table: " . $conn->error;
}


$conn->close();
?>
