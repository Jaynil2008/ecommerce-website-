<?php

include 'db.php'; // Ensure this connects to 'online_book_store'
include 'session.php';
// Fetch user details if logged in
$fullname = $email = $address = "";
if (isset($_SESSION['userid'])) {
    $userid = intval($_SESSION['userid']);
    $result = $conn->query("SELECT fullname, email, address FROM user_registration WHERE id = $userid LIMIT 1");
if ($user = $result->fetch_assoc()) {
    $fullname = $user['fullname'];
    $email = $user['email'];
    $address = $user['address']; // 🆕 Auto-fill address
}

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Zay Shop eCommerce HTML CSS Template</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
<!--
    
TemplateMo 559 Zay Shop

https://templatemo.com/tm-559-zay-shop

-->
</head>

<body>
    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:chaudharyjaynil24@gmail.com">chaudharyjaynil24@gmail.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:9328870823">9328870823</a>
                </div>
                <div>
                    <a class="text-light" href="https://fb.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Close Top Nav -->
<?php


/* ================= CART CALCULATION ================= */

$cart_total = 0;
$cart_count = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_total += $item['unitprice'] * $item['quantity'];
        $cart_count += $item['quantity'];
    }
}
?>

<!-- ================= NAVBAR START ================= -->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">

<div class="container">

<!-- LOGO -->
<a href="index.php" class="navbar-brand fw-bold text-dark">

Zay
</a>

<!-- MOBILE BUTTON -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarCollapse">

<ul class="navbar-nav ms-auto align-items-center">

<!-- MENU LINKS -->

<li class="nav-item">
<a href="index.php" class="nav-link active">Home</a>
</li>

<li class="nav-item">
<a href="about.php" class="nav-link">About Us</a>
</li>


<li class="nav-item">
<a href="contact.php" class="nav-link">Contact Us</a>
</li>
<!-- ================= CART ================= -->
<!-- ================= CART ================= -->

<li class="nav-item dropdown ms-3">

<a class="nav-link dropdown-toggle position-relative btn btn-primary px-3"
href="#"
data-bs-toggle="dropdown">

<i class="fa fa-shopping-cart"></i>
Cart

<span class="badge bg-danger ms-1">
<?= $cart_count ?>
</span>

</a>

<ul class="dropdown-menu dropdown-menu-end shadow p-3"
style="width:320px; max-height:400px; overflow-y:auto;">

<?php if (!empty($_SESSION['cart'])): ?>

<?php foreach ($_SESSION['cart'] as $key=>$item): ?>

<li class="border-bottom pb-2 mb-2">

<div class="d-flex align-items-center">

<!-- PRODUCT IMAGE -->

<img src="admin/admin/<?= $item['image']; ?>"
width="60"
height="60"
class="rounded">


<!-- PRODUCT DETAILS -->
<div class="ms-2 flex-grow-1">

<b><?= $item['itemname']; ?></b><br>
<?php if(!empty($item['size'])): ?>
    <small class="text-info font-orbitron">Size: <?= $item['size']; ?></small><br>
<?php endif; ?>

<small class="text-muted">
₹<?= $item['unitprice']; ?> × <?= $item['quantity']; ?>
</small>

</div>

<!-- REMOVE BUTTON -->
<a href="?remove=<?= $key ?>"
class="btn btn-sm btn-danger">
<i class="fa fa-times"></i>
</a>

</div>

</li>

<?php endforeach; ?>

<li><hr class="dropdown-divider"></li>

<li class="text-end mb-2">
<b>Total : ₹<?= number_format($cart_total,2); ?></b>
</li>

<li class="mb-2">
<a href="cart.php"
class="btn btn-dark w-100">
View Cart
</a>
</li>

<li>
<a href="checkout.php"
class="btn btn-success w-100">
Checkout
</a>
</li>

<?php else: ?>

<li class="text-center">

<img src="img/empty-cart.png"
width="80"
class="mb-2"><br>

<b>Your Cart is Empty</b>

</li>

<?php endif; ?>

</ul>

</li>

<li class="nav-item dropdown ms-3">

<a class="nav-link dropdown-toggle btn btn-outline-dark px-3"
href="#"
id="accountDropdown"
data-bs-toggle="dropdown">

<i class="fa fa-user me-1"></i>
My Account

</a>
<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">

<?php if(isset($_SESSION['userid'])) { ?>

    <li><a class="dropdown-item" href="my_account.php">My Account</a></li>
    <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>

    <li><hr class="dropdown-divider"></li>

    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>

<?php } else { ?>

    <li><a class="dropdown-item" href="login-register.php">Login / Registration</a></li>

<?php } ?>

</ul>

</li>

</ul>
</div>

