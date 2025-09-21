<?php
include 'connect.php';
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
</head>
<body>
       <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="table_container">
            <h1>View Products</h1>
            <hr style="border: solid gray 2px">
             
             <table class='table' border='1'>
                <thead>
                <tr>
                    <th scope="col">Product ID</th>
                    <th scope="col">Image</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Product Price</th>
                    <th scope="col">Product Number</th>
                    <th scope="col">Status</th>
                    
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
                </thead>
                <tbody id="ProductTableBody">
                <?php
                    $get_products="Select * from `products`";
                    $result=mysqli_query($conn,$get_products);
                    $num=0;
                    while($row=mysqli_fetch_assoc($result)){
                        
                        $product_id=$row['product_id'];
                        $product_image=$row['product_image'];
                        $product_title=$row['product_title'];
                        $product_price=$row['product_price'];
                        $product_number=$row['product_quantity'];
                        $status=$row['status'];
                         $num++;
                ?>
                    
                    <tr>
                        <td><?php echo $num ?></td>
                        <td><img src='img/products/<?php echo $product_image ?>' style='width:50px;height:80px;border-radius: 5px;'></td>
                        <td><?php echo $product_title ?></td>
                        <td><?php echo $product_price ?></td>
                        <td><?php echo $product_number ?></td>
                        
                        </td>
                        <td><?php echo $status ?></td>
                        <td><a href='edit_products.php?edit_products=<?php echo $product_id ?>' class='update_btn'><i class='fa fa-pencil-square-o' aria-hidden='true'></i></a></td>
                        <td><a href='delete_product.php?delete_product=<?php echo $product_id ?>' class='delete_btn' onclick="return confirm('Are you sure you want to delete this product?')"><i class='fa fa-trash' aria-hidden='true'></i></a></td>
                    </tr>
                <?php
                    }
                ?>

                   
               
                </tbody>
            </table>
        </div>

    </section>

<!--
    <footer class="section-p1">
        <div class="copyright">
            <br>
            <p> &copy 2025, FormaFit Ecommerce Website</p>
            <br>
        </div>
    </footer>
                -->
</body>
</html>