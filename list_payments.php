<?php
include 'connect.php';
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Payments</title>
</head>
<body>
       <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="table_container">
            <h1>All Payments</h1>
            <hr style="border: solid gray 2px">
             
             <table class='table' border='1'>
                <thead>
                
                <?php
                    $get_payments="Select * from `user_payments`";
                    $result=mysqli_query($conn,$get_payments);
                    $rows_count=mysqli_num_rows($result);
                    
                if($rows_count==0){
                    echo "<h2>No payments received.</h2>";
                }else{
                    echo "<tr>
                    <th scope='col'>S.No.</th>
                    <th scope='col'>Invoice number</th>
                    <th scope='col'>Amount</th>
                    <th scope='col'>Payment mode</th>
                    <th scope='col'>Order date</th>
                    <th scope='col'>Delete</th>
                </tr>
                </thead>
                <tbody id='OrdersTableBody'>";


                    $num=0;
                    while($row_data=mysqli_fetch_assoc($result)){
                        
                        $order_id=$row_data['order_id'];
                        $payment_id=$row_data['payment_id'];
                        $amount=$row_data['amount'];
                        $invoice_number=$row_data['invoice_number'];
                      
                        $payment_mode=$row_data['payment_mode'];
                        $date=$row_data['date'];
                         $num++;

                         echo " <tr style='height:40px;'>
                    <td>$num</td>
                    <td>$invoice_number</td>
                    <td>$amount</td>
                    <td>$payment_mode</td>
                    <td>$date</td>";

                 ?>
                        <td><a href='delete_payment.php?delete_payment=<?php echo $payment_id ?>' class='delete_btn'><i class='fa fa-trash' aria-hidden='true'></i></a></td>
                </tr> 

               <?php
                    }
                }
               ?>


               
                </tbody>
            </table>
        </div>

    </section>


    <footer class="section-p1">
        <div class="copyright">
            <br>
            <p> &copy 2025, FormaFit Ecommerce Website</p>
            <br>
        </div>
    </footer>
</body>
</html>