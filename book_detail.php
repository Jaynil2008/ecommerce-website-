<?php
session_start();
include 'db.php';

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = intval($_POST['book_id']);
    $name = $_POST['book_name'];
    $price = floatval($_POST['book_price']);
    $qty = intval($_POST['qty']);
    $image = $_POST['book_image'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'itemname' => $name,
            'unitprice' => $price,
            'quantity' => $qty,
            'image' => $image
        ];
    }

    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

// Get book details
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$book_id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM item_master WHERE id = $book_id AND isactive = 1");
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "<h2>Book not found.</h2>";
    exit;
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

    <!-- Book Detail Styles -->
    <style>
        .book-container {
            background: var(--bg-surface);
            border: var(--border-glass);
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            padding: 30px;
            margin-top: 40px;
            color: var(--text-main);
        }
        .book-image {
            max-height: 400px;
            object-fit: contain;
            width: 100%;
            border-radius: var(--border-radius);
        }
        .price {
            font-size: 28px;
            font-weight: bold;
            color: var(--neon-pink);
            text-shadow: 0 0 5px rgba(255, 42, 133, 0.4);
            font-family: 'Orbitron', sans-serif;
        }
        .btn-cart {
            background-color: transparent;
            color: var(--neon-cyan);
            border: 1px solid var(--neon-cyan);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: inset 0 0 10px rgba(0, 243, 255, 0.1);
            transition: all 0.3s ease;
        }
        .btn-cart:hover {
            background-color: var(--neon-cyan);
            color: #000;
            box-shadow: 0 0 20px var(--neon-cyan-glow);
        }
        .book-container h2 {
            color: var(--neon-cyan);
            text-shadow: 0 0 10px rgba(0, 243, 255, 0.3);
        }
    </style>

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
<a href="index.php" class="nav-link ">Home</a>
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


    <!-- BOOK DETAILS -->
<div class="container">
   

    <div class="book-container row">
        <div class="col-md-5">
            <img src="admin/admin/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['itemname']) ?>" class="book-image img-fluid">
        </div>
        <div class="col-md-7">
            <h2><?= htmlspecialchars($book['itemname']) ?></h2>
            <p class="text-muted">Grocery ID: <?= $book['id'] ?> | Type ID: <?= $book['itemtypeid'] ?></p>
            <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>
            <p class="price">₹<?= number_format($book['unitprice'], 2) ?></p>
            <p><strong>Available Quantity:</strong> <?= $book['quantity'] ?></p>

            <!-- Add to Cart Form -->
            <form action="" method="post" class="mt-3">
                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                <input type="hidden" name="book_name" value="<?= htmlspecialchars($book['itemname']) ?>">
                <input type="hidden" name="book_price" value="<?= $book['unitprice'] ?>">
                <input type="hidden" name="book_image" value="<?= htmlspecialchars($book['image']) ?>">

                <label for="qty">Quantity:</label>
                <input type="number" name="qty" id="qty" value="1" min="1" max="<?= $book['quantity'] ?>" class="form-control w-25 d-inline-block">

                <button type="submit" name="add_to_cart" class="btn btn-cart mt-2">Add to Cart</button>
            </form>
        </div>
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