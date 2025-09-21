<?php
include 'connect.php';
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<section class="display-section">
    <div class="table_container">
        <h1>All Orders</h1>
        <hr style="border: solid gray 2px">
        
        <?php
        $get_orders = "SELECT * FROM `user_orders` ORDER BY order_date DESC";
        $result = mysqli_query($conn, $get_orders);
        
        if (mysqli_num_rows($result) == 0) {
            echo "<h2 style='text-align:center; color:gray;'>No orders placed yet.</h2>";
        } else {
            echo "<table class='table' border='1'>
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>User ID</th>
                            <th>Amount Due</th>
                            <th>Invoice No.</th>
                            <th>Total Products</th>
                            <th>Order Date</th>
                            <th>Payment Status</th>
                            <th>Status</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            $num = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $order_id = $row['order_id'];
                $user_id = $row['user_id'];
                $amount_due = $row['amount_due'];
                $invoice_number = $row['invoice_number'];
                $total_products = $row['total_products'];
                $order_date = $row['order_date'];
                $payment_status = $row['payment_status'];
                $order_status = $row['order_status'];
                
                $display_status = ucfirst($payment_status);
                
                echo "<tr style='height:40px;'>
                        <td>$num</td>
                        <td>$user_id</td>
                        <td>Rs. $amount_due</td>
                        <td>$invoice_number</td>
                        <td>$total_products</td>
                        <td>$order_date</td>
                        <td>$display_status</td>
                        <td>";
                
                 if ($order_status == 'accepted') {
                    echo "<span style='color: green;'>Accepted</span> 
                     <a href='view_order.php?view_order=$order_id' class='view_btn'><i class='fa fa-list-alt' aria-hidden='true'></i></a>";
                } elseif ($order_status == 'rejected') {
                    echo "<span style='color: red;'>Rejected</span>";
                } else {
                    echo "No Actions";
                }

                echo "</td>
                      <td><a href='delete_order.php?delete_order=$order_id' class='delete_btn'><i class='fa fa-trash' aria-hidden='true'></i></a></td>
                    </tr>";

                $num++;
            }

            echo "</tbody></table>";
        }
        ?>
    </div>
</section>

<footer class="section-p1">
    <div class="copyright">
        <br>
        <p>&copy; 2025, FormaFit Ecommerce Website</p>
        <br>
    </div>
</footer>

</body>
</html>
