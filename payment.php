<?php
session_start();
include 'db.php';

if (!isset($_GET['order_id']) || !isset($_GET['amount'])) {
    header('Location: index.php');
    exit;
}

$order_id = intval($_GET['order_id']);
$amount = floatval($_GET['amount']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mock processing
    
    // Update order status to paid
    $conn->query("UPDATE order_master SET orderstatus = 'Paid' WHERE id = $order_id");
    
    echo "<script>
        alert('Payment successful! Your order has been placed.');
        window.location.href = 'index.php';
    </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Payment - Zay Shop</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background: #fff;
        }
        body {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-container">
            <h2 class="text-center mb-4">Secure Online Payment</h2>
            
            <div class="alert alert-info">
                <strong>Amount to Pay:</strong> ₹<?= number_format($amount, 2) ?>
            </div>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Name on Card</label>
                    <input type="text" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="mb-3">
                    <label>Card Number</label>
                    <input type="text" class="form-control" placeholder="0000 0000 0000 0000" pattern="\d{16}" title="Please enter a valid 16-digit card number" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label>Expiry Date</label>
                        <input type="text" class="form-control" placeholder="MM/YY" pattern="(0[1-9]|1[0-2])\/?([0-9]{2})" title="Please enter a valid expiry date (MM/YY)" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label>CVV</label>
                        <input type="password" class="form-control" placeholder="•••" pattern="\d{3,4}" title="Please enter a valid 3 or 4 digit CVV" maxlength="4" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 mt-3" style="background-color: #198754; border-color: #198754;">Pay ₹<?= number_format($amount, 2) ?></button>
                <a href="index.php" class="btn btn-outline-danger w-100 mt-2" style="color: #dc3545; border-color: #dc3545;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
