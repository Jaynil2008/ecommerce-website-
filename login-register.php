<?php
session_start();

// Show session timeout alert if redirected after inactivity
if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    echo "<div class='alert alert-warning text-center'>⏰ Your session has expired due to inactivity. Please login again.</div>";
}

// Database connection
$conn = new mysqli("localhost", "root", "", "e_commerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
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
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark d-none d-lg-block" id="templatemo_nav_top" style="border-bottom: 1px solid rgba(0, 243, 255, 0.2); background: #06090f !important;">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2 text-primary"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none font-rajdhani hover-neon" href="mailto:chaudharyjaynil24@gmail.com">chaudharyjaynil24@gmail.com</a>
                    <i class="fa fa-phone mx-2 text-primary"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none font-rajdhani hover-neon" href="tel:9328870823">9328870823</a>
                </div>
                <div>
                    <a class="text-light me-2 hover-neon" href="https://fb.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw"></i></a>
                    <a class="text-light me-2 hover-neon" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw"></i></a>
                    <a class="text-light me-2 hover-neon" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw"></i></a>
                    <a class="text-light hover-neon" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <style>
        .hover-neon { transition: all 0.3s ease; }
        .hover-neon:hover { color: var(--neon-cyan) !important; text-shadow: 0 0 8px var(--neon-cyan-glow); }
    </style>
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

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3" style="background: rgba(19, 26, 42, 0.85) !important;">

<div class="container">

<!-- LOGO -->
<a href="index.php" class="navbar-brand fw-bold">

Zay
</a>

<!-- MOBILE BUTTON -->
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" style="box-shadow: 0 0 10px rgba(0,243,255,0.2);">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarCollapse">

<ul class="navbar-nav ms-auto align-items-center">

<!-- MENU LINKS -->

<li class="nav-item">
<a href="index.php" class="nav-link">Home</a>
</li>

<li class="nav-item">
<a href="about.php" class="nav-link">About Us</a>
</li>


<li class="nav-item">
<a href="contact.php" class="nav-link">Contact Us</a>
</li>
<!-- ================= CART ================= -->

<li class="nav-item dropdown ms-3">

<a class="nav-link dropdown-toggle position-relative btn btn-outline-dark px-3 mt-lg-0 mt-3 d-flex align-items-center"
href="#"
data-bs-toggle="dropdown" style="border-color: var(--neon-cyan); color: var(--neon-cyan) !important;">

<i class="fa fa-shopping-cart me-2"></i>
Cart

<span class="badge bg-danger ms-2">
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

<li class="nav-item dropdown ms-lg-3 mt-lg-0 mt-3">

<a class="nav-link dropdown-toggle btn btn-outline-dark px-3 d-flex align-items-center"
href="#"
id="accountDropdown"
data-bs-toggle="dropdown" style="border-color: var(--neon-purple); color: var(--neon-purple) !important;">

<i class="fa fa-user me-2"></i>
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
<!-- ================= HEADER END ================= -->

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: Arial, sans-serif;
}

/* SECTION */
.auth-section{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background: linear-gradient(135deg,#4facfe,#00f2fe);
padding:40px;
}

/* CONTAINER */
.auth-container{
width:500px;
margin: 0 auto;
}

/* CARD DESIGN */
.auth-box{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

/* TITLE */
.auth-box h2{
text-align:center;
margin-bottom:20px;
color:#333;
}

.nav-tabs {
    border-bottom: 1px solid #dee2e6;
}
.nav-tabs .nav-link {
    color: #495057;
    font-weight: bold;
    border: none;
    border-bottom: 2px solid transparent;
}
.nav-tabs .nav-link:hover {
    border-color: transparent transparent #dee2e6;
}
.nav-tabs .nav-link.active {
    color: #007bff;
    background-color: transparent;
    border-color: transparent transparent #007bff;
}

/* INPUT */
.auth-box input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
}

/* BUTTON */
.auth-box button{
width:100%;
padding:12px;
background:#007bff;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

.auth-box button:hover{
background:#0056b3;
}

/* LINK */
.auth-box a{
font-size:14px;
text-decoration:none;
color:#007bff;
}

.auth-box a:hover{
text-decoration:underline;
}

</style>

<!-- AUTH SECTION START -->
<section class="auth-section">

<div class="auth-container">

<div class="auth-box">

<!-- Nav tabs -->
<ul class="nav nav-tabs justify-content-center mb-4" id="authTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true">Login</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="false">Register</button>
  </li>
</ul>

<!-- Tab panes -->
<div class="tab-content" id="authTabContent">
  <!-- LOGIN SECTION -->
  <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
    <h2>User Login</h2>
    <form action="user_auth.php" method="POST">
      <input type="email" name="email" placeholder="Enter Email Address" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit" name="login">Login</button>
      <br><br>
      <a href="change_password.php">Forgot Password?</a>
    </form>
  </div>
  
  <!-- REGISTER SECTION -->
  <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
    <h2>Create New Account</h2>
    <form action="user_auth.php" method="POST">
      <input type="text" name="full_name" placeholder="Enter Full Name" required>
      <input type="email" name="email" placeholder="Enter Email Address" required>
      <input type="text" name="address" placeholder="Enter Address" required>
      <input type="password" name="password" placeholder="Create Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <button type="submit" name="register">Register</button>
    </form>
  </div>
</div>

</div>

</div>

</section>
<!-- AUTH SECTION END -->

    <!-- Start Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success border-bottom pb-3 border-light logo font-orbitron" style="color: var(--neon-cyan) !important;">Zay<span style="color: var(--neon-purple);">.Tech</span></h2>
                    <ul class="list-unstyled text-light footer-link-list font-rajdhani">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw text-primary"></i>
                            Sector 7G, Neo-Tokyo, 10660
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw text-primary"></i>
                            <a class="text-decoration-none text-muted" href="tel:9328870823">9328870823</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw text-primary"></i>
                            <a class="text-decoration-none text-muted" href="mailto:info@zay.tech">info@zay.tech</a>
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
                    <div class="w-100 my-3 border-top border-light" style="border-color: rgba(255,255,255,0.1) !important;"></div>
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
                        <input type="text" class="form-control" id="subscribeEmail" placeholder="Email address" style="background: rgba(0,0,0,0.5); border-color: var(--neon-cyan);">
                        <div class="input-group-text btn-primary text-light" style="border: 1px solid var(--neon-cyan);">Subscribe</div>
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