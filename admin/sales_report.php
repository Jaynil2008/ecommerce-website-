<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch daily sales grouped by order date
$result = $conn->query("
    SELECT DATE(orderdate) AS orderdate, SUM(totalamount) AS daily_sales 
    FROM order_master 
    GROUP BY DATE(orderdate) 
    ORDER BY orderdate DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sales Report</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background-image: url('https://images.unsplash.com/photo-1523275335684-37898b6baf30'); /* Online image */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      font-family: Arial, sans-serif;
    }

    .report-container {
      background-color: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 12px;
      margin-top: 60px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
    }

    table {
      background-color: #fff;
    }

    .table thead {
      background-color: #343a40;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="container report-container">
    <h2>📊 Daily Sales Report</h2>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Date</th>
          <th>Total Sales (₹)</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= date("d M Y", strtotime($row['orderdate'])) ?></td>
            <td><?= number_format($row['daily_sales'], 2) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
