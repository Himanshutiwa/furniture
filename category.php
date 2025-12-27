<?php include 'layout/header.php';
if(!isset($_GET['catid'])){
    header('Location:index.php');
}
?>
<main class="main-section">
        <?php
            $id =$_GET['catid'];
            $cat = "Select * from category where id=$id";
            $category =mysqli_query($con,$cat);
            $data = mysqli_fetch_assoc($category); 
        ?>
        <!--======= Hero Section Start =====-->
       <div class="hero-section" style="background-image:url('admin/category-image/<?= $data['image']?>')">
           <div class="hero-inner">
              <div class="max-width">
            <div class="overlay-outer">
              <div class="overlay">
                
                <h1 class="hero-heading"><?= $data['category_name']?></h1>
              </div>
            </div>
        </div>
           </div>
       </div>

        <!--======= Hero Section End =====-->
<!--======== Shop Section Start==========-->
           
      <div class="shop-section">
         <div class="shop-inner">
            <div class="max-width">
                <div class="shop-img">
                    <?php
                    $catid = $_GET['catid'];
                    $sql = "Select * from products where category=$catid";
                    $data = mysqli_query($con,$sql);
                    if(mysqli_num_rows($data)>0){
                        while($row = mysqli_fetch_assoc($data)){
                            $img = explode(',',$row['images']);
                    ?>
                    <a href="pdp.php?sku=<?= $row['sku']?>">
                      <div class="image-shop">
                          <img src="admin/product-image/<?= $img[0]?>" alt="">
                          <h2><?= $row['product_name']?></h2>
                          <p><?= 'INR '.$row['price']?></p>
                      </div>
                    </a>
                    <?php        
                        }
                    }?>
                </div>
            </div>
         </div>
      </div>

<!--======== Shop Section End==========-->
<!---===== News Letter Section Start =====---->
<section class="newsletter-section">
  <div class="newsletter-container">
    <div class="newsletter-content">
      <h3><i class="fa-regular fa-envelope"></i> Subscribe to Newsletter</h3>
      <form action="#">
        <input type="text" placeholder="Enter your name" required>
        <input type="email" placeholder="Enter your email" required>
        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
      </form>
    </div>

    <div class="newsletter-image">
      <img src="image/opi2.png" alt="Chair">
    </div>
  </div>
</section>
<!--==== Newsletter Section End-->
 <?php
 include 'layout/footer.php';
 ?>