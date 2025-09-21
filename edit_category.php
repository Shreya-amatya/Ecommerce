<?php
include 'connect.php';
if(isset($_GET['edit_category'])){
    $edit_category=$_GET['edit_category'];

    $get_categories="Select * from `categories` where category_id=$edit_category";
    $result=mysqli_query($conn,$get_categories);
    $row=mysqli_fetch_assoc($result);
    $category_title=$row['category_title'];
    $category_image=$row['category_image'];
}

if(isset($_POST['edit_cat'])){
    $category_title = mysqli_real_escape_string($conn, $_POST['category_title']);
    $category_image = mysqli_real_escape_string($conn, $_FILES['category_image']['name']);
    $temp_image = $_FILES['category_image']['tmp_name'];
    move_uploaded_file($temp_image,"img/products/$category_image");

    $update_query="Update `categories` set category_title='$category_title', category_image='$category_image' where category_id=$edit_category";
     $result_cat=mysqli_query($conn,$update_query);
     if($result_cat){
       echo"<script>alert('Category has been updated successfully.')</script>";
        header('location:view_categories.php');
     }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Categories</title>
</head>
<body>
    <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="container" style="height:500px;">
            <h1>Edit Categories</h1>
            <hr style="border: solid gray 2px">
             <div class="form-box">
                <form action="" class="insert_category" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                    
                   <span><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                   <input type="text" name="category_title" value="<?php echo $category_title ?>" placeholder="Insert categories">
                    
                   <label for="category_image">Category Image</label>
                    
                   <div class="image_box">
                    
                    <input type="file" name="category_image" style="width:65%;" required accept="images/png, images/jpg, images/jpeg">
                    <img src="img/features/<?php echo $category_image ?>" style="width:150px; height:150px;margin-left:20px;" alt="">
    
                    </div>    
                    
                    <div class="btn">
                        <input type="submit" name="edit_cat" class="submit_button" value="Update Categories">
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