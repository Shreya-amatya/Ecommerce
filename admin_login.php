<?php
include 'connect.php';
session_start(); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="loginstyle.css">
</head>
<body>
    <div class="container">

    
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                 <h3>Admin Login</h3>
            <br>
            </div>
        </div>
            <form action=""  class="login-form" autocomplete="off" method="post">
                 <div class="input-box">
                    <label for="admin_username">Username</label>
                    <input type="text" class="input-field" id="admin_username" name="admin_username" placeholder="Username" required>
                    <i class="fa fa-user-o icon" aria-hidden="true"></i>
                </div>
      
                 <div class="input-box">
                   <label for="admin_password">Password</label>
                    <input type="password" class="input-field" id="admin_password" name="admin_password" placeholder="password" required>     
                     <i class="fa fa-lock icon" aria-hidden="true"></i>              
                </div>
                <div class="form-cols">
                    <div class="col-1"></div>
                    <div class="col-2">
                       
                    </div>
                </div>
                <div class="input-box">
                     <input type="submit" value="Login" class="btn-submit" name="admin_login">
                </div>
                <div class="switch-form">
                    <span>Don't have an account? <a href="admin_registration.php">Register</a></span>
                </div>
                
                
            </form>

    </div>
    </div>
</body>
</html>

<?php
if (isset($_POST['admin_login'])) {
    $admin_username = mysqli_real_escape_string($conn, $_POST['admin_username']);
    $admin_password = mysqli_real_escape_string($conn, $_POST['admin_password']);

    $select_query = "SELECT * FROM `admin_table` WHERE admin_name = '$admin_username'";
    $result = mysqli_query($conn, $select_query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row_data = mysqli_fetch_assoc($result);

        
        if (password_verify($admin_password, $row_data['admin_password'])) {

            
            $_SESSION['admin_id'] = $row_data['admin_id'];
            $_SESSION['admin_name'] = $row_data['admin_name'];

            echo "<script>alert('Login successful');</script>";
            echo "<script>window.open('admin_dashboard.php','_self');</script>";
            exit();
        } else {
            echo "<script>alert('Invalid credentials.');</script>";
        }
    } else {
        echo "<script>alert('Invalid credentials.');</script>";
    }
}
?>