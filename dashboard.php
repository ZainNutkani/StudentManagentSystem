<?php
include('config/config.php');
include('config/db.php');

// Redirect to login if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: utils/login/login.php");
    exit();
}

// Search logic
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch students (filtered if search provided)
if (!empty($search)) {
    $sql = "SELECT * FROM students 
            WHERE name LIKE '%$search%' 
               OR email LIKE '%$search%' 
               OR program LIKE '%$search%'
            ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Student Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #273c75;
            color: white;
            padding: 15px;
            text-align: center;
            position: relative;
        }
        .navbar h1 {
            margin: 0;
            font-size: 24px;
        }
        .logout {
            position: absolute;
            right: 20px;
            top: 15px;
            background-color: #e84118;
            color: white;
            padding: 8px 15px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout:hover {
            background-color: #c23616;
        }
        .container {
            margin: 30px auto;
            width: 90%;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-box input[type="text"] {
            padding: 10px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .search-box button {
            padding: 10px 15px;
            border: none;
            background-color: #40739e;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background-color: #2f5d8a;
        }
        .btn {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .btn-add {
            background-color: #44bd32;
        }
        .btn-edit {
            background-color: #487eb0;
        }
        .btn-delete {
            background-color: #e84118;
        }
        .btn-fee {
            background-color: #9b59b6;
        }
        .btn-fee:hover {
            background-color: #8e44ad;
        }

        .btn:hover {
            opacity: 0.9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #40739e;
            color: white;
        }
        tr:hover {
            background-color: #f1f2f6;
        }
        img {
            border-radius: 50%;
            width: 50px;
            height: 50px;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #888;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>Student Management Dashboard</h1>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">
    <div class="header-actions">
        <form class="search-box" method="get" action="dashboard.php">
            <input type="text" name="search" placeholder="Search by name, email, or program..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
        <a href="utils/crud/add.php" class="btn btn-add">+ Add Student</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Program</th>
            <th>Class Section</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="utils/crud/uploads/<?= htmlspecialchars($row['image']) ?>" alt="Student Image">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= htmlspecialchars($row['gender'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['program'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['class_section'] ?? '-') ?></td>
                    <td>
                        <a href="utils/crud/edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="utils/crud/delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                        <a href="utils/calculation/fee_slip.php?id=<?= $row['id'] ?>" class="btn btn-fee">Fee Slip</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9" class="no-data">No students found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
