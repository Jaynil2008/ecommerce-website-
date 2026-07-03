<?php
session_start();

// === Database Connection ===
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ==========================
// 🔐 USER REGISTRATION
// ==========================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {
    $fullname = $conn->real_escape_string(trim($_POST['full_name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $email; // Using email as username
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = $conn->real_escape_string(trim($_POST['address'])); // 🆕 Address field

    if ($password !== $confirm_password) {
        echo "<script>alert('❌ Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    // Check if email already exists
    $check = $conn->query("SELECT id FROM user_registration WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('❌ Email already registered.'); window.history.back();</script>";
        exit;
    }

    // Insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $usertypeid = 2; // Normal user
    $createddate = date('Y-m-d H:i:s');
    $isactive = 1;

    $stmt = $conn->prepare("INSERT INTO user_registration (usertypeid, username, password, email, fullname, address, createddate, isactive) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssi", $usertypeid, $username, $hashed_password, $email, $fullname, $address, $createddate, $isactive);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registration successful! You can now login.'); window.location.href='login-register.php';</script>";
    } else {
        echo "<script>alert('❌ Registration failed. Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
}

// ==========================
// 🔓 USER LOGIN
// ==========================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM user_registration WHERE email = '$email' AND isactive = 1 LIMIT 1");

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            // ✅ Set user session
            $_SESSION['userid'] = $user['id'];
            $_SESSION['username'] = $user['fullname'];
            $_SESSION['useremail'] = $user['email'];
            $_SESSION['LAST_ACTIVITY'] = time(); // ⏰ Start session timer

            echo "<script>alert('✅ Login successful.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('❌ Invalid password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('❌ No user found with this email.'); window.history.back();</script>";
    }
}
?>