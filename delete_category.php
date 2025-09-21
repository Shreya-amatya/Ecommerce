<?php
include 'connect.php';
if(isset($_GET['delete_category'])){
    $delete_id=$_GET['delete_category'];
    
    $delete_category="Delete from `categories` where category_id=$delete_id";
    $result_category=mysqli_query($conn,$delete_category);
    if($result_category){
         echo"<script>alert('Product deleted successfully.');  window.location.href='view_categories.php';</script>";
        
    }

}

?>