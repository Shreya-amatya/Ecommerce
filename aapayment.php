<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to proceed.');</script>";
    echo "<script>window.open('user_login.php', '_self');</script>";
    exit();
}

$user_id = $_SESSION['user_id'];


if (!isset($_SESSION['current_invoice'])) {
    echo "<script>alert('No current order found. Please place an order first.');</script>";
    echo "<script>window.open('cart.php', '_self');</script>";
    exit();
}

$current_invoice = $_SESSION['current_invoice'];


$get_order = "SELECT * FROM `user_orders` 
              WHERE user_id = $user_id AND invoice_number = $current_invoice 
              LIMIT 1";
$result_order = mysqli_query($conn, $get_order);
$order_data = mysqli_fetch_assoc($result_order);

if (!$order_data) {
    echo "<script>alert('Order not found.');</script>";
    echo "<script>window.open('profile.php', '_self');</script>";
    exit();
}

$order_id = $order_data['order_id'];
$invoice_number = $order_data['invoice_number'];
$order_date = $order_data['order_date'];
$amount_due = $order_data['amount_due'];
$order_status = $order_data['order_status'];
$payment_status = $order_data['payment_status'];


$get_user = "SELECT * FROM `user_table` WHERE user_id = $user_id";
$result_user = mysqli_query($conn, $get_user);
$user_data = mysqli_fetch_assoc($result_user);
$username = $user_data['username'];
$user_address = $user_data['user_address'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - Payment</title>
    <style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    #invoice-section {
        background-color: #EFEFEF;
        padding: 40px 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
    }

    .invoice-container {
        background: white;
        padding: 25px;
        max-width: 750px;
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        
    }

    .invoice-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #222;
        font-size: 28px;
    }

    .invoice-details {
        margin-bottom: 20px;
    }

    .invoice-details h4 {
        font-size: 16px;
        margin-bottom: 8px;
        color: #222;
    }

    .invoice-details p {
        font-size: 14px;
        color: #333;
        margin: 4px 0;
    }

    .invoice-details table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 14px;
    }

    .invoice-details th,
    .invoice-details td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    .invoice-details th {
        background-color: #333;
        color: white;
    }

    .total-amount {
        text-align: right;
        font-size: 16px;
        margin-top: 15px;
        color: #222;
        font-weight: 600;
    }

    .pay-offline {
        margin-top: 25px;
        text-align: center;
    }

    .pay-btn {
        background-color: #088178;
        color: white;
        padding: 10px 22px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .pay-btn:hover {
        background-color: #066c64;
    }

    </style>
</head>
<body>

<section id="invoice-section">
    <div class="invoice-container">
        <h2>Invoice</h2>
        <br><br>

        <div class="invoice-details">
            <h4>Customer Information</h4>
            <p><strong>Username:</strong> <?php echo $username; ?></p>
            <p><strong>Address:</strong> <?php echo $user_address; ?></p>
        </div>

        <div class="invoice-details">
            <h4>Order Information</h4>
            <p><strong>Invoice Number:</strong> <?php echo $invoice_number; ?></p>
            <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>
        </div>

        <div class="invoice-details">
            <h4>Product Summary</h4>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price (Rs.)</th>
                        <th>Subtotal (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $cart_query = "SELECT c.quantity, p.product_title, p.product_price 
                                   FROM cart_details c
                                   JOIN products p ON c.product_id = p.product_id
                                   WHERE c.user_id = $user_id";
                    $cart_result = mysqli_query($conn, $cart_query);

                    $total_price = 0;
                    while ($cart = mysqli_fetch_assoc($cart_result)) {
                        $product_title = $cart['product_title'];
                        $product_price = $cart['product_price'];
                        $quantity = $cart['quantity'];
                        $subtotal = $product_price * $quantity;
                        $total_price += $subtotal;

                        echo "<tr>
                                <td>$product_title</td>
                                <td>$quantity</td>
                                <td>Rs. $product_price</td>
                                <td>Rs. $subtotal</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>

            <p class="total-amount">Total Amount: <strong>Rs. <?php echo $amount_due; ?></strong></p>
        </div>
    </div>

    <div class="pay-offline">
        <a href="aaorder.php?usero_id=<?php echo $user_id; ?>" class="pay-btn">Proceed</a>
    </div>
</section>

</body>
</html>
