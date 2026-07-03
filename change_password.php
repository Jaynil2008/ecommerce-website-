<?php
session_start();
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['userid'])) {
    header("Location: login-register.php");
    exit;
}

$userid = $_SESSION['userid'];
$message = "";

// Change password logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM user_registration WHERE id = ?");
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $hashed_password)) {
        $message = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Current password is incorrect.</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle'></i> New passwords do not match.</div>";
    } else {
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE user_registration SET password = ? WHERE id = ?");
        $update->bind_param("si", $new_hashed_password, $userid);
        if ($update->execute()) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Password changed successfully.</div>";
        } else {
            $message = "<div class='alert alert-danger'><i class='fas fa-bug'></i> Error updating password. Try again later.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🔒 Change Password - Online Book Store</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
        background: linear-gradient(120deg, #f1f1f1, #e0e0e0);
        font-family: 'Segoe UI', sans-serif;
    }
    .container {
        max-width: 500px;
        background: white;
        margin-top: 80px;
        padding: 30px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        border-radius: 10px;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: none;
    }
    h3 {
        font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="text-center mb-4">
    <h3><i class="fas fa-key"></i> Change Password</h3>
    <p class="text-muted">Keep your account secure by changing your password.</p>
  </div>

  <?= $message ?>

  <form method="post">
    <div class="form-group">
      <label><i class="fas fa-lock"></i> Current Password</label>
      <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
    </div>
    <div class="form-group">
      <label><i class="fas fa-lock-open"></i> New Password</label>
      <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required minlength="">
    </div>
    <div class="form-group">
      <label><i class="fas fa-lock-open"></i> Confirm New Password</label>
      <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required minlength="">
    </div>

    <div class="d-flex justify-content-between mt-4">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Password</button>
      <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
  </form>
</div>

</body>
</html>