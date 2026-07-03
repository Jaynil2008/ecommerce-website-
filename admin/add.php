<?php
include 'db.php'; // or your connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $isactive = $_POST['isactive'];

    $stmt = $conn->prepare("INSERT INTO item_type (name, isactive) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $isactive);
    
    if ($stmt->execute()) {
        header("Location: item_type.php?msg=Item type added successfully");
    } else {
        header("Location: item_type.php?msg=Error adding item type");
    }
    exit;
}
?>
