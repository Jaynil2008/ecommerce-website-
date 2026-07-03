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
    <title>Zay Shop - About Page</title>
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


     

<!-- HEADER -->
<header class="main-header shadow-sm">
<div class="container-fluid">
<div class="row align-items-center py-3">

    <!-- Logo -->
    <div class="col-md-3 text-center text-md-start">
        <a href="index.php" class="logo text-decoration-none">
            MyShop
        </a>
    </div>

    <!-- Navbar -->
    <div class="col-md-9">
        <nav class="navbar navbar-expand-lg p-0">

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                <ul class="navbar-nav align-items-lg-center gap-lg-4">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="about.php" class="nav-link">About</a>
                    </li>

                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">Contact</a>
                    </li>

                    <!-- Account Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">
                           My Account
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="my_account.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login-register.php">Login / Register</a></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </nav>
    </div>

</div>
</div>
</header>

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['itemname']) ?> - Grocery Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .book-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 40px;
        }
        .book-image {
            max-height: 400px;
            object-fit: contain;
            width: 100%;
        }
        .price {
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
        }
        .btn-cart {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
        }
        .btn-cart:hover {
            background-color: #e0a800;
            color: #fff;
        }
        .hm-minicart {
            position: absolute;
            top: 15px;
            right: 30px;
            z-index: 1000;
        }
        .minicart {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            width: 300px;
            padding: 15px;
        }
        .hm-minicart:hover .minicart {
            display: block;
        }
        .minicart-product-image img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- BOOK DETAILS -->
<div class="container">
   

    <div class="book-container row">
        <div class="col-md-5">
            <img src="admin/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['itemname']) ?>" class="book-image img-fluid">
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

</body>

                            
                            </div>
                            <!-- Tab Menu Content Area End Here -->
                        </div>
                        <!-- Tab Menu Area End Here -->
                    </div>
                </div>
            </section>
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
                            <a rel="nofollow" class="text-light text-decoration-none" target="_blank" href="http://fb.com/templatemo"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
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
                            | Designed by <a rel="sponsored" href="https://templatemo.com/page/1" target="_blank">TemplateMo</a>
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