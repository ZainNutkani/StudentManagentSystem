<?php
session_start();
include('config/db.php');

// Redirect to login if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: utils/login/login.php");
    exit();
}

// Fetch all students
$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

// Calculate total students and average age (example calculation)
$total_students = mysqli_num_rows($result);
$total_age = 0;

if ($total_students > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $total_age += $row['age'];
        $students[] = $row;
    }
    $avg_age = $total_age / $total_students;
} else {
    $students = [];
    $avg_age = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Student Management</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f2f2f2; }
    .container { width: 80%; margin: auto; margin-top: 30px; background: white; padding: 20px; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background-color: #007bff; color: white; }
    a { text-decoration: none; padding: 8px 15px; background: #007bff; color: white; border-radius: 5px; }
    a:hover { background: #0056b3; }
    .logout { float: right; background: #dc3545; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
    <a href="logout.php" class="logout">Logout</a>

    <p>Total Students: <strong><?php echo $total_students; ?></strong></p>
    <p>Average Age: <strong><?php echo round($avg_age, 2); ?></strong></p>

    <h3>Student List</h3>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Class</th>
        <th>Image</th>
      </tr>

      <?php if (!empty($students)): ?>
        <?php foreach ($students as $student): ?>
          <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo $student['class']; ?></td>
            <td>
              <?php if ($student['image']): ?>
                <img src="uploads/<?php echo $student['image']; ?>" width="60" height="60">
              <?php else: ?>
                N/A
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5">No students found.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>
