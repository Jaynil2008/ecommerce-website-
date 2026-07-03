<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $isactive = $_POST['isactive'];

    $stmt = $conn->prepare("UPDATE item_type SET name = ?, isactive = ? WHERE id = ?");
    $stmt->bind_param("sii", $name, $isactive, $id);

    if ($stmt->execute()) {
        header("Location: item_type.php?msg=Item+type+updated+successfully");
    } else {
        header("Location: item_type.php?msg=Error+updating+item+type");
    }

    $stmt->close();
    $conn->close();
}
?>
