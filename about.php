<?php
include 'connect.php';
include ('functions/common_function.php');
@session_start(); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - FORMAFIT</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

     <section id="header">
        <a href="#"><img src="img/gem.png" width="200px" height="50px" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a class="active" href="about.php">About</a></li>
                <li class="search" style="margin-left: 40px;">
                    <form class="search-container" action="search_product.php" method="get">
                        <input type="text" placeholder="Search" name="search_data">
                        <input type="submit" value="Search" name="search_data_product">

                    </form>
                </li>
                <li><a href="cart.php"><i class="fa fa-shopping-bag" aria-hidden="true"></i><sup><?php cart_item(); ?></sup></a></li>
                <li class="account-dropdown">
                    <a href="#"><i class="fa fa-user-o" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-username">Hello, <strong><?php echo isset($_SESSION['user_username']) ? htmlspecialchars($_SESSION['user_username']) : 'User'; ?></strong></li>

                        <?php if (isset($_SESSION['user_id'])) { ?>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="profile.php?my_orders">Orders</a></li>
                        <li><a href="logout.php">Logout</a></li>
                        <?php } else { ?>
                        <li><a href="user_login.php">Login</a></li>
                        <li><a href="user_registration.php">Register</a></li>
                        <?php } ?>
                    </ul>
                </li>
                <a href="#" id="close"><i class="fa fa-times" aria-hidden="true"></i></a>
            </ul>

        </div>
        <div id="mobile">
            <a href="cart.html"><i class="fa fa-shopping-bag" aria-hidden="true"></i><sup>
                    <?php cart_item(); ?>
                </sup></a>
            <i id="bar" class="fa fa-bars" aria-hidden="true"></i>
        </div>
    </section>

    <section class="about-hero">
        <div class="about-content">
            <h1>About FORMAFIT</h1>
            <p>Activewear for Every Move - Empowering Your Performance</p>
        </div>
    </section>

    <section class="about-section section-p1">
        <div class="about-text">
            <h2>Our Mission</h2>
            <p>At FORMAFIT, activewear means more than style — it's about comfort, confidence, and high-performance. We are committed to delivering quality, functional, and fashionable activewear for those who move with purpose — whether it's at the gym, on the track, or in daily life.</p>
        </div>

        <div class="about-text">
            <h2>Explore Our Categories</h2>
            <h4>Men's Activewear</h4>
            <ul>
                <li><strong>Tops:</strong> T-Shirts, Tank Tops, Long Sleeve Shirts, Compression Shirts</li>
                <li><strong>Bottoms:</strong> Joggers, Sweatpants, Shorts, Leggings</li>
                <li><strong>Outerwear:</strong> Hoodies, Jackets, Windbreakers</li>
            </ul>

            <h4>Women's Activewear</h4>
            <ul>
                <li><strong>Tops:</strong> T-Shirts, Tank Tops, Long Sleeve Shirts, Sports Bras, Compression Tops</li>
                <li><strong>Bottoms:</strong> Joggers, Sweatpants, Shorts, Leggings</li>
                <li><strong>Outerwear:</strong> Hoodies, Jackets, Windbreakers, Cropped Jackets</li>
            </ul>
        </div>

        <div class="about-text">
            <h2>Why Choose FORMAFIT?</h2>
            <p>FORMAFIT blends innovation, comfort, and sustainability so your activewear performs as hard as you do. Our breathable, durable fabrics are designed to support your every movement, empowering you to stay motivated and confident — every step, lift, or sprint of the way.</p>
        </div>
    </section>

  <footer class="section-p1">
    <div class="col">
        <img class="logo" src="img/gem.png" alt="FORMAFIT Logo" width="200" height="50">
        <h4>Contact</h4>
        <p><strong>Phone:</strong> 5239028 / 9837284732</p>
        <p><strong>Email:</strong> support@formafit.com</p>
    </div>

    <div class="col">
        <h4>About</h4>
        <a href="about.php">About Us</a>
    </div>

    <div class="col">
        <h4>Shop - Men</h4>
        <a href="#">Men's Tops</a>
        <a href="#">Men's Bottoms</a>
        <a href="#">Men's Outerwear</a>
    </div>

    <div class="col">
        <h4>Shop - Women</h4>
        <a href="#">Women's Tops </a>
        <a href="#">Women's Bottoms</a>
        <a href="#">Women's Outerwear</a>
    </div>

    <div class="col">
        <h4>My Account</h4>
        <a href="user_login.php">Sign In</a>
        <a href="cart.php">View Cart</a>
        <a href="profile.php?my_orders">My Orders</a>
    </div>

    <div class="copyright">
        <p>&copy; 2025 FORMAFIT - Activewear for Every Move</p>
    </div>
</footer>

</body>
</html>
