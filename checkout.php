<?php
include 'connect.php';
include ('functions/common_function.php');
session_start();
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
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li class="search" style="margin-left: 40px;">
                    <form class="search-container" action="search_product.php" method="get">
                        <input type="text" placeholder="Search" name="search_data">
                        <input type="submit" value="Search" name="search_data_product">
                        
                    </form>
                </li>
                <li><a href="cart.php"><i class="fa fa-shopping-bag" aria-hidden="true"></i></a></li>
                <li class="account-dropdown">
                    <a href="#"><i class="fa fa-user-o" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-username">Hello, <strong><?php echo isset($_SESSION['user_username']) ? htmlspecialchars($_SESSION['user_username']) : 'User'; ?></strong></li>

                        <?php if (isset($_SESSION['user_id'])) { ?>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="orders.php">Orders</a></li>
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
            <a href="cart.html"><i class="fa fa-shopping-bag" aria-hidden="true"></i></a>
            <i id="bar" class="fa fa-bars" aria-hidden="true"></i>
        </div>
    </section>
 

 <?php
            if(!isset($_SESSION['user_id'])){
                include 'user_login.php';
            }else{
                include 'aapayment.php';
            }


            ?>


    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="img/gem.png" alt="" width="200" height="50">
            <h4>Contact</h4>
            <p><strong>Phone: </strong>5239028 / 9837284732</p>
            <p><strong>Hours: </strong>10:00 - 18:00, Mon - Sat</p>
        </div>

        <div class="col">
            <h4>About</h4>
            <a href="#">About us</a>
            <a href="#">Contact us</a>
        </div>
        <div class="col">
            <h4>My Account</h4>
            <a href="#">Sign In</a>
            <a href="#">View Cart</a>
        </div>
        <div class="copyright">
            <p> &copy 2025, FormaFit Ecommerce Website</p>
        </div>
    </footer>




    <script src="script.js"></script>

</body>

</html>