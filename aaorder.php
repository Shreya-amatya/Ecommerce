<?php
include 'connect.php';
include ('functions/common_function.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to place an order.');</script>";
    echo "<script>window.open('user_login.php','_self');</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$status = 'pending';
$total_products = 0;

$invoice_query = "SELECT invoice_number FROM `user_orders` WHERE user_id = $user_id ORDER BY order_id DESC LIMIT 1";
$result_invoice = mysqli_query($conn, $invoice_query);

if ($row_invoice = mysqli_fetch_assoc($result_invoice)) {
    $invoice_number = $row_invoice['invoice_number'];
} else {
    echo "<script>alert('No invoice found for your orders.');</script>";
    echo "<script>window.open('cart.php','_self');</script>";
    exit();
}


$cart_query = "SELECT * FROM `cart_details` WHERE user_id = $user_id";
$result_cart = mysqli_query($conn, $cart_query);

if (mysqli_num_rows($result_cart) == 0) {
    echo "<script>alert('Your cart is empty!');</script>";
    echo "<script>window.open('cart.php','_self');</script>";
    exit();
}


while ($row_cart = mysqli_fetch_assoc($result_cart)) {
    $product_id = $row_cart['product_id'];
    $quantity = $row_cart['quantity'];
    $total_products += $quantity;

   
    $insert_pending = "INSERT INTO `orders_pending` (user_id, invoice_number, product_id, quantity, order_status) 
                       VALUES ($user_id, $invoice_number, $product_id, $quantity, '$status')";
    mysqli_query($conn, $insert_pending);
}


$empty_cart = "DELETE FROM `cart_details` WHERE user_id = $user_id";
mysqli_query($conn, $empty_cart);

echo "<script>window.open('profile.php','_self');</script>";

?>
