<?php
include 'layout/sidebar.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "Delete from category where id=$id";
    if(mysqli_query($con,$sql)){
        header('Location:category.php?msg=Category deleted successfylly');
    }
}else{
    header('Location:category.php');
}
?>