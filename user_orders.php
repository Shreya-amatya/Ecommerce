
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $user_id=$_SESSION['user_id'];
        $get_user="Select * from `user_table` where user_id=$user_id";
        $result=mysqli_query($conn,$get_user);
        $row_fetch=mysqli_fetch_assoc($result);
        $user_id=$row_fetch['user_id'];


    ?>
    <div class="table_container">
        <h3>All my Orders</h3>
        <table class="table" border="2px">
            <thead>
            <tr>
                <th style="width:5%;">S.No</th>
                <th style="width:7%;">Order no.</th>
                <th style="width:10%;">Amount Due</th>
                <th style="width:10%;">Total products</th>
                <th style="width:10%;">Invoice number</th>
                <th style="width:15%;">Date</th>
                <th style="width:15%;">Complete/Incomplete</th>
                <th style="width:10%;">Payment Status</th>
            </tr>                
            </thead>
            <tbody>
                <?php 
                    $get_order_details="Select * from `user_orders` where user_id=$user_id ORDER BY order_id DESC";
                    $result_orders=mysqli_query($conn,$get_order_details);
                    $number=1;
                    while($row_orders=mysqli_fetch_assoc($result_orders)){
                        $order_id=$row_orders['order_id'];
                        $amount_due=$row_orders['amount_due'];
                        $total_products=$row_orders['total_products'];
                        $invoice_number=$row_orders['invoice_number'];
                        $order_date=$row_orders['order_date'];
                        $order_status=$row_orders['order_status'];

                        if($order_status=='pending'){
                            $order_status='Incomplete';
                        }else{
                            $order_status='Complete';
                        }
                        
                        echo "<tr>
                     <td>$number</td>
                <td>$order_id</td>
                <td>$amount_due</td>
                <td>$total_products</td>
                <td>$invoice_number</td>
                <td>$order_date</td>
                <td>$order_status</td>";
            
                ?>
                <?php
                    if($order_status=='Complete'){
                        echo "<td>Paid</td>";
                    }else{
                            echo"<td><a style=' color:black;' href='aaconfirm_payment.php?order_id=$order_id'>Confirm</a></td>
                             </tr> ";
                        }
                
           
                $number++;
                        
                    }

                ?>
        
                
               
            </tbody>
        </table>
    </div>
</body>
</html>