<?php
include 'connect.php';

if (isset($_GET['delete_order'])) {
    $delete_id = $_GET['delete_order'];
    $delete_order = "delete from `user_orders` where order_id =$delete_id";
    $result_order = mysqli_query($conn, $delete_order);

    if ($result_order) {
        echo "<script>alert('Order deleted successfully.'); window.location.href='list_orders.php';</script>";
    }
}
?>