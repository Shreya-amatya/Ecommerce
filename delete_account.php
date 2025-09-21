<?php
$user_id_session=$_SESSION['user_id'];
if(isset($_POST['delete'])){
    $delete_query="Delete from `user_table` where user_id=$user_id_session";
    $result=mysqli_query($conn,$delete_query);
    if($result){
        session_destroy();
        echo "<script>alert('Account Deleted Successfully.')</script>";
        echo "<script>window.open('index.php','_self')</script>";
    }
}
if(isset($_POST['dont_delete'])){
    echo "<script>window.open('profile.php','_self')</script>";

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_outer" style="background-color: #f2f2f2;">
        <h3>Delete Account</h3>
        <form action="" method="post">
            <div class="form_body">
                    
                    <input type="submit" value="Delete Account" onclick="return confirm('Are you sure you want to delete this account?')" class="update-btn" name="delete">
                    
                    <input type="submit" value="Don't Delete Account" class="update-btn" name="dont_delete">

            </div>
        </form>
    </div>
</body>
</html>