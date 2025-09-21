<?php
include 'connect.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="regstyle.css">
</head>
<body class="admin-form">
    <div class="container">

    
    <div class="wrapper"  style="height:700px;">
        <div class="form-header">
            <div class="titles">
                 <h3>Admin Register</h3>
            <br>
            </div>
        </div>
            <form action=""  class="login-form" autocomplete="off" method="post" onsubmit="return validateAdminForm()">
                <div class="input-box">
                    <label for="admin_username">Username</label>
                    <input type="text" class="input-field" id="admin_username" name="admin_username" placeholder="Username" required>
                    
                </div>
                <div class="input-box">
                   <label for="admin_email">Email</label>
                    <input type="text" class="input-field" id="admin_email" name="admin_email" placeholder="Email" required>                   
                </div>

                <div class="input-box">
                   <label for="admin_password">Password</label>
                    <input type="password" class="input-field" id="admin_password" name="admin_password" placeholder="password" required>                   
                </div>

                <div class="input-box">
                   <label for="conf_admin_password">Confirm Password</label>
                    <input type="password" class="input-field" id="conf_admin_password" name="conf_admin_password" placeholder="Confirm password" required>                   
                </div>
            
                <div class="input-box">
                    <input type="submit" class="btn-submit" name="admin_registration">
                </div>
                <div class="switch-form">
                    <span>Already have an account? <a href="admin_login.php">Login</a></span>
                </div>
                
                
            </form>

    </div>
    </div>
    <script>
    function validateAdminForm() {
    const username = document.getElementById('admin_username').value.trim();
    const email = document.getElementById('admin_email').value.trim();
    const password = document.getElementById('admin_password').value;
    const confirmPassword = document.getElementById('conf_admin_password').value;

  
    if (username === '') {
        alert('Username cannot be empty.');
        return false;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert('Please enter a valid email address.');
        return false;
    }

    if (password.length < 4) {
        alert('Password must be at least 5 characters.');
        return false;
    }
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        return false;
    }

    return true; 
}
</script>
</body>
</html>

<?php
if(isset($_POST['admin_registration'])){
    $admin_username=$_POST['admin_username'];
    $admin_email=$_POST['admin_email'];
    $admin_password=$_POST['admin_password'];
    $hash_password=password_hash($admin_password,PASSWORD_DEFAULT);
    $conf_admin_password=$_POST['conf_admin_password'];

    $select_query="Select * from `admin_table` where admin_name='$admin_username' or admin_email='$admin_email' ";
    $result=mysqli_query($conn,$select_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
         echo"<script>alert('Username or Email already exists.')</script>";
    }else if($admin_password!=$conf_admin_password){
        echo"<script>alert('Passwords do not match.')</script>";
    }
    else{

    $insert_query="Insert into `admin_table` (admin_name,admin_email,admin_password)
    VALUES ('$admin_username','$admin_email','$hash_password')";
    
    $sql_execute=mysqli_query($conn,$insert_query);
    if($sql_execute){
        echo"<script>alert('User registered succesfully.')</script>";
    }else{
         echo"<script>alert('User was not registered.')</script>";
    }
}

}

?>