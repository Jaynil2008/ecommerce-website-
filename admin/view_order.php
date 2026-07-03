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

if (!isset($_GET['id'])) {
    die("Order ID is missing.");
}

$order_id = intval($_GET['id']);

// Fetch order data
$order = $conn->query("SELECT * FROM order_master WHERE id = $order_id")->fetch_assoc();

// Fetch order item details with images from item_master
$items = $conn->query("
    SELECT omi.*, im.image 
    FROM order_master_item AS omi 
    LEFT JOIN item_master AS im ON omi.itemid = im.id 
    WHERE omi.orderid = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Order #<?= $order['orderno'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Order #<?= $order['orderno'] ?></h3>
    <p><strong>Date:</strong> <?= $order['orderdate'] ?></p>
    <p><strong>Payment Type:</strong> <?= $order['paymenttype'] ?></p>
    <p><strong>Status:</strong> <?= $order['orderstatus'] ?></p>
    <hr>
    <h4>Order Items</h4>
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>Image</th>
                <th>Item Name</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = $items->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" width="60" height="60" alt="Item Image">
                        <?php else: ?>
                            <span>No Image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($item['itemname']) ?>
                        <?php if (!empty($item['size'])): ?>
                            <br><small class="text-info font-weight-bold">Size: <?= htmlspecialchars($item['size']); ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td>₹<?= number_format($item['totalamount'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="order_master.php" class="btn btn-secondary mt-3">Back to Orders</a>
</body>
</html>

<?php $conn->close(); ?>