</div>
</nav>

    <style>
        .checkout-container {
            background: var(--bg-surface);
            border: var(--border-neon);
            padding: 35px;
            border-radius: 12px;
            box-shadow: var(--shadow-neon);
            color: var(--text-main);
        }
        .cart-table th {
            background: rgba(0,0,0,0.5) !important;
            color: var(--neon-cyan) !important;
            border-bottom: var(--border-neon) !important;
        }
        .cart-table td {
            color: var(--text-main);
            border-color: rgba(255, 255, 255, 0.1);
            vertical-align: middle;
            text-align: center;
        }
        .cart-table img {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: transparent;
            padding: 3px;
            border-radius: 6px;
        }
    </style>
<div class="container mt-5 mb-5 checkout-container">
    <h2 class="mb-4 font-orbitron text-primary">🧾 Checkout</h2>

    <!-- 🛒 Display Cart Items -->
    <h4 class="font-orbitron text-primary">Your Cart</h4>
    <table class="table table-bordered cart-table">
        <thead class="thead-dark">
        <tr>
            <th>Image</th>
            <th>Book</th>
            <th>Price (₹)</th>
            <th>Qty</th>
            <th>Total (₹)</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $item_total = $item['unitprice'] * $item['quantity'];
                $total += $item_total;

                $imageSrc = "admin/admin/" . htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8');
                $altText = htmlspecialchars($item['itemname'], ENT_QUOTES, 'UTF-8');

                echo "<tr>
                        <td><img src='{$imageSrc}' alt='{$altText}'></td>
                        <td>
                            {$altText}
                            " . (!empty($item['size']) ? "<br><small class='text-info font-orbitron'>Size: " . htmlspecialchars($item['size']) . "</small>" : "") . "
                        </td>
                        <td>₹" . number_format($item['unitprice'], 2) . "</td>
                        <td>" . htmlspecialchars($item['quantity']) . "</td>
                        <td>₹" . number_format($item_total, 2) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>🛒 Your cart is empty.</td></tr>";
        }
        ?>
        <tr>
            <th colspan="4" class="text-right">Grand Total</th>
            <th>₹<?php echo number_format($total, 2); ?></th>
        </tr>
        </tbody>
    </table>

    <!-- 🧍 Customer Details Form -->
    <?php if (!empty($_SESSION['cart'])): ?>
    <form method="POST" action="place_order.php" class="mt-4">
        <div class="form-group">
            <label for="fullname">Full Name:</label>
            <input type="text" name="fullname" id="fullname" class="form-control"
                   value="<?php echo htmlspecialchars($fullname); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea name="address" id="address" class="form-control" rows="3"
                      placeholder="Enter your delivery address" required><?php echo htmlspecialchars($address); ?></textarea>
        </div>

        <div class="form-group">
            <label for="paymenttype">Payment Type:</label>
            <select name="paymenttype" id="paymenttype" class="form-control" required>
                <option value="">-- Select Payment Method --</option>
                <option value="COD">Cash on Delivery</option>
                <option value="Online">Online Payment</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">✅ Place Order</button>
    </form>
    <?php endif; ?>
</div>

    <!-- Modal -->
    <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="w-100 pt-1 mb-5 text-right">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="get" class="modal-content modal-body border-0 p-0">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" id="inputModalSearch" name="q" placeholder="Search ...">
                    <button type="submit" class="input-group-text bg-success text-light">
                        <i class="fa fa-fw fa-search text-white"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>


  
<br>
<br>
    <!-- End Featured Product -->


    <!-- Start Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success border-bottom pb-3 border-light logo">Zay Shop</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw"></i>
                            123 Consectetur at ligula 10660
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none" href="tel:9328870823">9328870823</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none" href="mailto:chaudharyjaynil24@gmail.com">chaudharyjaynil24@gmail.com</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Products</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Luxury</a></li>
                        <li><a class="text-decoration-none" href="#">Sport Wear</a></li>
                        <li><a class="text-decoration-none" href="#">Men's Shoes</a></li>
                        <li><a class="text-decoration-none" href="#">Women's Shoes</a></li>
                        <li><a class="text-decoration-none" href="#">Popular Dress</a></li>
                        <li><a class="text-decoration-none" href="#">Gym Accessories</a></li>
                        <li><a class="text-decoration-none" href="#">Sport Shoes</a></li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Further Info</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Home</a></li>
                        <li><a class="text-decoration-none" href="#">About Us</a></li>
                        <li><a class="text-decoration-none" href="#">Shop Locations</a></li>
                        <li><a class="text-decoration-none" href="#">FAQs</a></li>
                        <li><a class="text-decoration-none" href="#">Contact</a></li>
                    </ul>
                </div>

            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="col-auto">
                    <label class="sr-only" for="subscribeEmail">Email address</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control bg-dark border-light" id="subscribeEmail" placeholder="Email address">
                        <div class="input-group-text btn-success text-light">Subscribe</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100 bg-black py-3">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light">
                            Copyright &copy; 2021 Company Name 
                            | Designed by <a rel="sponsored" href="https://templatemo.com" target="_blank">TemplateMo</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <!-- End Footer -->

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <!-- End Script -->
</body>

</html>