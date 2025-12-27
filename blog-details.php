<?php
include 'layout/header.php';
if(!isset($_GET['blogid'])){
    header("Location:blog.php");
}
?>
    <!-- Main Content -->
    <main class="main-section">
        <!--======= Hero Section Start =====-->
       <div class="hero-section">
           <div class="hero-inner">
              <div class="max-width">
            <div class="overlay-outer">
              <div class="overlay">
                <h1 class="hero-heading">Blog</h1>
                <p class="hero-description">Transform your living space with our finely crafted furniture that blends style, comfort, and durability. Each piece is designed with attention to detail, using premium materials to ensure lasting quality. From elegant sofas to modern tables and cozy chairs, our collection adds warmth and sophistication to any home.</p>
                <div class="hero-btn">
                  <a href="Shop.html" class="hero-link">Shop Now</a>
                   <a href="Contact.html" class="hero-link">Contact Now</a>
                </div>
               
              </div>
              <div class="overlay">
                <div class="overlay-image">
                    <img src="image/opi2.png" alt="">
                </div>
              </div>
            </div>
 
        </div>
           </div>
      
          
       </div>

        <!--======= Hero Section End =====-->
        
        <!---============== Blog Section Start =================-->
<section class="blog-section">
  <div class="container">
    <?php
        $id = $_GET['blogid'];
        $sql = "Select * from blog where id=$id";
        $data = mysqli_query($con,$sql);
        $result = mysqli_fetch_assoc($data);
    ?>
    <h3 style="font-size:30px"><?= $result['title']?></h3>
    <p>Author : Admin</p>
    <p>Created At : <?= date('M d, Y',strtotime($result['timestamp']))?></p>
    <div class="main-image" style="width:100%">
        <img width="100%" height="400px" src="admin/blog-image/<?= $result['main_image']?>" alt="<?= $result['title']?>">
    </div>
    <div>
        <?= htmlspecialchars_decode($result['blog_data'])?>
    </div>
  </div>
</section>
   <!-- ===== Newsletter Section Start ===== -->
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
<!-- ===== Newsletter Section End ===== -->
       
    </main>
<?php
include "layout/footer.php";
?>