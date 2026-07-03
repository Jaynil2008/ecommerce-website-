<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = intval($_GET['id']);
$update = $conn->query("UPDATE order_master SET orderstatus = 'Accepted' WHERE id = $order_id");

if ($update) {
    echo "<script>alert('✅ Order accepted.'); window.location.href='order_master.php';</script>";
} else {
    echo "<script>alert('❌ Failed to accept order.'); window.history.back();</script>";
}
?>
