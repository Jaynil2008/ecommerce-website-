<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "UPDATE item_master SET isactive = 0 WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: item_master.php");
    exit;
} else {
    echo "Error deleting item: " . $conn->error;
}
?>
