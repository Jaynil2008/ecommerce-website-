<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "e_commerce");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $conn->real_escape_string($_POST['customerName'] ?? '');
    $email = $conn->real_escape_string($_POST['customerEmail'] ?? '');
    $subject = $conn->real_escape_string($_POST['contactSubject'] ?? '');
    $message = $conn->real_escape_string($_POST['contactMessage'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>alert('Please fill out all required fields.'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO contact_messages (name, email, subject, message, status, submitted_at) VALUES ('$name', '$email', '$subject', '$message', 'Pending', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
    }
}
$conn->close();
?>
