<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemtypeid = $_POST['itemtypeid'];
    $itemname = $_POST['itemname'];
    $description = $_POST['description'];
    $unitprice = $_POST['unitprice'];
    $quantity = $_POST['quantity'];
    $isactive = isset($_POST['isactive']) ? 1 : 0;
    $imagePath = $_POST['image'];

    $sql = "UPDATE item_master SET 
            itemtypeid='$itemtypeid', itemname='$itemname', description='$description',
            unitprice='$unitprice', quantity='$quantity', isactive='$isactive' image='$$imagePath'
            WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: item_master.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    $result = $conn->query("SELECT * FROM item_master WHERE id='$id'");
    $row = $result->fetch_assoc();
}
?>

<form method="POST" action="">
    <label>Item Type ID:</label><input type="text" name="itemtypeid" value="<?= $row['itemtypeid'] ?>"><br>
    <label>Item Name:</label><input type="text" name="itemname" value="<?= $row['itemname'] ?>"><br>
    <label>Description:</label><input type="text" name="description" value="<?= $row['description'] ?>"><br>
    <label>Unit Price:</label><input type="number" name="unitprice" step="0.01" value="<?= $row['unitprice'] ?>"><br>
    <label>Quantity:</label><input type="number" name="quantity" value="<?= $row['quantity'] ?>"><br>
    <label>Is Active:</label><input type="checkbox" name="isactive" <?= $row['isactive'] ? 'checked' : '' ?>><br>
    <input type="submit" value="Update Item">
</form>
