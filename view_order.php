<?php
include 'connect.php';
session_start();


if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login as admin to proceed.');</script>";
    echo "<script>window.open('admin_login.php', '_self');</script>";
    exit();
}


if (!isset($_GET['view_order'])) {
    echo "<script>alert('No order selected.');</script>";
    echo "<script>window.open('admin_orders.php', '_self');</script>";
    exit();
}

$order_id = intval($_GET['view_order']);


$get_order = "SELECT * FROM `user_orders` WHERE order_id = $order_id LIMIT 1";
$result_order = mysqli_query($conn, $get_order);
$order_data = mysqli_fetch_assoc($result_order);

if (!$order_data) {
    echo "<script>alert('Order not found.');</script>";
    echo "<script>window.open('admin_orders.php', '_self');</script>";
    exit();
}

$user_id = $order_data['user_id'];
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
    <title>Admin - Order Details</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        #order-section {
            padding: 40px;
            display: flex;
            justify-content: center;
            
        }
        .order-container {
            background: white;
            padding: 25px;
            max-width: 900px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-left:250px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }
        .order-details {
            margin-bottom: 20px;
        }
        .order-details h4 {
            font-size: 16px;
            margin-bottom: 8px;
            color: #333;
        }
        .order-details p {
            font-size: 14px;
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #333;
            color: white;
        }
        .total {
            text-align: right;
            font-size: 16px;
            margin-top: 15px;
            font-weight: bold;
        }
        .actions {
            text-align: center;
            margin-top: 25px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            margin: 5px;
            cursor: pointer;
        }
        .back { background-color: #007bff; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<section id="order-section">
    <div class="order-container">
        <h2>Order Details (Invoice #<?php echo $invoice_number; ?>)</h2>

        <div class="order-details">
            <h4>Customer Information</h4>
            <p><strong>Username:</strong> <?php echo $username; ?></p>
            <p><strong>Address:</strong> <?php echo $user_address; ?></p>
        </div>

        <div class="order-details">
            <h4>Order Information</h4>
            <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
            <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>
            <p><strong>Order Status:</strong> <?php echo ucfirst($order_status); ?></p>
            <p><strong>Payment Status:</strong> <?php echo ucfirst($payment_status); ?></p>
        </div>

        <div class="order-details">
            <h4>Products</h4>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price (Rs.)</th>
                        <th>Subtotal (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $products_query = "
                        SELECT 
                            oi.product_id,
                            p.product_title,
                            p.product_price,
                            oi.quantity
                        FROM orders_pending oi
                        JOIN products p ON oi.product_id = p.product_id
                        WHERE oi.invoice_number = '$invoice_number'
                    ";
                    $products_result = mysqli_query($conn, $products_query);

                    $total = 0;
                    while ($row = mysqli_fetch_assoc($products_result)) {
                        $product_title = $row['product_title'];
                        $price = $row['product_price'];
                        $qty = $row['quantity'];
                        $subtotal = $price * $qty;
                        $total += $subtotal;

                        echo "<tr>
                                <td>$product_title</td>
                                <td>$qty</td>
                                <td>Rs. $price</td>
                                <td>Rs. $subtotal</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
            <p class="total">Total: Rs. <?php echo $total; ?></p>
        </div>

        <div class="actions">
            <br>
            <a href="aalist_orders.php"><button class="btn back">Back to Orders</button></a>
        </div>
    </div>
</section>

</body>
</html>
