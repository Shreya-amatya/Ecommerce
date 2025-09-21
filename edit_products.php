<?php
include 'connect.php';
if(isset($_GET['edit_products'])){
    $edit_id=$_GET['edit_products'];

    $get_data="Select * from `products` where product_id=$edit_id";
    $result=mysqli_query($conn,$get_data);
    $row=mysqli_fetch_assoc($result);
    $product_title=$row['product_title'];
    $product_description=$row['product_description'];
    $product_keywords=$row['product_keywords'];
    $category_id=$row['category_id'];
    $product_image=$row['product_image'];
    $product_price=$row['product_price'];


    
    $select_category="Select * from `categories` where category_id=$category_id";
    $result_category=mysqli_query($conn,$select_category);
    $row_category=mysqli_fetch_assoc($result_category);
    $category_title=$row_category['category_title'];
   
    

}
?>

<?php
if(isset($_POST['edit_product'])){
     $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $product_keywords = mysqli_real_escape_string($conn, $_POST['product_keywords']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);

    $product_image = mysqli_real_escape_string($conn, $_FILES['product_image']['name']);
    $temp_image = $_FILES['product_image']['tmp_name'];

    if($product_title=='' or $product_description=='' or $product_keywords=='' or $product_category=='' or $product_image=='' or $product_price==''){
        echo"<script>alert('Please fill all the fields.')</script>";
    }else{
        move_uploaded_file($temp_image,"img/products/$product_image");

        $update_products="Update `products` set product_title='$product_title',product_description='$product_description',product_keywords='$product_keywords',  category_id='$product_category', product_image='$product_image',product_price='$product_price',date=NOW() where product_id=$edit_id";
        $result_update=mysqli_query($conn,$update_products);
        if($result_update){
            echo"<script>alert('Update Successful.')</script>";
             header('location:view_products.php');
        }

    }




}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
</head>
<body>
    <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="container" style="height:820px;">
            <h1>Edit Product</h1>
            <hr style="border: solid gray 2px">
             <div class="form-box">
                <form action="" class="edit_product" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                    
                    <label for="product_title">Product Name</label>
                    <input type="text" id="product_title" value="<?php echo $product_title ?>" name="product_title" placeholder="Product Name" autocomplete="off" required>
                    <label for="product_description">Product Description</label>
                    <textarea id="product_description" name="product_description" rows="4" cols="50" placeholder="Product Description" autocomplete="off" required><?php echo $product_description ?></textarea>
                    <label for="product_keywords">Keywords</label>
                    <input type="text" id="product_keywords" name="product_keywords" value="<?php echo $product_keywords ?>" placeholder="Enter Keywords" autocomplete="off" required>
                    <label for="product_categories">Product Categories</label>
                    <select name="product_category" id="" class="product_category">
                        <option value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                        <?php
                             $select_category_all="Select * from `categories`";
                            $result_category_all=mysqli_query($conn,$select_category_all);
                            while($row_category_all=mysqli_fetch_assoc($result_category_all)){
                                $category_title=$row_category_all['category_title'];
                                $category_id=$row_category_all['category_id'];
                                echo "<option value='$category_id'>$category_title</option>";

                            };

                    ?>


                        
                    </select>

                    
                    
                     <label for="product_price">Price</label>
                    <input type="number" id="product_price" value="<?php echo $product_price ?>" name="product_price" placeholder="Product Price" required>
                    <label for="product_image">Product Image</label>
                    <div class="image_box">
                    
                    <input type="file" name="product_image" style="width:65%;" required accept="images/png, images/jpg, images/jpeg">
                    <img src="img/products/<?php echo $product_image ?>" style="width:150px; height:150px;margin-left:20px;" alt="">
    
                    </div>    
                   
                    
                    <div class="btn">
                        <input type="submit" name="edit_product" class="submit_button" value="Edit Products">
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
            const product_category = document.getElementById('product_category').value;
            const product_image = document.querySelector('input[type="file"]').files[0];

            if (!product_title || !description || !product_keywords || !product_price || !product_category || !product_image) {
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