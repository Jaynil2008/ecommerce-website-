<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "e_commerce");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    $sql = "SELECT * FROM item_type where isactive=1";
    $result = mysqli_query($conn,$sql);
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
<a href="index.php" class="nav-link active">Home</a>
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

</div>

</div>
</nav>

<!-- ================= NAVBAR END ================= -->
<!-- ================= HEADER END ================= -->


    <!-- Modal -->
    <div class="modal fade" id="templatemo_search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="w-100 pt-1 mb-5 text-right">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="get" class="modal-content modal-body border-0 p-0 bg-transparent">
                <div class="input-group mb-2">
                    <input type="text" class="form-control text-light" id="inputModalSearch" name="q" placeholder="Search ...">
                    <button type="submit" class="input-group-text bg-success text-light border-0">
                        <i class="fa fa-fw fa-search text-white"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Start Banner Hero -->
    <section class="banner-area py-5" style="background: linear-gradient(135deg, rgba(11, 15, 25, 0.9), rgba(19, 26, 42, 0.9)), url('assets/img/banner_img_02.jpg') center/cover; min-height: 60vh; display: flex; align-items: center; position: relative; overflow: hidden;">
        <!-- Neon Grid Overlay -->
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: linear-gradient(rgba(0, 243, 255, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 243, 255, 0.1) 1px, transparent 1px); background-size: 50px 50px; z-index: 0; opacity: 0.3; perspective: 1000px; transform: rotateX(60deg) translateY(-100px) scale(2);"></div>
        
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center">
                <div class="col-lg-6 text-light text-center text-lg-start">
                    <h1 class="font-orbitron display-4 fw-bold mb-3" style="text-shadow: 0 0 20px var(--neon-cyan);"><span style="color: var(--neon-cyan);">FUTURE</span> AWAITS</h1>
                    <p class="lead mb-4 font-rajdhani" style="font-size: 1.5rem; color: #cbd5e1;">Discover the next generation of premium gear. Step into the light.</p>
                    <a href="#products" class="btn btn-primary btn-lg">Explore Collection</a>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-center">
                     <!-- A futuristic decorative element instead of a static image -->
                     <div style="width: 300px; height: 300px; border-radius: 50%; border: 2px dashed var(--neon-purple); margin: 0 auto; display: flex; align-items: center; justify-content: center; animation: spin 20s linear infinite; box-shadow: inset 0 0 50px rgba(176, 38, 255, 0.2), 0 0 50px rgba(176, 38, 255, 0.2);">
                         <div style="width: 250px; height: 250px; border-radius: 50%; border: 2px solid var(--neon-cyan); display: flex; align-items: center; justify-content: center; animation: spin-reverse 15s linear infinite;">
                             <i class="fa fa-cube fa-5x" style="color: var(--neon-cyan); text-shadow: 0 0 20px var(--neon-cyan-glow); animation: pulse 2s ease-in-out infinite;"></i>
                         </div>
                     </div>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        @keyframes spin { 100% { transform: rotate(360deg); } }
        @keyframes spin-reverse { 100% { transform: rotate(-360deg); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); opacity: 0.8; } 50% { transform: scale(1.1); opacity: 1; } }
    </style>
    <!-- End Banner Hero -->
<!-- ================= PROMO SECTION START ================= -->
<section class="py-5 bg-space border-top border-bottom" style="border-color: rgba(255,255,255,0.05) !important;">
<div class="container">
<div class="row g-4">

<!-- Promo 1 -->
<div class="col-md-4">
<div class="card bg-surface border-0 h-100" style="background: linear-gradient(180deg, rgba(19,26,42,1) 0%, rgba(11,15,25,1) 100%);">
<div style="height: 200px; overflow: hidden; position: relative;">
    <img src="assets/img/banner_img_01.jpg" class="card-img-top object-fit-cover w-100 h-100" style="opacity: 1;" alt="Offer">
    <div style="position: absolute; inset: 0; background: linear-gradient(to top, var(--bg-surface), transparent);"></div>
