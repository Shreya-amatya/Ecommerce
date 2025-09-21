<?php
include 'connect.php';
@session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FormaFit</title>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<section class="display-section">
    <div class="container">
        <h1>Admin Dashboard</h1>

        <div class="dashboard-cards">

            <!-- Total Users -->
            <div class="card">
                <div class="card-icon">
                    <i class="fa fa-users" aria-hidden="true"></i>
                </div>
                <h2>Total Users</h2>
                <?php
                    $user_query = "SELECT * FROM user_table";
                    $user_result = mysqli_query($conn, $user_query);
                    $total_users = mysqli_num_rows($user_result);
                    echo "<p>$total_users</p>";
                ?>
            </div>

            <!-- Total Orders -->
            <div class="card">
                <div class="card-icon">
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                </div>
                <h2>Total Orders</h2>
                <?php
                    $order_query = "SELECT * FROM user_orders";
                    $order_result = mysqli_query($conn, $order_query);
                    $total_orders = mysqli_num_rows($order_result);
                    echo "<p>$total_orders</p>";
                ?>
            </div>

            <!-- Total Products -->
            <div class="card">
                <div class="card-icon">
                    <i class="fa fa-cube" aria-hidden="true"></i>
                </div>
                <h2>Total Products</h2>
                <?php
                    $product_query = "SELECT * FROM products";
                    $product_result = mysqli_query($conn, $product_query);
                    $total_products = mysqli_num_rows($product_result);
                    echo "<p>$total_products</p>";
                ?>
            </div>

            <!-- Total Categories -->
            <div class="card">
                <div class="card-icon">
                    <i class="fa fa-tags" aria-hidden="true"></i>
                </div>
                <h2>Total Categories</h2>
                <?php
                    $category_query = "SELECT * FROM categories";
                    $category_result = mysqli_query($conn, $category_query);
                    $total_categories = mysqli_num_rows($category_result);
                    echo "<p>$total_categories</p>";
                ?>
            </div>

            <!-- Total Sales -->
            <div class="card">
                <div class="card-icon">
                    <i class="fa fa-money" aria-hidden="true"></i>
                </div>
                <h2>Total Sales (Rs.)</h2>
                <?php
                    $sales_query = "SELECT SUM(amount_due) AS total_sales FROM user_orders WHERE payment_status = 'paid'";
                    $sales_result = mysqli_query($conn, $sales_query);
                    $sales_row = mysqli_fetch_assoc($sales_result);
                    $total_sales = $sales_row['total_sales'] ? $sales_row['total_sales'] : 0;
                    echo "<p>Rs. $total_sales</p>";
                ?>
            </div>

        </div>
    </div>
</section>

<footer class="section-p1">
    <div class="copyright">
        <br>
        <p>&copy; 2025, FormaFit Ecommerce Website</p>
        <br>
    </div>
</footer>

<style>
.display-section {
    margin-left: 260px;
    padding: 40px 60px;
    min-height: 100vh;
    background-color: #f7f9fc;
    box-sizing: border-box;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.container h1 {
    font-size: 34px;
    color: #333;
    margin-bottom: 30px;
    text-align: center;
}

.dashboard-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 25px;
}

.card {
    background: linear-gradient(135deg, #088178, #4dd0e1);
    flex: 1 1 calc(45% - 20px);
    padding: 35px 20px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    text-align: center;
    color: white;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-width: 280px;
    height: 170px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.card-icon {
    font-size: 40px;
    margin-bottom: 15px;
    color: white;
}

.card h2 {
    font-size: 20px;
    margin-bottom: 10px;
}

.card p {
    font-size: 30px;
    font-weight: bold;
}

@media (max-width: 768px) {
    .dashboard-cards {
        flex-direction: column;
        align-items: center;
    }

    .card {
        width: 80%;
    }
}
</style>

</body>
</html>
