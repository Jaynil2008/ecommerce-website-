<?php
session_start();
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM user_registration ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registered Users</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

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
    .badge-success {
      background-color: #28a745;
    }
    .badge-danger {
      background-color: #dc3545;
    }
    .search-box {
      max-width: 300px;
      margin-left: auto;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h4>Registered Users</h4>
    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">← Dashboard</a>
  </div>

  <input type="text" id="searchInput" class="form-control mb-3 search-box" placeholder="Search users...">

  <div class="table-responsive">
    <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered table-hover" id="userTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Full Name</th>
          <th>Created</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= date("d M Y", strtotime($row['createddate'])) ?></td>
          <td>
            <?php if ($row['isactive'] == 1): ?>
              <span class="badge badge-success">Active</span>
            <?php else: ?>
              <span class="badge badge-danger">Inactive</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
      <div class="alert alert-warning">No registered users found.</div>
    <?php endif; ?>
  </div>
</div>

<!-- jQuery for Search Filter -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
  $('#searchInput').on('keyup', function () {
    var value = $(this).val().toLowerCase();
    $('#userTable tbody tr').filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
  });
</script>

</body>
</html>

<?php $conn->close(); ?>