</div>
<div class="card-body text-center position-relative mt-n4">
<h4 class="fw-bold text-light font-orbitron" style="text-shadow: 0 0 10px rgba(255,255,255,0.3);">CYBER DEALS</h4>
<p class="text-muted font-rajdhani mb-4">Up to 50% off on selected hyper-gear. Upgrade your arsenal today.</p>
<a href="index.php" class="btn btn-primary w-100">Access Database</a>
</div>
</div>
</div>

<!-- Promo 2 -->
<div class="col-md-4">
<div class="card bg-surface border-0 h-100" style="background: linear-gradient(180deg, rgba(19,26,42,1) 0%, rgba(11,15,25,1) 100%);">
<div style="height: 200px; overflow: hidden; position: relative;">
    <img src="assets/img/category_img_02.jpg" class="card-img-top object-fit-cover w-100 h-100" style="opacity: 1;" alt="Offer">
    <div style="position: absolute; inset: 0; background: linear-gradient(to top, var(--bg-surface), transparent);"></div>
</div>
<div class="card-body text-center position-relative mt-n4">
<h4 class="fw-bold text-light font-orbitron" style="text-shadow: 0 0 10px rgba(255,255,255,0.3);">NEW PROTOCOLS</h4>
<p class="text-muted font-rajdhani mb-4">Discover the latest tech integrations in our network hub.</p>
<a href="index.php" class="btn btn-success w-100">Initialize</a>
</div>
</div>
</div>

<!-- Promo 3 -->
<div class="col-md-4">
<div class="card bg-surface border-0 h-100" style="background: linear-gradient(180deg, rgba(19,26,42,1) 0%, rgba(11,15,25,1) 100%);">
<div style="height: 200px; overflow: hidden; position: relative;">
    <img src="assets/img/category_img_01.jpg" class="card-img-top object-fit-cover w-100 h-100" style="opacity: 1;" alt="Offer">
    <div style="position: absolute; inset: 0; background: linear-gradient(to top, var(--bg-surface), transparent);"></div>
</div>
<div class="card-body text-center position-relative mt-n4">
<h4 class="fw-bold text-light font-orbitron" style="text-shadow: 0 0 10px rgba(255,255,255,0.3);">FAST TRAVEL</h4>
<p class="text-muted font-rajdhani mb-4">Zero-gravity shipping on all network requests above ₹999.</p>
<a href="index.php" class="btn btn-danger w-100">Execute Order</a>
</div>
</div>
</div>

