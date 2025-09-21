<?php
include 'connect.php';

if(isset($_POST['insert_product'])){
  $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $product_keywords = mysqli_real_escape_string($conn, $_POST['product_keywords']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_quantity = mysqli_real_escape_string($conn, $_POST['product_number']);
    $product_status = 'true';

    $product_image=$_FILES['product_image']['name'];
    $temp_image=$_FILES['product_image']['tmp_name'];

    if($product_title=='' or $description=='' or $product_keywords=='' or $product_category=='' or $product_price=='' or $product_image=='' ){
        echo "<script>alert('Please fill all the available fields.')</script>";
        exit();
    }else{
        move_uploaded_file($temp_image,"img/products/$product_image");

        $insert_products="INSERT INTO `products`(product_title,product_description,product_keywords, category_id, product_image, product_price, date , status,product_quantity) VALUES
         ('$product_title','$description','$product_keywords','$product_category','$product_image','$product_price',NOW(),'$product_status',$product_quantity)";
        
        $result_query=mysqli_query($conn,$insert_products);
        if($result_query){
            echo "<script>alert('Inserted Successfully.')</script>";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products</title>
</head>
<body>
    <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="container">
            <h1>Insert Product</h1>
            <hr style="border: solid gray 2px">
             <div class="form-box">
                <form action="" class="insert_product" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <label for="product_title">Product Name</label>
                    <input type="text" id="product_title" name="product_title" placeholder="Product Name" autocomplete="off" required>
                    <label for="description">Product Description</label>
                    <textarea id="description" name="description" rows="4" cols="50" placeholder="Product Description" autocomplete="off" required></textarea>
                    <label for="product_keywords">Keywords</label>
                    <input type="text" id="product_keywords" name="product_keywords" placeholder="Enter Keywords" autocomplete="off" required>
                    <label for="product_categories">Product Categories</label>
                    <select name="product_category" id="product_category" class="product_category">
                        <option value="">Select a Category</option>

                        <?php
                            $select_query="Select * from `categories`";
                            $result_query=mysqli_query($conn,$select_query);

                            while($row=mysqli_fetch_assoc($result_query)){
                                $category_title=$row['category_title'];
                                $category_id=$row['category_id'];
                                echo" <option value='$category_id'>$category_title</option> ";

                            }

                        ?>
                    </select>

                    <label for="product_image">Product Image</label>
                    <input type="file" name="product_image" id="product_image" required accept="images/png, images/jpg, images/jpeg">
                    
                     <label for="product_price">Price</label>
                    <input type="number" id="product_price" name="product_price" placeholder="Product Price" required>

                    
                     <label for="product_number">Product Quantity</label>
                    <input type="number" id="product_number" name="product_number" placeholder="Product Number" required>
                    
                    
    
                    
                    <div class="btn">
                        <input type="submit" name="insert_product" class="submit_button" value="Insert Products">
                    </div>
                </form>
        </div>

    </section>


    <footer class="section-p1">
        <div class="copyright">
            <br>
            <p> &copy 2025, FormaFit Ecommerce Website</p>
            <br>
        </div>
    </footer>

    <script>
        function validateForm() {
            const product_title = document.getElementById('product_title').value.trim();
            const description = document.getElementById('description').value.trim();
            const product_keywords = document.getElementById('product_keywords').value;
            const product_price = document.getElementById('product_price').value;
            const product_number = document.getElementById('product_number').value;
            const product_category = document.getElementById('product_category').value;
            const product_image = document.querySelector('input[type="file"]').files[0];


            if (!product_title || !description || !product_keywords || !product_price || !product_category || !product_image|| !product_number) {
                alert("All fields are required.");
                return false;
            }

            if (price <= 0 ) {
                alert("Price must be positive.");
                return false;
            }

            const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
            if (!allowedExtensions.exec(product_image.name)) {
                alert("Invalid file type. Please upload a JPG or PNG image.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>