<?php
ob_start();
include 'config.php';
session_start();
$count=0;
if(isset($_SESSION['userdata'])){
    $userid = $_SESSION['userdata']['id'];
    $sql = "Select count(*) as count from cart where userid=$userid";
    $data = mysqli_query($con,$sql);
    $count = mysqli_fetch_assoc($data)['count'];
}else{
    if(isset($_SESSION['cart']))
        $count = count($_SESSION['cart']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tiwari Furniture</title>
    <link rel="stylesheet" href="/furni/furniture/CSS/all.min.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/owl.carousel.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="/furni/furniture/CSS/style.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/responsive.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/about.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/login.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/register.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/shop.css">
    <link rel="stylesheet" href="/furni/furniture/CSS/pdp.css">
    <link rel="stylesheet" href="CSS/checkout.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
 <!-- <div class="loader">
    <div class="spinner"></div>
    <p class="loading-text">Loading...</p>
  </div> -->
    <!-- Header Start -->
    <header class="header" id="header">
        <div class="max-width header-inner">
            <div class="logo">
                <a class="logo-link" href="/furni/furniture/index.php">
                    <span>Tiwari</span><span>F<i class="fa-solid fa-couch"></i>rnit<i class="fa-solid fa-couch"></i>re </span>
                </a>
            </div>
            <nav class="navbar">
                <a href="/furni/furniture/index.php" class="nav-link">Home</a>
               
                    <a href="shop.php" class="nav-link shop">Shop</a>
                    <ul class="dropdown">
                        <?php
                        $catsql= "Select * from category";
                        $cat = mysqli_query($con,$catsql);
                        if(mysqli_num_rows($cat)>0){
                            while($category = mysqli_fetch_assoc($cat)){
                        ?>
                        <li>
                            <a href="category.php?catid=<?= $category['id']?>" class="nav-link"><?= $category['category_name']?></a>
                        </li>
                        <?php   
                            }
                        }
                        ?>
                    </ul>
               
                <a href="/furni/furniture/about.php" class="nav-link">About Us</a>
                <a href="/furni/furniture/services.php" class="nav-link ">Services</a>
                <a href="/furni/furniture/blog.php" class="nav-link">Blog</a>
                <a href="/furni/furniture/contact.php" class="nav-link">Contact</a>
                <a href="/furni/furniture/login.php" class="nav-link"><i class="fa-regular fa-user"></i></a>
                <a href="/furni/furniture/cart.php" class="nav-link" style="position:relative"><i class="fa-solid fa-cart-shopping"></i>
                <span style="color:orange;font-size:20px;position: absolute;
                top: -20px;
                LEFT: 7px;
                font-weight: bold;"><?= $count?></span></a>
            </nav>
            <i class="fa-solid fa-bars bars"></i>
        </div>
    </header>
    <!-- Header End -->

    <!-- Sidebar for Mobile -->
    <div class="sidebar" id="sidebar">
        <a href="index.php" class="nav-link">Home</a>
                <li style="list-style:none">
                    <a href="shop.php" class="nav-link shop">Shop</a>
                    <ul class="dropdown">
                        <?php
                        $catsql= "Select * from category";
                        $cat = mysqli_query($con,$catsql);
                        if(mysqli_num_rows($cat)>0){
                            while($category = mysqli_fetch_assoc($cat)){
                        ?>
                        <li>
                            <a href="category.php?catid=<?= $category['id']?>" class="nav-link"><?= $category['category_name']?></a>
                        </li>
                        <?php   
                            }
                        }
                        ?>
                    </ul>
                </li>
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="blog.php" class="nav-link">Blog</a>
                <a href="contact.php" class="nav-link">Contact</a>
                <a href="login.php" class="nav-link"><i class="fa-regular fa-user"></i></a>
                <a href="cart.php" class="nav-link" style="position:relative"><i class="fa-solid fa-cart-shopping"></i>
                <span style="color:orange;font-size:20px;position: absolute;
                top: -20px;
                LEFT: 7px;
                font-weight: bold;"><?= $count?></span></a>
    </div>
