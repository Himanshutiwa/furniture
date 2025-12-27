<?php
include 'layout/header.php';
if(isset($_GET['pid'])){
    $id = $_GET['pid'];
    if(isset($_SESSION['userdata'])){
        $userid = $_SESSION['userdata']['id'];
        $sql = "Delete from cart where productid=$id and userid=$userid";
        if(mysqli_query($con,$sql)){
            echo "<script>
                alert('Product removed from cart');
                window.location.href='cart.php';
            </script>";
        }
    }else{
        foreach($_SESSION['cart'] as $key=>$val){
            if($val==$id){
                unset($_SESSION['cart'][$key]);
            }
        }
        echo "<script>
                alert('Product removed from cart');
                window.location.href='cart.php';
            </script>";
    }
}else{
    header('Location:cart.php');
}
?>