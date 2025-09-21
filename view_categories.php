<?php
include 'connect.php';
@session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Categories</title>
</head>
<body>
       <?php include 'admin_sidebar.php';?>
    <section class="display-section">
        <div class="table_container">
            <h1>View Categories</h1>
            <hr style="border: solid gray 2px">
             
             <table class='table' border='1'>
                <thead>
                <tr>
                    <th scope="col">S.No</th>
                    <th scope="col">Category</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
                </thead>
                <tbody id="CategoryTableBody">
                <?php
                    $select_cat="Select * from `categories`";
                    $result=mysqli_query($conn,$select_cat);
                    $num=0;
                    while($row=mysqli_fetch_assoc($result)){
                        
                        $category_id=$row['category_id'];
                        $category_title=$row['category_title'];
        
                         $num++;
                ?>
                    
                    <tr style="height:40px;">
                        <td><?php echo $num ?></td>
                        <td><?php echo $category_title ?></td>
                        <td><a href='edit_category.php?edit_category=<?php echo $category_id  ?>' class='update_btn' ><i class='fa fa-pencil-square-o' aria-hidden='true' ></i></a></td>
                        <td><a href='delete_category.php?delete_category=<?php echo $category_id  ?>'  class='delete_btn' onclick="return confirm('Are you sure you want to delete this category?')"><i class='fa fa-trash' aria-hidden='true'></i></a></td>
                    </tr>
                <?php
                    }
                ?>

                   
               
                </tbody>
            </table>
        </div>

    </section>


    <footer class="section-p1">
        <div class="copyright">
            <br>
            <p> &copy 2025, FormaFit Ecommerce Website</p>
            <br>
        </div>
    </footer>
</body>
</html>