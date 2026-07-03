<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Dashboard counts
$order_count = $conn->query("SELECT COUNT(*) FROM order_master")->fetch_row()[0];
$total_sales = $conn->query("SELECT SUM(totalamount) FROM order_master")->fetch_row()[0];
$total_users = $conn->query("SELECT COUNT(*) FROM user_registration")->fetch_row()[0];
$total_messages = $conn->query("SELECT COUNT(*) FROM contact_messages")->fetch_row()[0];

// Monthly Sales Chart
$sales_data = [];
$sql = "
    SELECT DATE_FORMAT(orderdate, '%b') AS month, 
           SUM(totalamount) AS total 
    FROM order_master 
    GROUP BY MONTH(orderdate)
    ORDER BY MONTH(orderdate)
";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sales_data[$row['month']] = (float)$row['total'];
    }
}

// Fill empty months if needed (optional)
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
foreach ($months as $m) {
    if (!isset($sales_data[$m])) {
        $sales_data[$m] = 0;
    }
}

$labels = json_encode(array_keys($sales_data));
$data = json_encode(array_values($sales_data));
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>e_commerce| Dashboard</title>
 
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <!-- Custom Modern Admin Styles -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
    body, h1, h2, h3, h4, h5, h6, .brand-text, .nav-link p {
        font-family: 'Outfit', sans-serif !important;
    }
    .content-wrapper {
        background-color: #f7f9fc !important;
    }
    .main-sidebar {
        background: #1a1a2e !important;
    }
    .small-box {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .small-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .small-box.bg-gradient-primary {
        background: linear-gradient(135deg, #4facfe, #00f2fe) !important;
    }
    .small-box.bg-gradient-success {
        background: linear-gradient(135deg, #11998e, #38ef7d) !important;
    }
    .small-box.bg-gradient-warning {
        background: linear-gradient(135deg, #fceabb, #f8b500) !important;
        color: #333 !important;
    }
    .small-box.bg-gradient-danger {
        background: linear-gradient(135deg, #ff416c, #ff4b2b) !important;
    }
    .small-box .icon > i {
        opacity: 0.3;
        font-size: 80px;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        border: none;
    }
    .card-header {
        background: white;
        border-bottom: 2px solid #f4f6f9;
        font-weight: 700;
        border-radius: 12px 12px 0 0 !important;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">


   <!-- Sidebar (same as before) -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <img src="dist/img/2.jpg" alt="Logo" class="brand-image img-circle elevation-3">
            <span class="brand-text font-weight-light"> e_commerce</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="dist/img/avatar04.png" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block"> jaynil </a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="order_master.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Order Master</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="item_master.php" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Item Master</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin_view_messages.php" class="nav-link">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>view messages </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="item_type.php" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Item Type</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

    </aside>
 <!-- Content Wrapper -->
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

 <div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <h1>Dashboard <small></small></h1>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">

      <!-- 💼 New Orders -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-primary">
          <div class="inner">
            <h3><?= $order_count ?></h3>
            <p>New Orders</p>
          </div>
          <div class="icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <a href="order_master.php" class="small-box-footer text-white">
            View Orders <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- 💰 Total Sales -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-success">
          <div class="inner">
            <h3>₹<?= number_format($total_sales, 2) ?></h3>
            <p>Total Sales</p>
          </div>
          <div class="icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <a href="order_list.php" class="small-box-footer text-white">
            View Sales <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- 👥 Registered Users -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-warning">
          <div class="inner">
            <h3><?= $total_users ?></h3>
            <p>Registered Users</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
          <a href="user_list.php" class="small-box-footer text-white">
            View Users <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- 📬 Messages -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-danger">
          <div class="inner">
            <h3><?= $total_messages ?></h3>
            <p>Messages</p>
          </div>
          <div class="icon">
            <i class="fas fa-envelope"></i>
          </div>
          <a href="admin_view_messages.php" class="small-box-footer text-white">
            View Messages <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- 📚 Add New item -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-info">
          <div class="inner">
            <h3><i class="fas fa-plus-square"></i></h3>
            <p>Add New item</p>
          </div>
          <div class="icon">
            <i class="fas fa-book"></i>
          </div>
          <a href="item_master.php" class="small-box-footer text-white">
            Add item <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- 🗂 Manage Categories -->
      <div class="col-lg-3 col-6">
        <div class="small-box shadow bg-gradient-secondary">
          <div class="inner">
            <h3><i class="fas fa-tags"></i></h3>
            <p>Manage Categories</p>
          </div>
          <div class="icon">
            <i class="fas fa-folder-open"></i>
          </div>
          <a href="item_type.php" class="small-box-footer text-white">
            Go to Categories <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      
    </div>
     
    <!-- 📈 Sales Chart -->
    <div class="card mt-4">
      <div class="card-header">
        <h3 class="card-title">📊 Monthly Sales Chart</h3>
      </div>
      <div class="card-body">
        <canvas id="salesChart" height="100"></canvas>
      </div>
    </div>
  </section>
</div>

<script>
  const ctx = document.getElementById('salesChart').getContext('2d');
  const salesChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= $labels ?>,
      datasets: [{
        label: 'Sales (₹)',
        data: <?= $data ?>,
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) { return '₹' + value; }
          }
        }
      }
    }
  });
</script>



  <!-- /.content-wrapper -->
   

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
</form>
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
</body>
</html>

]