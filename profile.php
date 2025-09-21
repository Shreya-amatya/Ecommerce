<?php
include 'connect.php';
include ('functions/common_function.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to view your cart.');</script>";
    echo "<script>window.open('index.php','_self');</script>";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome <?php echo $_SESSION['user_username']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<body>
    <section id="header">
        <a href="#"><img src="img/gem.png" width="200px" height="50px" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a  href="index.php">Home</a></li>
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
                    <a href="#" class="active"><i class="fa fa-user-o" aria-hidden="true"></i></a>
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

     <section id="profile" class="profile">
        <div class="column">
            <ul>
                <li>
                    <a href="#"><h4>Your Profile</h4></a>
                </li>
                <li>
                    <img src="img/features/f1.png" class="profile_img" alt="">
                </li>
                <li>
                    <a href="profile.php">Pending orders</a>
                </li>
                <li>
                    <a href="profile.php?edit_account">Edit account</a>
                </li>
                <li>
                    <a href="profile.php?my_orders">My orders</a>
                </li>
                <li>
                    <a href="profile.php?delete_account">Delete Account</a>
                </li>
            </ul>

        </div>
        <div class="profile-section">
            <?php
            get_user_order_details();
            if(isset($_GET['edit_account'])){
                include 'edit_account.php';
            }
             if(isset($_GET['my_orders'])){
                include 'aauser_orders.php';
            }
             if(isset($_GET['delete_account'])){
                include 'delete_account.php';
            }
            ?>
            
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