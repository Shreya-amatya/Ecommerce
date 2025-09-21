<?php
include ('./connect.php');


   


//getting products
function getproducts(){
    global $conn;

    //condition to check isset or not
    if(!isset($_GET['category'])){
    $select_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 ORDER BY RAND() LIMIT 0,12";
                $result_query=mysqli_query($conn,$select_query);
                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];

                    echo "<div class='product'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                        <h5>$product_title</h5>
                        <span>$category_title</span>
                       <h4>Rs.$product_price</h4>
                    <div class='star'>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                    </div>
                    
                    </div>
                    <a href='product_details.php?product_id=$product_id' class='view'>View</i></a>
                    <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div> ";
                }
    }
}


//getting new arrivals
function new_arrivals(){
    global $conn;

    //condition to check isset or not
    if(!isset($_GET['category'])){
    $select_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 ORDER BY p.date DESC 
                         LIMIT 4";
                $result_query=mysqli_query($conn,$select_query);
                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];

                    echo "<div class='product new'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                        <h5>$product_title</h5>
                        <span>$category_title</span>
                       <h4>Rs.$product_price</h4>
                    <div class='star'>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                    </div>
                    
                    </div>
                    <a href='product_details.php?product_id=$product_id' class='view'>View</i></a>
                    <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div> ";
                }
    }
}


//getting all products
function get_all_products(){
    global $conn;

    //condition to check isset or not
    if(!isset($_GET['category'])){
    $select_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 ORDER BY RAND() ";
                $result_query=mysqli_query($conn,$select_query);
                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];

                    echo "<div class='product'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                        <h5>$product_title</h5>
                        <span>$category_title</span>
                    <div class='star'>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                    </div>
                    <h4>Rs.$product_price</h4>
                    </div>
                    <a href='product_details.php?product_id=$product_id' class='view'>View</i></a>
                    <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div> ";
                }
    }

}


//getting unique categories
function get_unique_categories(){
    global $conn;

    //condition to check isset or not
    if(isset($_GET['category'])){
        $category_id=$_GET['category'];
    $select_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 WHERE p.category_id=$category_id";
                $result_query=mysqli_query($conn,$select_query);

                $num_of_rows=mysqli_num_rows($result_query);
                if($num_of_rows==0){
                    echo"<h2 style='color:gray; width:100%; text-align:center; font-size:25px; font-family:Georgia;'> No results found.</h2>";
                }



                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];

                    echo "<div class='product'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                        <h5>$product_title</h5>
                        <span>$category_title</span>
                    <div class='star'>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                    </div>
                    <h4>Rs.$product_price</h4>
                    </div>
                    <a href='product_details.php?product_id=$product_id' class='view'>View</i></a>
                    <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div> ";
                }
    }
}



//displaying categories in shop 
function getcategories(){
    global $conn;
      $select_categories="SELECT * FROM `categories`";
            $result_categories=mysqli_query($conn,$select_categories);
            while($row_data=mysqli_fetch_assoc($result_categories)){
                $category_title=$row_data['category_title'];
                $category_id=$row_data['category_id'];
                $category_image=$row_data['category_image'];
                 echo "<div class='fe-box'>
                    <img style='width:100px; height:150px;' src='img/features/$category_image' alt='$category_title'>
                    <a href='shop.php?category=$category_id'>$category_title</a>
                </div>";
            }
           
        
}



//searching products function
function search_product(){
    global $conn;

    if(isset($_GET['search_data_product'])){
        $search_data_value=$_GET['search_data'];

        $search_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 WHERE product_keywords LIKE '%$search_data_value%'";
                $result_query=mysqli_query($conn,$search_query);
                 $num_of_rows=mysqli_num_rows($result_query);
                if($num_of_rows==0){
                    echo"<h2 style='color:gray; width:100%; text-align:center; font-size:25px; font-family:Georgia;'> No results match. No products found on this category.</h2>";
                }

                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];

                    echo "<div class='product'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                        <h5>$product_title</h5>
                        <span>$category_title</span>
                    <div class='star'>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                        <i class='fa fa-star-o' aria-hidden='true'></i>
                    </div>
                    <h4>Rs.$product_price</h4>
                    </div>
                    <a href='#' class='view'>View</i></a>
                    <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div> ";
                }
    }
}

