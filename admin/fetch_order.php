<?php
if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit;
}

$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);

// Fetch order details
$orderQuery = "SELECT * FROM order_master WHERE id = $id";
$orderResult = $conn->query($orderQuery);

if ($orderResult->num_rows == 0) {
    echo "Order not found.";
    exit;
}

$order = $orderResult->fetch_assoc();

// Fetch user details
$userid = intval($order['userid']);
$userQuery = "SELECT * FROM user_registration WHERE id = $userid";
$userResult = $conn->query($userQuery);

$user = $userResult->fetch_assoc();
$fullname = $user ? $user['fullname'] : 'N/A';
$address = $user['address'] ?? 'N/A';

// Display order and user details
echo "<h5>Order No: " . htmlspecialchars($order['orderno']) . "</h5>";
echo "<p><strong>User ID:</strong> " . htmlspecialchars($order['userid']) . "</p>";
echo "<p><strong>Customer Name:</strong> " . htmlspecialchars($fullname) . "</p>";
echo "<p><strong>Address:</strong> " . htmlspecialchars($address) . "</p>";
echo "<p><strong>Order Date:</strong> " . htmlspecialchars($order['orderdate']) . "</p>";
echo "<p><strong>Payment Type:</strong> " . htmlspecialchars($order['paymenttype']) . "</p>";
echo "<p><strong>Status:</strong> " . htmlspecialchars($order['orderstatus']) . "</p>";

// Fetch and display order items
$itemQuery = "SELECT * FROM order_master_item WHERE orderid = $id";
$itemResult = $conn->query($itemQuery);

if ($itemResult->num_rows > 0) {
    $grandTotal = 0;

    echo "<h6 class='mt-3'>Items:</h6>";
    echo "<table class='table table-bordered'>
            <thead>
              <tr>
                <th>Item Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>";

    while ($item = $itemResult->fetch_assoc()) {
        $grandTotal += $item['totalamount'];
        echo "<tr>
                <td>" . htmlspecialchars($item['itemname']) . "</td>
                <td>" . intval($item['quantity']) . "</td>
                <td>₹" . number_format($item['price'], 2) . "</td>
                <td>₹" . number_format($item['totalamount'], 2) . "</td>
              </tr>";
    }

    echo "<tr>
            <td colspan='3' class='text-right'><strong>Grand Total</strong></td>
            <td><strong>₹" . number_format($grandTotal, 2) . "</strong></td>
          </tr>";

    echo "</tbody></table>";
} else {
    echo "<p>No items found for this order.</p>";
}

$conn->close();
?>
