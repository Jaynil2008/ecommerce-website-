<?php
session_start();

// ⏰ Session Timeout Configuration
$timeout_duration = 60; // 15 minutes

// 🔒 Check if session expired
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login-register.php?timeout=1");
    exit();
}

// ⏱ Update last activity timestamp
$_SESSION['LAST_ACTIVITY'] = time();

// 🛒 Add to Cart Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $itemname = $_POST['itemname'];
    $unitprice = $_POST['unitprice'];
    $image = $_POST['image'];
    $quantity = intval($_POST['quantity']);
    $size = isset($_POST['size']) ? $_POST['size'] : '';

    // Create a unique cart key based on Product ID and Size natively
    $cart_key = $id . ($size !== '' ? '_' . $size : '');

    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Update quantity if exact item + size exists
    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$cart_key] = [
            'id' => $id,
            'itemname' => $itemname,
            'unitprice' => $unitprice,
            'image' => $image,
            'quantity' => $quantity,
            'size' => $size
        ];
    }

    header("Location: index.php");
    exit();
}
?>