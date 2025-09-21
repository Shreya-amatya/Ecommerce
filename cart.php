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
    <title>Ecommerce</title>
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
                <li><a class="active" href="cart.php"><i class="fa fa-shopping-bag" aria-hidden="true"></i><sup><?php cart_item(); ?></sup></a></li>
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

    <section class="head">
        <h2>Shopping Cart</h2>
    </section>
    <section id="cart" class="section-p1">

        <table width="100%">
            
                
                <?php
                $total_price=0;
                $user_id=$_SESSION['user_id'];
                $cart_query="SELECT * FROM `cart_details` WHERE user_id=$user_id";
                $result=mysqli_query($conn, $cart_query);

                $result_count=mysqli_num_rows($result);
                if($result_count>0){
                    echo "<thead>
                <tr>
                    <td>Image</td>
                    <td>Product</td>
                    <td>Price</td>
                    <td>Size</td>
                    <td>Quantity</td>
                    <td>Subtotal</td>
                    <td colspan='2'>Operations</td>
                </tr>
            </thead>
            <tbody>";

            while($row=mysqli_fetch_array($result)){
                $product_id=$row['product_id'];
                $cart_quantity = $row['quantity'];
                $cart_size_id = $row['size_id'];

                $select_products="Select * from `products` where product_id='$product_id'";
                $result_products=mysqli_query($conn,$select_products);
                $product_row = mysqli_fetch_assoc($result_products);
                
                $product_title = $product_row['product_title'];
                $product_image = $product_row['product_image'];
                $product_price = $product_row['product_price'];
                $total_price += $product_price * $cart_quantity;
                
                $size_query = "SELECT size_name FROM `size` WHERE size_id = $cart_size_id";
                $size_result = mysqli_query($conn, $size_query);
                $size_row = mysqli_fetch_assoc($size_result);
                $size_name = $size_row ? $size_row['size_name'] : 'N/A';

                ?>

                <form action="" method="POST">
                <tr>
                    <td>
                        <img src="img/products/<?php echo $product_image ?>" alt="">
                    </td>
                    <td><?php echo $product_title ?></td>
                    <td>Rs. <?php echo $product_price; ?>/-</td>
                    <td>
                        <select name='size_id' required>
                            <option value=''>Select Size</option>
                            <?php
                                $select_size = "SELECT * FROM `size`";
                                $result_size = mysqli_query($conn, $select_size);
                                while ($row_size = mysqli_fetch_assoc($result_size)) {
                                    $size_id = $row_size['size_id'];
                                    $size_display = $row_size['size_name'];
                                    $selected = ($size_id == $cart_size_id) ? "selected" : "";
                                    echo "<option value='$size_id' $selected>$size_display</option>";
                                }   
                            ?>
                        </select>
                    </td>
    
                    <td>
                        <input type="number" name="qty" min="1" value="<?php echo $cart_quantity; ?>" required>
                    </td>

                    <td>Rs. <?php echo $product_price * $cart_quantity; ?>/-</td>
                    <td colspan="2">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <input type="hidden" name="existing_size_id" value="<?php echo $cart_size_id; ?>">
                        <input type="submit" name="update_cart" value="Update">
                        <input type="submit" name="remove_cart" value="Remove">
                    </td>                  
                </tr>
                </form>
            
                <?php
                if (isset($_POST['update_cart'])) {
                    if (isset($_POST['product_id']) && isset($_POST['size_id']) && isset($_POST['existing_size_id'])) {
        
                    $product_id = intval($_POST['product_id']);
                    $new_size_id = intval($_POST['size_id']);
                    $existing_size_id = intval($_POST['existing_size_id']);
                    $quantities = intval($_POST['qty']);

                    $update_cart = "UPDATE `cart_details` SET quantity = $quantities, size_id = $new_size_id 
                        WHERE user_id = $user_id AND product_id = $product_id AND size_id = $existing_size_id";
        
                    $result_update = mysqli_query($conn, $update_cart);

                    if ($result_update) {
                        echo "<script>alert('Cart updated successfully.');</script>";
                        echo "<script>window.open('cart.php','_self')</script>";
                    }
                    }
                }

               if (isset($_POST['remove_cart'])) {
                    if (isset($_POST['product_id']) && isset($_POST['existing_size_id'])) {
                        $product_id = intval($_POST['product_id']);
                        $existing_size_id = intval($_POST['existing_size_id']);

                        $delete_cart = "DELETE FROM `cart_details` WHERE user_id = $user_id AND product_id = $product_id AND size_id = $existing_size_id";
                        $result_delete = mysqli_query($conn, $delete_cart);

                        if ($result_delete) {
                            echo "<script>alert('Item removed from cart.');</script>";
                            echo "<script>window.open('cart.php','_self')</script>";
                        }
                    }
                }
            }
                
        }
        else{
            echo"<h2 style='color:gray; width:100%; text-align:center; font-size:25px; font-family:Georgia;'>Cart is empty.</h2>";
        }
        
        ?>
                             
            </tbody>

        </table>
    </section>

    <section id="cart-add" class="section-p1">
        <div id="subtotal">

        
           
                    
                <h3>Cart Totals</h3>
            <table>
                <tr>
                    <td>Cart Subtotal</td>
                    <td>Rs.<?php echo $total_price ?></td>
                </tr>
                <tr>
                    <td>Shipping </td>
                    <td>Free</td>
                </tr>
                <tr style='color:black;'>
                    <td><strong>Total</strong></td>
                    <td><strong>Rs.<?php echo $total_price ?></strong></td>
                </tr>
            </table>
            <a href='aacheckout.php'><button class='normal'>Proceed to checkout</button></a>
            <a href='shop.php'><button>Continue Shopping</button></a>
            
            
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