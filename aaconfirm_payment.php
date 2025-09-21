<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.');</script>";
    echo "<script>window.open('user_login.php','_self');</script>";
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "<script>alert('No order selected.');</script>";
    echo "<script>window.open('aaprofile.php','_self');</script>";
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Fetch order details with ownership check
$select_order = "SELECT * FROM `user_orders` WHERE order_id = $order_id AND user_id = $user_id";
$result = mysqli_query($conn, $select_order);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Invalid order.');</script>";
    echo "<script>window.open('aaprofile.php','_self');</script>";
    exit();
}

$order = mysqli_fetch_assoc($result);
$invoice_number = $order['invoice_number'];
$amount_due = $order['amount_due'];
$order_status = $order['order_status'];
$payment_status = $order['payment_status'];


if ($order_status != 'accepted') {
    echo "<script>alert('Order has not been accepted.');</script>";
    echo "<script>window.open('aaprofile.php','_self');</script>";
    exit();
}

if ($payment_status == 'paid') {
    echo "<script>alert('Payment already completed.');</script>";
    echo "<script>window.open('aaprofile.php','_self');</script>";
    exit();
}

if (isset($_POST['confirm_payment'])) {
    $payment_mode = mysqli_real_escape_string($conn, $_POST['payment_mode']);

    if ($payment_mode == "Select Payment Mode" || empty($payment_mode)) {
        echo "<script>alert('Please select a valid payment mode.');</script>";
    } elseif ($payment_mode == "eSewa") {

        $txid = uniqid("esewa_"); 
        $product_code = "EPAYTEST"; 
        $success_url = "http://localhost/Ecommerce/esewa_success.php";
        $failure_url = "http://localhost/Ecommerce/esewa_failure.php";
        $total_amount = $amount_due;
        $tax_amount = 0;
        $delivery_charge = 0;
        $service_charge = 0;
        $signature_key = "8gBm/:&EnhH.1/q"; 

        $signed_data = "total_amount=$total_amount,transaction_uuid=$txid,product_code=$product_code";
        $signature = base64_encode(hash_hmac('sha256', $signed_data, $signature_key, true));

        echo "
        <form id='esewaForm' action='https://rc-epay.esewa.com.np/api/epay/main/v2/form' method='POST'>
            <input type='hidden' name='amount' value='$amount_due'/>
            <input type='hidden' name='tax_amount' value='0'/>
            <input type='hidden' name='total_amount' value='$amount_due'/>
            <input type='hidden' name='transaction_uuid' value='$txid'/>
            <input type='hidden' name='product_code' value='$product_code'/>
            <input type='hidden' name='product_service_charge' value='0'/>
            <input type='hidden' name='product_delivery_charge' value='0'/>
            <input type='hidden' name='success_url' value='$success_url'/>
            <input type='hidden' name='failure_url' value='$failure_url'/>
            <input type='hidden' name='signed_field_names' value='total_amount,transaction_uuid,product_code'/>
            <input type='hidden' name='signature' value='$signature'/>
        </form>
        <script>document.getElementById('esewaForm').submit();</script>";
        exit();
    } else {
        
        $insert_payment = "INSERT INTO `user_payments` (order_id, invoice_number, amount, payment_mode, user_id, date)
                           VALUES ($order_id, '$invoice_number', $amount_due, '$payment_mode', $user_id, NOW())";
        $result_payment = mysqli_query($conn, $insert_payment);

        if ($result_payment) {
            $update_order = "UPDATE `user_orders` SET payment_status = 'paid' WHERE order_id = $order_id";
            mysqli_query($conn, $update_order);

            $clear_cart = "DELETE FROM `cart_details` WHERE user_id = $user_id";
            mysqli_query($conn, $clear_cart);

            echo "<script>alert('Payment successful. Thank you!');</script>";
            echo "<script>window.open('profile.php','_self');</script>";
        } else {
            echo "<script>alert('Payment failed. Please try again.');</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Payment</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 400px;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .input-box {
            margin-bottom: 15px;
        }
        .input-box label {
            display: block;
            margin-bottom: 5px;
        }
        .input-box input, .input-box select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .input-box img {
            width: 100px;
            margin-right: 10px;
        }
        .input-box input[type="submit"] {
            background: #088178;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        .input-box input[type="submit"]:hover {
            background: #066c64;
        }
    </style>
</head>
<body>
<div class="container">
    <h3>Confirm Payment</h3>
    <form id="paymentForm" action="" method="post">
        <div class="input-box">
            <label>Invoice Number</label>
            <input type="text" value="<?php echo $invoice_number; ?>" readonly>
        </div>
        <div class="input-box">
            <label>Amount Due (Rs.)</label>
            <input type="text" value="<?php echo $amount_due; ?>" readonly>
        </div>
        <div class="input-box">
            <label>Payment Mode</label>
            <select name="payment_mode" required>
                <option>Select Payment Mode</option>
                <option>eSewa</option>
                <option>Khalti</option>
                <option>Cash on Delivery</option>
            </select>
        </div>
        <div class="input-box" style="display:flex; justify-content:center;">
            <img src="img/features/esewa.png" alt="eSewa">
            <img src="img/features/khalti.png" alt="Khalti">
        </div>
         <div class="input-box">
                <input type="submit" value="Confirm" name="confirm_payment">
        </div>
        
    </form>
</div>


</body>
</html>
