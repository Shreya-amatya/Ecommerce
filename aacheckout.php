<?php
include 'connect.php';
include ('functions/common_function.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to proceed.');</script>";
    echo "<script>window.open('user_login.php','_self');</script>";
    exit();
}

$user_id = $_SESSION['user_id'];


$total_price = 0;
$total_products = 0;

$cart_query = "SELECT * FROM `cart_details` WHERE user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

if (mysqli_num_rows($cart_result) == 0) {
    echo "<script>alert('Your cart is empty.');</script>";
    echo "<script>window.open('shop.php','_self');</script>";
    exit();
}

while ($cart = mysqli_fetch_assoc($cart_result)) {
    $product_id = $cart['product_id'];
    $quantity = $cart['quantity'];

    $product_query = "SELECT product_price FROM products WHERE product_id = $product_id";
    $product_result = mysqli_query($conn, $product_query);
    $product = mysqli_fetch_assoc($product_result);

    $subtotal = $product['product_price'] * $quantity;
    $total_price += $subtotal;
    $total_products += $quantity;  
}


$invoice_number = mt_rand(100000, 999999);
$order_date = date('Y-m-d H:i:s');

$insert_order = "INSERT INTO `user_orders` (user_id, amount_due, total_products, invoice_number, order_date, order_status, payment_status) 
VALUES ($user_id, $total_price, $total_products, $invoice_number, '$order_date', 'accepted', 'unpaid')";

if (mysqli_query($conn, $insert_order)) {
    $_SESSION['current_invoice'] = $invoice_number;
    echo "<script>alert('Order placed successfully.');</script>";
    echo "<script>window.open('aapayment.php','_self');</script>";
} else {
    echo "<script>alert('Order placement failed. Please try again.');</script>";
    echo "<script>window.open('cart.php','_self');</script>";
}
?>
