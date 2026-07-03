<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM order_master ORDER BY orderdate DESC");

$total_sales = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order List - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: sans-serif;
    }
    .container {
      margin-top: 40px;
    }
    .table th {
      background-color: #343a40;
      color: #fff;
    }
    .badge-warning { background-color: #ffc107; color: #212529; }
    .badge-success { background-color: #28a745; }
    .badge-danger { background-color: #dc3545; }
    .badge-secondary { background-color: #6c757d; }
    .footer-total {
      background-color: #e9ecef;
      font-weight: bold;
    }
    .btn-custom {
      margin-right: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="mb-3 d-flex justify-content-between align-items-center">
    <h3>📦 Order List</h3>
    <div>
      <a href="dashboard.php" class="btn btn-sm btn-outline-success btn-custom">
        <i class="fas fa-arrow-left"></i> Dashboard
      </a>
      <button class="btn btn-sm btn-outline-primary" onclick="window.print();">
        <i class="fas fa-print"></i> Print
      </button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>#Order No</th>
          <th>User ID</th>
          <th>Order Date</th>
          <th>Status</th>
          <th>Payment</th>
          <th>Total (₹)</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['orderno']) ?></td>
            <td><?= htmlspecialchars($row['userid']) ?></td>
            <td><?= date("d M Y", strtotime($row['orderdate'])) ?></td>
            <td>
              <?php
              $status = $row['orderstatus'];
              $badge = 'secondary';
              if ($status == 'Pending') $badge = 'warning';
              elseif ($status == 'Completed') $badge = 'success';
              elseif ($status == 'Cancelled') $badge = 'danger';
              ?>
              <span class="badge badge-<?= $badge ?>"><?= $status ?></span>
            </td>
            <td><?= htmlspecialchars($row['paymenttype'] ?? 'N/A') ?></td>
            <td>₹<?= number_format($row['totalamount'], 2) ?></td>
          </tr>
          <?php $total_sales += $row['totalamount']; ?>
        <?php endwhile; ?>
      </tbody>
      <tfoot class="footer-total">
        <tr>
          <td colspan="5" class="text-right">Total Sales:</td>
          <td>₹<?= number_format($total_sales, 2) ?></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