//view details functions
function view_details(){
    global $conn;

    if (isset($_POST['add_to_cart'])) {
        @session_start();
        
        if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('Please login to add items to cart.')</script>";
            echo "<script>window.open('index.php','_self')</script>";
            exit();
        }
        $user_id = $_SESSION['user_id']; 
        $product_id = intval($_POST['product_id']);
        $size_id = intval($_POST['size_id']);
        $product_quantity = intval($_POST['product_quantity']);

        // Get current product stock
        $product_query = "SELECT product_quantity FROM `products` WHERE product_id = $product_id";
        $product_result = mysqli_query($conn, $product_query);
        $product_row = mysqli_fetch_assoc($product_result);
        $available_quantity = $product_row['product_quantity'];

        // Check if requested quantity exceeds stock
        if ($product_quantity > $available_quantity) {
            echo "<script>alert('Only $available_quantity items are available in stock.')</script>";
            echo "<script>window.open('shop.php','_self')</script>";
            exit();
        }

        $select_query = "SELECT * FROM `cart_details` WHERE user_id = $user_id AND product_id = $product_id AND size_id = $size_id";
        $result_query = mysqli_query($conn, $select_query);

        if (mysqli_num_rows($result_query) > 0) {
            echo "<script>alert('This item is already present inside the cart.')</script>";
            echo "<script>window.open('shop.php','_self')</script>";
        } else {
            $insert_query = "INSERT INTO `cart_details` (product_id, user_id, quantity, size_id) VALUES ($product_id, $user_id, $product_quantity, '$size_id')";
            

            if(mysqli_query($conn, $insert_query)){
                
                $new_stock = $available_quantity - $product_quantity;
                $update_stock = "UPDATE `products` SET product_quantity = $new_stock WHERE product_id = $product_id";
                mysqli_query($conn, $update_stock);

            echo "<script>alert('This item is added to the cart.')</script>";
            echo "<script>window.open('shop.php','_self')</script>";
        }}
    }     
    if(isset($_GET['product_id'])){
    if(!isset($_GET['category'])){

        $product_id=$_GET['product_id'];
        $select_query="SELECT p.*, c.category_title 
                 FROM `products` p 
                 JOIN `categories` c ON p.category_id = c.category_id 
                 WHERE product_id=$product_id";
                $result_query=mysqli_query($conn,$select_query);
                while($row=mysqli_fetch_assoc($result_query)){
                    $product_id=$row['product_id'];
                    $product_title=$row['product_title'];
                    $product_description=$row['product_description'];
                    $product_image=$row['product_image'];
                    $product_price=$row['product_price'];
                    $category_id=$row['category_id'];
                     $category_title = $row['category_title'];
                    $available_quantity=$row['product_quantity'];

                    
            $stock_status = ($available_quantity > 0) ? "In Stock" : "Out of Stock";
                
                    echo "<section id='prodetails' class='section-p1'>
                    <div class='single-pro-image'>
                        <img src='img/products/$product_image' width='100%' height='600px'  id='MainImg' alt='$product_title'>
                        </div>

                        <div class='single-pro-details'>
                            <h6>$category_title</h6>
                            <h4>$product_title </h4>
                            <h2>Rs. $product_price</h2>
                            <p><strong>$stock_status</strong></p>";
                        
                           if ($available_quantity > 0) {
                echo "<form action='' method='POST'>
                        <select name='size_id' required>
                            <option value=''>Select Size</option>";

                $select_size = "SELECT * FROM `size`";
                $result_size = mysqli_query($conn, $select_size);
                while ($row_size = mysqli_fetch_assoc($result_size)) {
                    $size_name = $row_size['size_name'];
                    $size_id = $row_size['size_id'];
                    $selected = ($size_name == "XL") ? "selected" : "";
                    echo "<option value='$size_id' $selected>$size_name</option>";
                }

                echo "</select>
                      <input type='number' name='product_quantity' value='1' min='1' max='$available_quantity' required>
                      <input type='hidden' name='product_id' value='$product_id'>
                      <button type='submit' name='add_to_cart'>Add to Cart</button>
                      </form>";
            }

                           echo"<h4>Product Details</h4>
                            <span>$product_description</span>
                            
                        </div> 
                        <a class='back' href='shop.php'>Go back</a>
                    </section>";
                }
            }
        }
    }

//getting related products
function get_related_products() {
    global $conn;

    // Check if product_id is set in URL
    if (isset($_GET['product_id'])) {

        $product_id = $_GET['product_id'];

        // First, fetch the category_id of the currently viewed product
        $category_query = "SELECT category_id FROM products WHERE product_id = $product_id";
        $category_result = mysqli_query($conn, $category_query);

        if ($category_row = mysqli_fetch_assoc($category_result)) {

            $category_id = $category_row['category_id'];

            // Now fetch related products with the same category_id, excluding the current product
            $select_query = "SELECT p.*, c.category_title 
                             FROM `products` p 
                             JOIN `categories` c ON p.category_id = c.category_id 
                             WHERE p.category_id = $category_id AND p.product_id != $product_id
                             ORDER BY RAND() LIMIT 4";

            $result_query = mysqli_query($conn, $select_query);


            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image = $row['product_image'];
                $product_price = $row['product_price'];
                $category_title = $row['category_title'];

                echo "<div class='product'>
                        <img src='img/products/$product_image' alt='$product_title'>
                        <div class='description'>
                            <h5>$product_title</h5>
                            <span>$category_title</span>
                            <h4>Rs. $product_price</h4>
                            <div class='star'>
                                <i class='fa fa-star-o' aria-hidden='true'></i>
                                <i class='fa fa-star-o' aria-hidden='true'></i>
                                <i class='fa fa-star-o' aria-hidden='true'></i>
                                <i class='fa fa-star-o' aria-hidden='true'></i>
                                <i class='fa fa-star-o' aria-hidden='true'></i>
                            </div>
                        </div>
                        <a href='product_details.php?product_id=$product_id' class='view'>View</a>
                        <a href='index.php?add_to_cart=$product_id'><i class='fa fa-shopping-cart cart' aria-hidden='true'></i></a>
                    </div>";
            }
        }
    }
}

