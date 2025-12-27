<?php
include 'layout/header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(empty($_POST['addressid'])){
    echo "<script>
        alert('Please Select an address');
        window.location.href='checkout.php';
    </script>";
  }elseif(empty($_POST['payment'])){
     echo "<script>
        alert('Please Select your payment method');
        window.location.href='checkout.php';
    </script>";
  }else{
    $addressid = $_POST['addressid'];
    $paymentmode = $_POST['payment'];
    $userid = $_SESSION['userdata']['id'];
    if($paymentmode=='online'){
        echo "Your payment mode is online";
    }else{
        foreach($_SESSION['checkoutdata'] as $item=>$qty){
            $sql = "Insert into orders(userid,productid,qty) values($userid,$item,$qty)";
            if(mysqli_query($con,$sql)){
                $delsql = "Delete from cart where userid=$userid && productid=$item";
                mysqli_query($con,$delsql);
            }
        }
        echo "<script>
                alert('Your Product ordered successfully');
                window.location.href='user/order.php';
            </script>";
        unset($_SESSION['checkoutdata']);
    }
  }
}
?>