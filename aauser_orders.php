<?php
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to view your orders.');</script>";
    echo "<script>window.open('user_login.php','_self');</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Orders</title>
    <link rel="stylesheet" href="style.css" />
    <style>
    .view_btn {
        margin-left:5px;
    background-color: rgb(83, 173, 83);
    border-radius: 5px;
    padding: 5px;
    color: #fff;
   }
    </style>
</head>
<body>

<?php
$user_id = $_SESSION['user_id'];
?>

<div class="table_container">
    <h3>All My Orders</h3>
    <?php 
    $get_order_details = "SELECT * FROM `user_orders` WHERE user_id = $user_id ORDER BY order_date DESC";
    $result_orders = mysqli_query($conn, $get_order_details);

    if (mysqli_num_rows($result_orders) == 0) {
       
        echo "<hr style='border: solid gray 2px'></hr>
        <h2 style='text-align:center; color:gray;font-size:20px'>No orders placed yet.</h2>";
    } else {
        echo "
        <table class='table'>
            <thead>
                <tr>
                    <th style='width:5%;'>S.No</th>
                    <th style='width:7%;'>Order No.</th>
                    <th style='width:10%;'>Amount Due</th>
                    <th style='width:10%;'>Total Products</th>
                    <th style='width:10%;'>Invoice Number</th>
                    <th style='width:15%;'>Date</th>
                    <th style='width:15%;'>Order Status</th>
                    <th style='width:10%;'>Payment Status</th>
                </tr>
            </thead>
            <tbody>
        ";
        
        $number = 1;
        while ($row_orders = mysqli_fetch_assoc($result_orders)) {
            $order_id = $row_orders['order_id'];
            $amount_due = $row_orders['amount_due'];
            $total_products = $row_orders['total_products'];
            $invoice_number = $row_orders['invoice_number'];
            $order_date = $row_orders['order_date'];
            $order_status = $row_orders['order_status'];
            $payment_status = $row_orders['payment_status'];

            // Display-friendly Order Status
            if ($order_status == 'accepted') {
                $display_order_status = "Accepted";
            } elseif ($order_status == 'rejected') {
                $display_order_status = "Rejected";
            } else {
                $display_order_status = ucfirst($order_status);
            }

            echo "<tr>
                <td>$number</td>
                <td>$order_id</td>
                <td>Rs. $amount_due</td>
                <td>$total_products</td>
                <td>$invoice_number</td>
                <td>$order_date</td>
                <td>$display_order_status<a href='view_userorder.php?view_order=$order_id' class='view_btn'><i class='fa fa-list-alt' aria-hidden='true'></i></a></td>";

            if ($payment_status == 'paid') {
                echo "<td><span style='color:green; font-weight:bold;'>Paid</span></td>";
            } elseif ($order_status == 'accepted') {
                echo "<td><a style='color:black;' class='pay-link' href='aaconfirm_payment.php?order_id=$order_id'>Confirm Payment</a></td>";
            } elseif ($order_status == 'rejected') {
                echo "<td><span style='color:red;'>Order Rejected</span></td>";
            }

            echo "</tr>";
            $number++;
        }

        echo "</tbody></table>";
    }
    ?>
</div>

</body>
</html>
