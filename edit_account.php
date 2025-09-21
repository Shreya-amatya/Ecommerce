<?php
if(isset($_GET['edit_account'])){
    $user_session_id=$_SESSION['user_id'];
    $select_query="Select * from `user_table` where user_id=$user_session_id";
    $result_query=mysqli_query($conn,$select_query);
    $row_fetch=mysqli_fetch_assoc($result_query);
    $user_id=$row_fetch['user_id'];
    $username=$row_fetch['username'];
    $user_email=$row_fetch['user_email'];
    $user_address=$row_fetch['user_address'];
    $user_mobile=$row_fetch['user_mobile'];
}
    if(isset($_POST['user_update'])){
        $update_id=$user_id;
        $username=$_POST['user_username'];
        $user_email=$_POST['user_email'];
        $user_address=$_POST['user_address'];
        $user_mobile=$_POST['user_mobile'];
  $user_password=$_POST['user_password'];

    
    if(!empty($user_password)){
        $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);
        $update_data="UPDATE `user_table` 
                      SET username='$username',
                          user_email='$user_email',
                          user_address='$user_address',
                          user_mobile='$user_mobile',
                          user_password='$hashed_password'
                      WHERE user_id=$update_id";
    } else {
        $update_data="UPDATE `user_table` 
                      SET username='$username',
                          user_email='$user_email',
                          user_address='$user_address',
                          user_mobile='$user_mobile'
                      WHERE user_id=$update_id";
    }

        $result_query_update=mysqli_query($conn,$update_data);
        if($result_query_update){
            echo "<script>alert('Data updated successfully.')</script>";
            echo "<script>window.open('profile.php','_self')</script>";
        }else{
            echo "<script>alert('Data not updated.')</script>";
        }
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
    <div class="form_outer">
        <h3>Edit Account</h3>
        <form action="" method="post">
            <div class="form_body">
                    <div class="input-box">
                        <label for="user_username">Username</label>
                    <input type="text" class="input-field" id="user_username" name="user_username" value="<?php echo $username ?>">
                    </div>
                    
                    <div class="input-box">
                        <label for="user_email">Email</label>
                    <input type="text" class="input-field" id="user_email" name="user_email" value="<?php echo $user_email ?>">
                    
                    </div>
                      
                    <div class="input-box">
                        <label for="user_password">Password</label>
                    <input type="password" class="input-field" id="user_password" name="user_password">
                    
                    </div>
                    
                    <div class="input-box">
                         <label for="user_address">Address</label>
                    <input type="text" class="input-field" id="user_address" name="user_address" value="<?php echo $user_address ?>"> 
                    
                    </div>
                    
                    <div class="input-box">
                         <label for="user_contact">Contact</label>
                    <input type="text" class="input-field" id="user_mobile" name="user_mobile" value="<?php echo $user_mobile ?>">                   

                    </div>
                    <input type="submit" value="Update" class="update-btn" name="user_update">
                    



            </div>
        </form>
    </div>
</body>
</html>