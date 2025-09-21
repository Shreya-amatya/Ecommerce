<?php
include 'connect.php';
include ('functions/common_function.php');
session_start(); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="loginstyle.css">
</head>
<body>
    <div class="container">

    
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                 <h3>Login</h3>
            <br>
            </div>
        </div>
            <form action=""  class="login-form" autocomplete="off" method="post">
                 <div class="input-box">
                    <label for="user_username">Username</label>
                    <input type="text" class="input-field" id="user_username" name="user_username" placeholder="Username" required>
                    <i class="fa fa-user-o icon" aria-hidden="true"></i>
                </div>
      
                 <div class="input-box">
                   <label for="user_password">Password</label>
                    <input type="password" class="input-field" id="user_password" name="user_password" placeholder="password" required>     
                     <i class="fa fa-lock icon" aria-hidden="true"></i>              
                </div>
                <div class="form-cols">
                    <div class="col-1"></div>
                    <div class="col-2">
                        
                    </div>
                </div>
                <div class="input-box">
                     <input type="submit" value="Sign In" class="btn-submit" name="user_login"  onclick="return validateLogin();">
                </div>
                <div class="switch-form">
                    <span>Don't have an account? <a href="user_registration.php">Register</a></span>
                </div>
                
                
            </form>

    </div>
    </div>

    <script>
function validateLogin() {
    const username = document.getElementById('user_username').value.trim();
    const password = document.getElementById('user_password').value.trim();

    if (username === '') {
        alert('Username cannot be empty.');
        return false; 
    }
   

    if (password.length < 4) {
        alert('Password must be atleast 4 characters.');
        return false;
    }

    return true; 
}
</script>
</body>
</html>

<?php
if (isset($_POST['user_login'])) {
    $user_username = mysqli_real_escape_string($conn, $_POST['user_username']);
    $user_password = mysqli_real_escape_string($conn, $_POST['user_password']);

    $select_query = "SELECT * FROM `user_table` WHERE username = '$user_username'";
    $result = mysqli_query($conn, $select_query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row_data = mysqli_fetch_assoc($result);

        if (password_verify($user_password, $row_data['user_password'])) {

            $_SESSION['user_id'] = $row_data['user_id'];
            $_SESSION['user_username'] = $row_data['username'];

            echo "<script>alert('Login successful');</script>";
            echo "<script>window.open('index.php','_self');</script>";
            exit();
        } else {
            echo "<script>alert('Invalid credentials.');</script>";
        }
    } else {
        echo "<script>alert('Invalid credentials.');</script>";
    }
}
?>