<?php
/*
include 'connect.php';
@session_start(); 

if(isset($_GET['order_id'])){
    $order_id=$_GET['order_id'];

    $select_data="Select * from `user_orders` where order_id=$order_id";
    $result=mysqli_query($conn,$select_data);
    $row_fetch=mysqli_fetch_assoc($result);
    $invoice_number=$row_fetch['invoice_number'];
    $amount_due=$row_fetch['amount_due'];


}
if(isset($_POST['confirm_payment'])){
    $invoice_number=$_POST['invoice_number'];
    $amount=$_POST['amount'];
    $payment_mode=$_POST['payment_mode'];

    $insert_query="Insert into `user_payments` (order_id, invoice_number,amount,payment_mode) values ($order_id,$invoice_number, $amount, '$payment_mode')";
    $result=mysqli_query($conn,$insert_query);
    if($result){
        echo "<script>alert('Successfully completed the payment.')</script>";
        header('Location:profile.php');
    }

    $update_orders="Update `user_orders` set order_status='Complete' where order_id=$order_id";
    $result_order=mysqli_query($conn,$update_orders);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
</head>
<body>
    <div class="container">
        <h1>Confirm Payment</h1>
        <form action="" method="post">
            <div class="input-box">
                 <input type="text" name="invoice_number" value="<?php echo $invoice_number; ?>">
            </div>
           
            <div class="input-box">
                <label for="amount">Amount</label>
             <input type="text" name="amount" value="<?php echo $amount_due; ?>">
            </div>
             <div class="input-box">
                <select name="payment_mode" id="">
                    <option>Select Payment Mode</option>
                    <option>eSewa</option>
                    <option>Khalti</option>
                    <option>Cash on Delivery</option>
                </select>
            </div>
            <div class="input-box">
             <input type="submit" value="Confirm" name="confirm_payment">
            </div>
           
           
            
        </form>
    </div>
    
</body>
</html>
*/
?>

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
    echo "<script>window.open('profile.php','_self');</script>";
    exit();
}

$order_id = intval($_GET['order_id']);  // Sanitize

// Fetch order details
$select_order = "SELECT * FROM `user_orders` WHERE order_id = $order_id";
$result = mysqli_query($conn, $select_order);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Invalid order.');</script>";
    echo "<script>window.open('profile.php','_self');</script>";
    exit();
}

$order = mysqli_fetch_assoc($result);
$invoice_number = $order['invoice_number'];
$amount_due = $order['amount_due'];

// Payment confirmation logic
if (isset($_POST['confirm_payment'])) {
    $invoice_number_form = intval($_POST['invoice_number']);
    $amount_form = floatval($_POST['amount']);
    $payment_mode = mysqli_real_escape_string($conn, $_POST['payment_mode']);
    $user_id = $_SESSION['user_id']; 

    if ($payment_mode == "Select Payment Mode" || empty($payment_mode)) {
        echo "<script>alert('Please select a valid payment mode.');</script>";
    } else {
        // Insert payment record
        $insert_payment = "INSERT INTO `user_payments` (order_id, invoice_number, amount, payment_mode,user_id) 
                           VALUES ($order_id, $invoice_number_form, $amount_form, '$payment_mode',$user_id)";
        $result_payment = mysqli_query($conn, $insert_payment);

        if ($result_payment) {
            // Update order status
            $update_order = "UPDATE `user_orders` SET order_status = 'Complete' WHERE order_id = $order_id";
            mysqli_query($conn, $update_order);

            echo "<script>alert('Payment successful.');</script>";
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #cfd9df, #e2ebf0);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }

        .container h3 {
            margin-bottom: 30px;
            color: #333;
            font-size:20px;
        }

        .input-box {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-box label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }

        .input-box input[type="text"], .input-box select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        .input-box img {
            width: 120px;
            margin: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .input-box img:hover {
            transform: scale(1.05);
        }

        .input-box input[type="submit"] {
            width: 100%;
            background-color: #26a69a;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .input-box input[type="submit"]:hover {
            background-color: #00796b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Confirm Payment</h3>
        <form action="" method="post">
            <div class="input-box">
                <label>Invoice Number</label>
                <input type="text" name="invoice_number" value="<?php echo $invoice_number; ?>" readonly>
            </div>
            <div class="input-box">
                <label>Amount</label>
                <input type="text" name="amount" value="<?php echo $amount_due; ?>" readonly>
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
            <div class="input-box">
                <img src="img/features/esewa.png" alt="">
                <img src="img/features/khalti.png" alt="">
            </div>
            <div class="input-box">
                <input type="submit" value="Confirm" name="confirm_payment">
            </div>
        </form>
    </div>
</body>
</html>
