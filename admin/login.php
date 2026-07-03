<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get inputs
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$hashed_password = hash('sha256', $password);

// Check credentials
$sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Login Failed</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: 'Invalid username or password!',
                    confirmButtonText: 'Try Again'
                }).then(() => {
                    window.location.href = 'login.html'; // Redirect back to login form
                });
            });
        </script>
    </head>
    <body></body>
    </html>
    <?php
}
$conn->close();
?>
