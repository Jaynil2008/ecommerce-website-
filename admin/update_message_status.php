<?php
session_start();
$conn = new mysqli("localhost", "root", "", "e_commerce");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id']) && isset($_POST['status'])) {
    $id = (int)$_POST['id'];
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "UPDATE contact_messages SET status = '$status' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href='admin_view_messages.php';</script>";
    } else {
        echo "<script>alert('Error updating status: " . $conn->error . "'); window.history.back();</script>";
    }
}
$conn->close();
?>
