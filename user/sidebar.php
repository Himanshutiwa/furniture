<?php
if(!isset($_SESSION['userdata'])){
    header('Location:../login.php');
}elseif($_SESSION['userdata']['role']!='user'){
    header('Location:../login.php');
}
?>
<aside class="account-sidebar">
    <h3>My Account</h3>
    <ul>
        <li><a href="index.php" class="active">Profile</a></li>
        <li><a href="order.php">My Orders</a></li>
        <li><a href="my-address.php">My Address</a></li>
        <li><a href="change-password.php">Change Password</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</aside>