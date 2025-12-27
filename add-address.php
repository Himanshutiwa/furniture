<?php
include 'layout/header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['save_address'])){
        $country = $_POST['country'];
        $name = $_POST['name'];
        $company_name = $_POST['company_name'];
        $address = $_POST['address'];
        $state = $_POST['state'];
        $zip = $_POST['zip'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $userid = $_SESSION['userdata']['id'];
        $sql = "Insert into address(userid,name,country,company_name,address,state,zip_code,email,phone)
        values($userid,'$name','$country','$company_name','$address','$state','$zip','$email','$phone')";
        if(mysqli_query($con,$sql)){
            echo "<script>
                alert('Address added');
                window.location.href='checkout.php';
            </script>";
        }
    }
}
?>