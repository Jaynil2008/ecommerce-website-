<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize

    $sql = "UPDATE item_type SET isactive = 0 WHERE id = $id";


    if ($conn->query($sql) === TRUE) {
        header("Location: item_type.php?msg=Item Type deleted successfully");
    } else {
        header("Location: item_type.php?msg=Error deleting item type: " . $conn->error);
    }
} else {
    header("Location: item_type.php?msg=No ID specified");
}
?>
