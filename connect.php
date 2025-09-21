<?php
$server="localhost";
$user="root";
$password="";
$db="ecommerce";


$conn=new mysqli($server,$user,$password,$db);

if($conn->connect_error){
    die("Connection error".$conn->connect_error);
}

?>