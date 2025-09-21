<?php
include 'connect.php';
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce</title>
    <link rel="stylesheet" href="admin_sidebar_style.css">
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<body>
    <section id="header">
        <a href="#"><img src="img/gem.png" width="200px" height="50px" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                   
                        <li class="dropdown-username">Hello, <strong><?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'User'; ?></strong></li>

                    </ul>
                </li>
                <a href="#" id="close"><i class="fa fa-times" aria-hidden="true"></i></a>
            </ul>

        </div>
        <div id="mobile">
            <i id="bar" class="fa fa-bars" aria-hidden="true"></i>
        </div>
    </section>
                
    <div class="sidebar">
        <ul class="sidebar-list">
            <li>
                <div class="title">
                    <a href="admin_dashboard.php" class="link">
                    <i class='bx bx-grid-alt'></i>
                    <span class="name">Dashboard</span>
                    </a>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Dashboard</a>

                </div>
            </li>
            <li class="dropdown">
                <div class="title">
                    <a href="#" class="link">
                    <i class="fa fa-cube" aria-hidden="true"></i>
                    <span class="name">Products</span>
                    </a>
                    <i class='bx bx-chevron-down' ></i>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Products</a>
                    <a href="insert_products.php" class="link">Insert Products</a>
                    <a href="view_products.php" class="link">View Products</a>
                    
                </div>
            </li>
            <li class="dropdown">
                <div class="title">
                    <a href="#" class="link">
                    <i class="fa fa-tags" aria-hidden="true"></i>
                    <span class="name">Categories</span>
                    </a>
                    <i class='bx bx-chevron-down' ></i>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Categories</a>
                    <a href="insert_categories.php" class="link">Insert Categories</a>
                    <a href="view_categories.php" class="link">View Categories</a>
                    
                </div>
            </li>
            <li>
                <div class="title">
                    <a href="aalist_orders.php" class="link">
                    <i class="fa fa-list-alt" aria-hidden="true"></i>
                    <span class="name">Orders</span>
                    </a>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Orders</a>

                </div>
            </li>
             <li>
                <div class="title">
                    <a href="list_payments.php" class="link">
                    <i class="fa fa-sticky-note-o" aria-hidden="true"></i>
                    <span class="name">Payments</span>
                    </a>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Payments</a>

                </div>
            </li>
            

            <li>
                <div class="title">
                    <a href="list_users.php" class="link">
                    <i class='bx bxs-user-circle'></i>
                    <span class="name">List Users</span>
                    </a>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">List Users</a>

                </div>
            </li>
            <li>
                <div class="title">
                    <a href="admin_logout.php" class="link">
                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                    <span class="name">Logout</span>
                    </a>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Logout</a>

                </div>
            </li>
            
        </ul>
    </div>




    <script src="script.js"></script>
    <script src="main.js"></script>


</body>

</html>