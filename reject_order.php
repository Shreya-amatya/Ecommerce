<?php
include 'connect.php';
session_start();

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $update = "UPDATE `user_orders` SET order_status = 'rejected' WHERE order_id = $order_id";
    mysqli_query($conn, $update);

    echo "<script>alert('Order Rejected');</script>";
    echo "<script>window.open('list_orders.php','_self');</script>";
}
?>
