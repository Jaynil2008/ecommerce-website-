<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // This block runs only when the form is submitted using POST method
    
    $itemtypeid = intval($_POST['itemtypeid']);
    $itemname = $conn->real_escape_string($_POST['itemname']);
    $description = $conn->real_escape_string($_POST['description']);
    $unitprice = floatval($_POST['unitprice']);
    $quantity = intval($_POST['quantity']);
    $isactive = intval($_POST['isactive']);
    $image = '';

    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] !== 0) {
            die("Upload error: " . $_FILES['image']['error']);
        }

        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $image = basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . $image;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            echo "✅ Image uploaded to: $targetFile";
        } else {
            echo "❌ Failed to move uploaded file.";
            echo "<br>Temp: " . $_FILES["image"]["tmp_name"];
            echo "<br>Target: " . $targetFile;
            echo "<br>Permissions: " . substr(sprintf('%o', fileperms('uploads')), -4);
        }
    
    } else {
        die("❌ No file selected.");
    }
    


    $sql = "INSERT INTO item_master (itemtypeid, itemname, description, unitprice, quantity, isactive, image)
            VALUES ($itemtypeid, '$itemname', '$description', $unitprice, $quantity, $isactive, '$image')";

    if ($conn->query($sql) === TRUE) {
        header("Location: item_master.php?msg=Item added successfully");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
