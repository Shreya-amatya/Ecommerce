<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='user_login.php';</script>";
    exit();
}

$data = json_decode(base64_decode($_GET['data']), true);
$signed_field_names = $data['signed_field_names'];
$signature = $data['signature'];
$secret_key = "8gBm/:&EnhH.1/q"; 

$signed_fields = [];
foreach (explode(',', $signed_field_names) as $field) {
    $signed_fields[] = "$field=" . $data[$field];
}
$reconstructed = implode(",", $signed_fields);
$expected_signature = base64_encode(hash_hmac('sha256', $reconstructed, $secret_key, true));

if ($signature === $expected_signature && $data['status'] === 'COMPLETE') {
    
    $user_id = $_SESSION['user_id'];
    $txn_id = $data['transaction_uuid'];
    $amount = $data['total_amount'];

    $order_query = "SELECT * FROM user_orders WHERE user_id = $user_id AND payment_status = 'unpaid' AND order_status = 'accepted' ORDER BY order_id DESC LIMIT 1";
    $order_result = mysqli_query($conn, $order_query);

    if (mysqli_num_rows($order_result) > 0) {
        $order = mysqli_fetch_assoc($order_result);
        $order_id = $order['order_id'];
        $invoice_number = $order['invoice_number'];

   
        $insert = "INSERT INTO user_payments (order_id, invoice_number, amount, payment_mode, user_id, date)
                   VALUES ($order_id, '$invoice_number', $amount, 'eSewa', $user_id, NOW())";
        $insert_result = mysqli_query($conn, $insert);

        
        $update = "UPDATE user_orders SET payment_status = 'paid' WHERE order_id = $order_id";
        mysqli_query($conn, $update);

        
        $clear_cart = "DELETE FROM cart_details WHERE user_id = $user_id";
        mysqli_query($conn, $clear_cart);

        echo "<script>alert('eSewa payment successful!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('No matching accepted unpaid order found.'); window.location.href='profile.php';</script>";
    }
} else {
    echo "<script>alert('eSewa payment verification failed.'); window.location.href='profile.php';</script>";
}
?>