</div>
</div>
</section>
<!-- ================= PROMO SECTION END ================= -->

  <section id="products" class="product-area li-laptop-product pt-5 pb-5 bg-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <style>
                    .object-fit-cover {
                        object-fit: cover;
                    }
                    .text-truncate {
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    }
                </style>

                <?php
                $types = mysqli_query($conn, "SELECT * FROM item_type WHERE isactive = 1");
                while ($type = mysqli_fetch_assoc($types)) {
                    echo "<h3 class='section-title font-orbitron'>{$type['name']}</h3>";
                    echo "<div class='row'>";

                    $type_id = $type['id'];
                    $items = mysqli_query($conn, "SELECT * FROM item_master WHERE isactive = 1 AND itemtypeid = $type_id");

                    while ($item = mysqli_fetch_assoc($items)) {
                        $original_price = $item['unitprice'];
                        $discount = isset($item['discount']) ? $item['discount'] : 0;
                        $discounted_price = $original_price - ($original_price * ($discount / 100));
                        ?>
                        
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="card shadow-sm w-100 d-flex flex-column h-100 pb-3"> <!-- Added pb-3 for some padding at bottom -->
                                <!-- Bigger Image Container -->
                                <div class="position-relative" style="height: 250px; overflow: hidden; background-color: #0b0f19;">
                                    <img src="admin/admin/<?php echo $item['image']; ?>" class="card-img-top w-100 h-100 object-fit-cover" style="opacity: 1;" alt="<?php echo $item['itemname']; ?>">
                                    <!-- Neon Glow Overlay -->
                                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, #0b0f19, transparent 50%);"></div>
                                </div>

                                <!-- Card Content -->
                                <div class="card-body d-flex flex-column px-3 pt-4"> <!-- Adjusted padding -->
                                    <h5 class="card-title text-truncate font-rajdhani mb-2" style="color: var(--neon-cyan); font-size: 1.25rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;"><?php echo $item['itemname']; ?></h5>
                                    
                                    <p class="card-text mb-3">
                                        <span class="font-orbitron" style="color: var(--neon-pink); font-size: 1.2rem; text-shadow: 0 0 5px rgba(255, 42, 133, 0.4);">₹<?php echo number_format($discounted_price, 2); ?></span>
                                    </p>
                                    
                                    <div class="mt-auto">
                                    <form action="add_to_cart.php" method="post" class="d-flex flex-column gap-2 w-100">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="itemname" value="<?= htmlspecialchars($item['itemname']) ?>">
                                        <input type="hidden" name="unitprice" value="<?= $item['unitprice'] ?>">
                                        <input type="hidden" name="image" value="<?= $item['image'] ?>">
                                        <input type="hidden" name="item_id" value="<?= $item['id']; ?>">

                                        <!-- Size Selection (if applicable based on type) -->
                                        <?php if(strpos(strtolower($type['name']), 'shoe') !== false || strpos(strtolower($type['name']), 'cloth') !== false || strpos(strtolower($type['name']), 'wear') !== false || strpos(strtolower($type['name']), 'dress') !== false): ?>
                                            <div class="input-group input-group-sm mb-2">
                                                <span class="input-group-text bg-dark text-light border-secondary font-rajdhani" style="border-color: rgba(0,243,255,0.3) !important;">Size</span>
                                                <select name="size" class="form-select bg-dark text-light font-rajdhani" style="border-color: rgba(0,243,255,0.3) !important;" required>
                                                    <option value="" disabled selected>Choose...</option>
                                                    <?php if(strpos(strtolower($type['name']), 'shoe') !== false): ?>
                                                        <option value="UK 6">UK 6</option>
                                                        <option value="UK 7">UK 7</option>
                                                        <option value="UK 8">UK 8</option>
                                                        <option value="UK 9">UK 9</option>
                                                        <option value="UK 10">UK 10</option>
                                                        <option value="UK 11">UK 11</option>
                                                    <?php else: ?>
                                                        <option value="S">S</option>
                                                        <option value="M">M</option>
                                                        <option value="L">L</option>
                                                        <option value="XL">XL</option>
                                                        <option value="XXL">XXL</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        <?php endif; ?>

                                        <div class="d-flex justify-content-between align-items-end w-100">
                                            <!-- Quantity Input -->
                                            <div class="d-flex align-items-center">
                                                <input type="number" 
                                                    name="quantity" 
                                                    value="1" 
                                                    min="1" 
                                                    max="<?= $item['quantity']; ?>" 
                                                    class="form-control text-center me-2 font-orbitron text-light"
                                                    style="width:60px; height:38px; background: rgba(0,0,0,0.4); border-color: rgba(0,243,255,0.3); border-radius: 4px;" 
                                                    required> 
                                            </div>

                                            <div class="d-flex gap-2">
                                                <a href="book_detail.php?id=<?= $item['id']; ?>" 
                                                class="btn btn-outline-dark" 
                                                style="padding: 8px 12px;" 
                                                title="View Details">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <button type="submit" name="add_to_cart" class="btn btn-primary d-flex align-items-center justify-content-center" style="padding: 8px 12px;" title="Add to Cart">
                                                    <i class="fa fa-shopping-cart"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                    echo "</div><br>";
                }
                ?>
            </div>
        </div>
    </div>
</section>
    <!-- End Featured Product -->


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