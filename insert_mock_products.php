<?php
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Ensure Categories Exist to satisfy Foreign Key Constraint
$conn->query("INSERT IGNORE INTO item_type (id, name, isactive) VALUES (1, 'Electronics', 1), (2, 'Fashion', 1)");

// 2. Insert Products
$sql = "INSERT INTO item_master (itemname, unitprice, quantity, image, isactive, itemtypeid, description) VALUES 
('Premium Headphones', 3500.00, 50, '../../assets/img/image.png', 1, 1, 'High quality noise cancelling headphones.'),
('Smart Watch X', 5999.00, 30, '../../assets/img/image copy.png', 1, 1, 'Next generation smartwatch with health tracking.'),
('Designer T-Shirt', 999.00, 100, '../../assets/img/image copy 2.png', 1, 2, '100% Cotton designer t-shirt.');";

if ($conn->query($sql) === TRUE) {
    echo "New records created successfully! You can now view your products.";
} else {
    echo "Error inserting products: " . $conn->error;
}
$conn->close();
?>
