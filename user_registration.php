<?php
include 'connect.php';
include ('functions/common_function.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="regstyle.css">
</head>
<body>
    <div class="container">

    
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                 <h3>Register</h3>
            <br>
            </div>
        </div>
            <form action=""  class="login-form" autocomplete="off" method="post" onsubmit="return validateRegistration()">
                <div class="input-box">
                    <label for="user_username">Username</label>
                    <input type="text" class="input-field" id="user_username" name="user_username" placeholder="Username" required>
                    
                </div>
                <div class="input-box">
                   <label for="user_email">Email</label>
                    <input type="text" class="input-field" id="user_email" name="user_email" placeholder="Email" required>                   
                </div>

                <div class="input-box">
                   <label for="user_password">Password</label>
                    <input type="password" class="input-field" id="user_password" name="user_password" placeholder="password" required>                   
                </div>

                <div class="input-box">
                   <label for="conf_user_password">Confirm Password</label>
                    <input type="password" class="input-field" id="conf_user_password" name="conf_user_password" placeholder="Confirm password" required>                   
                </div>
                <div class="input-box">
                   <label for="user_address">Address</label>
                    <input type="text" class="input-field" id="user_address" name="user_address" placeholder="Address" required>                   
                </div>
                 <div class="input-box">
                   <label for="user_contact">Contact</label>
                    <input type="text" class="input-field" id="user_contact" name="user_contact" placeholder="Contact" required>                   
                </div>
            
                <div class="input-box">
                    <input type="submit" class="btn-submit" name="user_register">
                </div>
                <div class="switch-form">
                    <span>Already have an account? <a href="user_login.php">Login</a></span>
                </div>
                
                
            </form>

    </div>
    </div>



<script>
function validateRegistration() {
    const username = document.getElementById('user_username').value.trim();
    const email = document.getElementById('user_email').value.trim();
    const password = document.getElementById('user_password').value;
    const confirmPassword = document.getElementById('conf_user_password').value;
    const address = document.getElementById('user_address').value.trim();
    const contact = document.getElementById('user_contact').value.trim();

    if (username === '') {
        alert('Username cannot be empty.');
        return false;
    }
}

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert('Please enter a valid email address.');
        return false;
    }

    if (password.length < 4) {
        alert('Password must be at least 4 characters.');
        return false;
    }

    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        return false;
    }

    if (address === '') {
        alert('Address cannot be empty.');
        return false;
    }

    if (!/^\d{7,15}$/.test(contact)) {
        alert('Contact must be a valid number (7-15 digits).');
        return false;
    }

    return true; 
}
</script>
</body>
</html>

<?php
if(isset($_POST['user_register'])){
    $user_username=$_POST['user_username'];
    $user_email=$_POST['user_email'];
    $user_password=$_POST['user_password'];
    $hash_password=password_hash($user_password,PASSWORD_DEFAULT);
    $conf_user_password=$_POST['conf_user_password'];
    $user_address=$_POST['user_address'];
    $user_contact=$_POST['user_contact'];
    

    $select_query="Select * from `user_table` where username='$user_username' or user_email='$user_email' ";
    $result=mysqli_query($conn,$select_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
         echo"<script>alert('Username or Email already exists.')</script>";
    }else if($user_password!=$conf_user_password){
        echo"<script>alert('Passwords do not match.')</script>";
    }
    else{

    $insert_query="Insert into `user_table` (username,user_email,user_password, user_address,user_mobile)
    VALUES ('$user_username','$user_email','$hash_password','$user_address','$user_contact')";
    
    $sql_execute=mysqli_query($conn,$insert_query);
    if($sql_execute){
        echo"<script>alert('User registered succesfully.')</script>";
    }else{
         echo"<script>alert('User was not registered.')</script>";
    }
}


}

?>