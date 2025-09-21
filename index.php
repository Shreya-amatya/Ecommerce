<?php
include 'connect.php';
include ('functions/common_function.php');
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<body>
    <section id="header">
        <a href="#"><img src="img/gem.png" width="200px" height="50px" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a class="active" href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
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

    <section id="hero">
        <div class="hero-sec">
            <div class="offer">
                <br><br><br>
                <h4>Trade-in-offer</h4>
                <h2>Super value deals</h2>
                <h1>On all products</h1>
                <p>Save more with up to 50% off!</p>
                <button>Shop Now</button>
            </div>

            <div class="quote">
                <h2 style="margin-left: 10px; width:65%;">"Wear your</h2>
                <h2 style="margin-left: 150px; margin-top:10px; padding:5px;">motivation."</h2>
            </div>

        </div>

    </section>



    <section id="feature" class="section-p1">
        <div class="fe-box">
            <img src="img/features/f1.png" alt="">
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f2.png" alt="">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f3.png" alt="">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f4.png" alt="">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f5.png" alt="">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f6.png" alt="">
            <h6>Free Support</h6>
        </div>
    </section>

    <?php
    cart();
    ?>

    <section id="product1" class="section-p1">
        <h2>Featured Products</h2><br><br>
        <div class="pro-container">

            <?php
            getproducts();
                
            ?>

        </div>
    </section>

    <section id="banner">
        <div class="banner-box">
            <h2>Winter Sale</h2>
            <h3>Up to 50% Off Activewear!</h3>
        </div>
        <div class="banner-box banner-box2">
            <h2>New Arrivals</h2>
            <h3> – Trendy, Comfy, Performance-Ready</h3>
        </div>
        <div class="banner-box banner-box3">
            <h2></h2>
            <h3>“Train like a beast, look like a beauty.”</h3>
        </div>
    </section>

    <section id="product1" class="section-p1">
        <h2>New Arrivals </h2>
        <div class="pro-container">
            <?php
            new_arrivals(); 
            ?>
            <div class="product new">
                <img src="img/products/new4.jpg" alt="">
                <div class="description">
                    <h5>White crop top</h5>
                    <span>Women's tops</span>
                    <div class="star">
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <h4>Rs.750</h4>
                </div>
                <a href='#' class='view'>View</i></a>
                <a href="#"><i class="fa fa-shopping-cart cart" aria-hidden="true"></i></a>
            </div>
            <div class="product new">
                <img src="img/products/blue.jpg" alt="">
                <div class="description">
                    <h5>Blue Windbreaker</h5>
                    <span>Women's tracking suit</span>
                    <div class="star">
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <h4>Rs.650</h4>
                </div>
                <a href="#"><i class="fa fa-shopping-cart cart" aria-hidden="true"></i></a>
            </div>
            <div class="product new">
                <img src="img/products/new2.jpg" alt="">
                <div class="description">
                    <h5>Striped Pants</h5>
                    <span>Women's pants</span>
                    <div class="star">
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <h4>Rs.450</h4>
                </div>
                <a href="#"><i class="fa fa-shopping-cart cart" aria-hidden="true"></i></a>
            </div>
            <div class="product new">
                <img src="img/products/new3.jpg" alt="">
                <div class="description">
                    <h5>Casual Tshirt</h5>
                    <span>Men's tops</span>
                    <div class="star">
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <h4>Rs.450</h4>
                </div>
                <a href="#"><i class="fa fa-shopping-cart cart" aria-hidden="true"></i></a>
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




    <script src="script.js"></script>


</body>

</html>