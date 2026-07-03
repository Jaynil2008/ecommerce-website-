<?php
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $conn = new mysqli("localhost", "root", "", "e_commerce");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $id = intval($_GET['id']);
    $sql = "DELETE FROM contact_messages WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_view_messages.php?deleted=1");
        exit;
    } else {
        echo "Error deleting message.";
    }

    $conn->close();
} else {
    echo "Invalid request.";
}
?>
