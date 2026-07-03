<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get IP address and today's date
$ip_address = $_SERVER['REMOTE_ADDR'];
$visit_date = date("Y-m-d");

// Check if this IP already logged today
$check = $conn->prepare("SELECT id FROM visitors WHERE ip_address = ? AND visit_date = ?");
$check->bind_param("ss", $ip_address, $visit_date);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    // New visitor today - insert record
    $insert = $conn->prepare("INSERT INTO visitors (ip_address, visit_date) VALUES (?, ?)");
    $insert->bind_param("ss", $ip_address, $visit_date);
    $insert->execute();
}

// Get total unique visitors (by distinct IP)
$result = $conn->query("SELECT COUNT(DISTINCT ip_address) AS total FROM visitors");
$totalVisitors = ($row = $result->fetch_assoc()) ? $row['total'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Visitors</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
        background: #f0f0f0;
        font-family: Arial, sans-serif;
    }
    .visitor-box {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        margin-top: 100px;
        text-align: center;
    }
    .visitor-box h2 {
        color: #007bff;
    }
    .visitor-count {
        font-size: 48px;
        font-weight: bold;
        color: #28a745;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="visitor-box">
    <h2>👥 Unique Visitors</h2>
    <div class="visitor-count"><?= $totalVisitors ?></div>
    <p>Tracked via IP address in the database.</p>
  </div>
</div>
</body>
</html>
