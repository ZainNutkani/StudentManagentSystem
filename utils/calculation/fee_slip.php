<?php
include('../../config/db.php');

if (!isset($_GET['id'])) {
    echo "Invalid request!";
    exit;
}

$id = $_GET['id'];

// Fetch student info
$sql = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "Student not found!";
    exit;
}

$student = $result->fetch_assoc();

// Fee calculation
$program = strtoupper(trim($student['program']));
$credit_hours = isset($_GET['credits']) ? (int)$_GET['credits'] : 15; // Default: 15

switch ($program) {
    case 'BSCS':
        $per_credit_fee = 10000;
        break;
    case 'BBA':
        $per_credit_fee = 8000;
        break;
    case 'BSAI':
        $per_credit_fee = 7000;
        break;
    default:
        $per_credit_fee = 9000; // Default for other programs
}

$total_fee = $per_credit_fee * $credit_hours;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fee Slip - <?= htmlspecialchars($student['name']) ?></title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #eef3fa;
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
      width: 450px;
      text-align: center;
    }

    h1 {
      color: #9b59b6;
      margin-bottom: 20px;
      font-size: 24px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 15px 0;
      font-size: 15px;
    }

    td {
      padding: 8px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    .fee-summary {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 10px;
      margin-top: 10px;
      font-weight: bold;
    }

    .input-group {
      margin: 15px 0;
      text-align: left;
    }

    input[type="number"] {
      padding: 8px;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      background: #9b59b6;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
      width: 100%;
    }

    button:hover {
      background: #8e44ad;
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
    <h1>Fee Slip</h1>
    <table>
      <tr><td><strong>Name:</strong></td><td><?= htmlspecialchars($student['name']) ?></td></tr>
      <tr><td><strong>Program:</strong></td><td><?= htmlspecialchars($student['program']) ?></td></tr>
      <tr><td><strong>Email:</strong></td><td><?= htmlspecialchars($student['email']) ?></td></tr>
    </table>

    <form method="get" action="">
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="input-group">
        <label><strong>Credit Hours:</strong></label>
        <input type="number" name="credits" min="1" value="<?= $credit_hours ?>" required>
      </div>
      <button type="submit">Recalculate Fee</button>
    </form>

    <div class="fee-summary">
      Per Credit Hour Fee: Rs <?= number_format($per_credit_fee) ?><br>
      Total Fee (<?= $credit_hours ?> credits): <strong>Rs <?= number_format($total_fee) ?></strong>
    </div>

    <a href="../../dashboard.php" class="back-btn">Back to Dashboard</a>
  </div>
</body>
</html>