//cart function
function cart(){
    if(isset($_GET['add_to_cart'])){
        global $conn;
         if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('Please login to add items to cart.')</script>";
            echo "<script>window.open('index.php','_self')</script>";
            exit();
        }
        $user_id=($_SESSION['user_id']);
        $get_product_id=$_GET['add_to_cart'];
        $select_query="Select * from `cart_details` where user_id=$user_id and product_id=$get_product_id";
        $result_query=mysqli_query($conn,$select_query);

         $num_of_rows=mysqli_num_rows($result_query);
                if($num_of_rows>0){
                    echo"<script>alert('This item is already present inside the cart.')</script>";
                    echo"<script>window.open('shop.php','_self')</script>";
                }else{
                   $insert_query="INSERT INTO `cart_details` (product_id,user_id,quantity, size_id) VALUES ($get_product_id, $user_id,1,1)";
                   $result_query=mysqli_query($conn,$insert_query);
                   echo"<script>alert('This item is added to the cart')</script>";
                    echo"<script>window.open('shop.php','_self')</script>";
                }

    }

}


//function to get cart item numbers
/*
function cart_item(){
     if(isset($_GET['add_to_cart'])){
        global $conn;
         if (isset($_SESSION['user_id'])) {
        $user_id = intval($_SESSION['user_id']);
    } else {
        echo 0; // If user not logged in, cart count is 0
        return;
    }

        $select_query="Select * from `cart_details` where user_id=$user_id";
        $result_query=mysqli_query($conn,$select_query);

         $count_cart_items=mysqli_num_rows($result_query);
     }else{
        
        global $conn;
       
        $select_query="Select * from `cart_details` where user_id=$user_id";
        $result_query=mysqli_query($conn,$select_query);

         $count_cart_items=mysqli_num_rows($result_query);     
    }
    echo $count_cart_items;
    
}
    */

function cart_item(){
     global $conn;
    @session_start(); // Ensure session is started

    if (isset($_SESSION['user_id'])) {
        $user_id = intval($_SESSION['user_id']);

        $select_query = "SELECT * FROM `cart_details` WHERE user_id = $user_id";
        $result_query = mysqli_query($conn, $select_query);

        $count_cart_items = mysqli_num_rows($result_query);
        echo $count_cart_items;
    } else {
        echo 0;
    }
}



//Total price function
function total_cart_price(){
    global $conn;
    $user_id=1;
    $total_price=0;
    $cart_query="SELECT * FROM `cart_details` WHERE user_id=$user_id";
    $result=mysqli_query($conn, $cart_query);
    while($row=mysqli_fetch_array($result)){
        $product_id=$row['product_id'];
        $select_products="Select * from `products` where product_id='$product_id'";
        $result_products=mysqli_query($conn,$select_products);

        while($row_product_price=mysqli_fetch_array($result_products)){
           $product_price=array($row_product_price['product_price']); 
           $product_values=array_sum($product_price);
            $total_price+=$product_values;
        
        }

    }
    echo $total_price;

}


//get user order details
function get_user_order_details(){
   
     global $conn;
     $user_id=($_SESSION['user_id']);
     $get_details="Select * from `user_table` where user_id=$user_id";
     $result_query=mysqli_query($conn,$get_details);
     while($row_query=mysqli_fetch_array($result_query)){
        if(!isset($_GET['edit_account'])){
             if(!isset($_GET['my_orders'])){
                 if(!isset($_GET['delete_account'])){
                    $get_orders="Select * from `user_orders` where user_id=$user_id and payment_status='unpaid'";
                    $result_orders_query=mysqli_query($conn,$get_orders);
                    $row_count=mysqli_num_rows($result_orders_query);
                    if($row_count>0){
                        echo "<div class='orders-summary'>
    <h3>You have <span>$row_count</span> pending orders.</h3>
    <a href='profile.php?my_orders' class='order-btn'>Order Details</a>
</div>";
                    }else{
                         echo "<div class='orders-summary'>
    <h3>You have zero pending orders.</h3>
    <a href='shop.php?my_orders' class='order-btn'>Explore Products</a>
</div>";

                    }
                 }
             }
        }

     }
}

?>





