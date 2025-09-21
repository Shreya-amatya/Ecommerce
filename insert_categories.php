<?php
include 'connect.php';

if(isset($_POST['insert_cat'])){
   $category_title = mysqli_real_escape_string($conn, $_POST['cat_title']);
    $category_image = mysqli_real_escape_string($conn, $_FILES['category_image']['name']);
    $temp_image = $_FILES['category_image']['tmp_name'];

    $select_query="SELECT * FROM `categories` WHERE category_title='$category_title'";
    $result_select=mysqli_query($conn,$select_query);
    $number=mysqli_num_rows($result_select);
    if($number>0){
         echo "<script>alert('This category is present inside the database.')</script>";
    }
    else{
         move_uploaded_file($temp_image,"img/features/$category_image");
         $insert_query="INSERT INTO `categories`(category_title,category_image) VALUES ('$category_title','$category_image')";
        $result=mysqli_query($conn,$insert_query);
        if($result){
            echo "<script>alert('Category has been inserted successfully.')</script>";
        }
    }

   
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Categories</title>
</head>
<body>
    <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="container" style="height:500px;">
            <h1>Insert Categories</h1>
            <hr style="border: solid gray 2px">
             <div class="form-box">
                <form action="" class="insert_category" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                    
                   <span><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                   <input type="text" name="cat_title" placeholder="Insert categories">

                   <label for="category_image">Category Image</label>
                    <input type="file" name="category_image" required accept="images/png, images/jpg, images/jpeg">
                    
                    <div class="btn">
                        <input type="submit" name="insert_cat" class="submit_button" value="Insert Categories">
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
</body>
</html>