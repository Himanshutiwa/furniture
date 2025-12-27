<?php
include 'layout/header.php';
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
     <div class="blog-grid">
      <?php
      $sql = "Select * from blog";
      $data= mysqli_query($con,$sql);
      while($result = mysqli_fetch_assoc($data)){
      
      ?>
      <a href="blog-details.php?blogid=<?= $result['id']?>">
        <div class="blog-card">
          <img src="admin/blog-image/<?= $result['main_image']?>" alt="Blog 1">
          <h3><?= ucfirst($result['title'])?></h3>
          <p>by <span>Admin</span> on <?= date('M d, Y',strtotime($result['timestamp']))?></p>
        </div>
      </a>
      <?php
        
      }
      ?>
    </div>
    
  </div>
</section>
  <!--======= Testonomial  Section Start =====-->
 <!-- owl carousel start -->
        <section class="carousel-section">
            <div class="carousel-inner">
                <div class="max-width">
                    <div class="owl-carousel owl-theme" id="testimonial-carousel">
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person-1.png" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person2.jpeg" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person3.avif" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person-1.png" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person2.jpeg" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                        <div class="item">
                            <p class="carousel-title">Testimonials</p>
                            <p class="carousel-content">“Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Integer convallis volutpat dui quis scelerisque.”</p>
                            <div class="slider-image">
                                <img src="image/person3.avif" alt="image">
                             </div>
                                <p class="slider-image-name">Maria Jones</p>
                                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>  
                        </div>
                    </div>
                </div>
            </div>
            
        </section>
         <!-- owl carousel end -->




        <!--======= Testonomial Section End =====-->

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