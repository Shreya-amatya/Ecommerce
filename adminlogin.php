<?php 
include 'connect.php'; 
session_start();

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
       
        if (password_verify($password, $row['password'])) {
            
            $_SESSION['adminId'] = $row['id'];
            $_SESSION['adminName'] = $row['name'];

            header("Location: AdminDashboard.php");
            exit();

        } else {
            $error_message = "Incorrect username or password.";
        }
    } else {
        $error_message = "Incorrect username or password.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="admin_style.css">
</head>
<body>


<?php if (!empty($error_message)) : ?>
            <div class="error-message" style="color: red; margin-top: 50px;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
    <section class="form-container">
        <form action="" method="POST">
            <h3>Login now</h3>
            <p>default username= <span>admin</span> & password = <span> 111 </span></p>
            <input type="text" name="name" maxlength="20" required placeholder="Enter your username" class="box">
            <input type="password" name="password" maxlength="20" required placeholder="Enter your password" class="box">
             <input type="submit" value="Login" name="submit" class="btn">  
        </form>
    </section>
    
</body>
</html>