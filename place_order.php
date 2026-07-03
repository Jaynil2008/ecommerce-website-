<?php
session_start();
include 'db.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 🔐 Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo "<script>alert('⚠️ You must be logged in to place an order.'); window.location.href='login-register.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_SESSION['cart'])) {
    // Get logged in user ID
    $userid = (int)$_SESSION['userid'];

    // 🧠 Get user details from database
    $userQuery = $conn->query("SELECT fullname, email, address FROM user_registration WHERE id = '$userid' LIMIT 1");
    if ($userQuery && $userQuery->num_rows == 1) {
        $userData = $userQuery->fetch_assoc();
        $fullname = mysqli_real_escape_string($conn, $userData['fullname']);
        $email = mysqli_real_escape_string($conn, $userData['email']);
        $address = mysqli_real_escape_string($conn, $userData['address']);
    } else {
        echo "<script>alert('❌ Failed to fetch user details.'); window.history.back();</script>";
        exit;
    }

    // Get selected payment type from form
    $paymenttype = mysqli_real_escape_string($conn, $_POST['paymenttype'] ?? '');

    if (empty($paymenttype)) {
        echo "<script>alert('❌ Payment type is required.'); window.history.back();</script>";
        exit;
    }

    $orderdate = date("Y-m-d H:i:s");
    $totalamount = 0;

    // Calculate total cart amount
    foreach ($_SESSION['cart'] as $item) {
        $totalamount += $item['unitprice'] * $item['quantity'];
    }

    // Generate unique order number
    $orderno = "ORD" . strtoupper(uniqid());

    // Insert into order_master
    $orderMasterSql = "INSERT INTO order_master (userid, orderno, orderdate, paymenttype, totalamount, orderstatus)
                       VALUES ('$userid', '$orderno', '$orderdate', '$paymenttype', '$totalamount', 'Pending')";

    if (mysqli_query($conn, $orderMasterSql)) {
        $orderid = mysqli_insert_id($conn);
        $success = true;

        // Insert each item from cart into order_master_item
        foreach ($_SESSION['cart'] as $item) {
            $itemid = (int)$item['id'];
            $itemname = mysqli_real_escape_string($conn, $item['itemname']);
            $quantity = (int)$item['quantity'];
            $price = (float)$item['unitprice'];
            $total = $price * $quantity;
            $size = isset($item['size']) ? mysqli_real_escape_string($conn, $item['size']) : '';

            $itemSql = "INSERT INTO order_master_item (orderid, itemid, itemname, size, quantity, price, totalamount, createddate)
                        VALUES ('$orderid', '$itemid', '$itemname', '$size', '$quantity', '$price', '$total', NOW())";

            if (!mysqli_query($conn, $itemSql)) {
                $success = false;
                error_log("Error: " . mysqli_error($conn));
                break;
            }
        }

        if ($success) {
            unset($_SESSION['cart']); // Clear cart after success
            if ($paymenttype === 'Online') {
                echo "<script>
                        alert('Order details saved. Redirecting to payment gateway...');
                        window.location.href = 'payment.php?order_id=$orderid&amount=$totalamount';
                      </script>";
            } else {
                echo "<script>
                        alert('🎉 Order placed successfully!  Order No: $orderno');
                        window.location.href = 'index.php';
                      </script>";
            }
        } else {
            // Rollback master order if item insertion failed
            mysqli_query($conn, "DELETE FROM order_master WHERE id = $orderid");
            echo "<script>
                    alert('❌ Failed to insert order items.');
                    window.history.back();
                  </script>";
        }

    } else {
        $errorMsg = mysqli_error($conn);
        echo "<script>
                alert('❌ Failed to place order: $errorMsg');
                window.history.back();
              </script>";
    }

} else {
    echo "<script>
            alert('❌ Invalid request or cart is empty.');
            window.location.href = 'index.php';
          </script>";
}
?>