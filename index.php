<?php
include 'layout/header.php';
$sql = "Select * from pages where page_key='home-page'";
$data = mysqli_query($con,$sql);
$res = mysqli_fetch_assoc($data);
?>
    <!-- Main Content -->
    <main class="main-section">
       <div class="hero-section">
           <div class="hero-inner">
              <div class="max-width">
            <div class="overlay-outer">
              <div class="overlay">
                <h1 class="hero-heading" style="padding:unset"><?= $res['title']?></h1>
                <p class="hero-description"><?= $res['description']?></p>
                <div class="hero-btn">
                  <a href="shop.php" class="hero-link">Shop Now</a>
                   <a href="contact.php" class="hero-link">Contact Now</a>
                </div>
              </div>
              <div class="overlay">
                <div class="overlay-image">
                    <img src="admin/pages-image/<?= $res['banner']?>" alt="">
                </div>
              </div>
            </div>
          </div>
           </div>
      
          
       </div>

        <!--======= Hero Section End =====-->
        <!--======= Matrial Section Start =====-->
       
        <div class="section-material">
            <div class="max-width">
                <div class="material-inner">
                    <div class="material-card">
                        <h2>Construction Using preium</h2>
                        <p>Furniture har ghar ka ek aham hissa hota hai jo na sirf comfort provide karta hai balki ek stylish aur elegant look bhi deta hai..</p>
                        <a class="material-link" href="#">Explor</a>
                    </div>
                    <?php
                    $sql = "Select * from products limit 3";
                    $data = mysqli_query($con,$sql);
                    if(mysqli_num_rows($data)>0){
                      while($record = mysqli_fetch_assoc($data)){
                        $img = explode(',',$record['images']);
                    ?>
                    <div class="material-card">
                        <div class="material-image">
                            <img src="admin/product-image/<?= $img[0]?>" alt="Clacis premium">
                        </div>
                        <div class="material-price">
                            <h5><?= $record['product_name']?></h5>
                            <span><?= 'INR '.$record['price']?></span>
                        </div>
                        <div class="card-hover"></div>
                    </div>
                    <?php
                      }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!--======= Matrial Section End =====-->
        <!--======= Why Choose Us Section Start =====-->
            <div class="choose-section">
                <div class="max-width">
                    <div class="choose-inner">
                        <div class="choose-content">

                       
                        <h2>Why Choose Us</h2>
                        <p> Discover the perfect blend of comfort, design, and durability. Our premium chair is crafted to
                        support your lifestyle — whether you’re working, relaxing, or creating.</p>
                         <div class="choose-card">
                            <div class="choose-card-content">
                                <div class="icon">
                                 <i class="fa-solid fa-truck"></i>
                                </div>
                                <h5>Fast & Free Shipping</h5>
                                <p>Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate.</p>
                            </div>
                             <div class="choose-card-content">
                                <div class="icon">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                </div>
                                <h5>Easy to Shop</h5>
                                <p>We make shopping effortless. With a user-friendly interface, quick navigation, and secure payment options, you can find what you love and complete your purchase in just a few steps.</p>
                            </div>
                              <div class="choose-card-content">
                                <div class="icon"><i class="fa-regular fa-life-ring"></i></div>
                                <h5>24/7 Support</h5>
                                <p>Need help choosing the perfect furniture or tracking your order? Our support team is available 24/7 to assist you every step of the way.</p>
                            </div>
                              <div class="choose-card-content">
                                <div class="icon"><i class="fa-solid fa-repeat"></i></div>
                                <h5>Hassle Free Returns</h5>
                                <p>Enjoy a worry-free shopping experience with our free return policy. If your item isn’t quite right, simply return it at no extra cost.</p>
                            </div>
                         </div>
                     </div>
                     
                    <div class="choose-image">
                        <img src="image/why-choose-us-img.jpg" alt="why choose">
                        <div class="choose-image-bg">
                            <img src="image/dot.jpg" alt="">
                        </div>
                    </div>
                    </div>
                </div>
            </div>

        <!--======= Why Choose us Section End =====-->
        <!--======= Morden Section Start =====-->
        <div class="morden-design-section">
             <div class="max-width">
                <div class="morden-design-inner">
                    <div class="morden-design-image">
                        <div class="morden-design-outer ">
                            <img src="image/morden.jpg" alt="morden-image">
                        </div>
                        <div class="morden-design-outer morden-image1">
                            <img src="image/morden2.jpg" alt="morden-image">
                        </div>
                        <div class="morden-design-outer morden-image2">
                            <img src="image/morden3.jpg" alt="morden-image">
                        </div>
                        <div class="morden-design-outer morden-image3">
                            <img src="image/dot.jpg" alt="morden-image">
                        </div>
                    </div>
                    <div class="morden-design-content">
                        <h2>We Help You Make Modern Interior Design</h2>
                        <p>Transform your space into a masterpiece of style and comfort. Our expert team blends creativity with functionality to craft interiors that reflect your personality and modern living. From concept to completion, we focus on elegant designs, premium materials, and smart layouts that make every corner beautiful and practical.</p>
                        <div class="morden-design-list">
                            <ul>
                                <li>Design is intelligence made visible.</li>
                                <li>Your home should tell the story of who you are.</li>
                                <li>Create spaces that inspire,not just impress.</li>
                                <li>Modern interiors, made personal.</li>
                            </ul>
                        </div>
                        <a class="morden-link"href="#">Explor</a>
                    </div>
                </div>
             </div>
        </div>
        <!--======= Morden Section End =====-->
        <!--======= Product Section Start =====-->
          <div class="product-section">
            <div class="max-width">
                <div class="product-inner">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="image/product-1.png" alt="">
                        </div>
                        <div class="product-price" >
                            <h2 datsa-aos="fade-up">Nordic Chair</h2>
                       <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio</p>
                       <a href="#">Read more</a>
                        </div>
                           <div class="product-image">
                            <img src="image/product-3.png" alt="">
                        </div>
                        <div class="product-price">
                            <h2>Clacis</h2>
                         <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio</p>
                       <a href="Shop.html">Read more</a>
                        </div>
                           <div class="product-image">
                            <img src="image/product-2.png" alt="">
                        </div>
                        <div class="product-price">
                            <h2>Armchair</h2>
                            <p>A comfortable chair with side supports (arms), used for relaxing in living rooms or reading corners.</p>
                       <a href="Shop.html">Read more</a>
                        </div>
                     </div> 
                     </div>
                     </div>   
          </div>
      <!--======= Product Section End =====-->
      <!--======= Testimonial Section Start =====-->
      <section class="carousel-section">
        <div class="carousel-inner">
          <div class="max-width">
            <div class="owl-carousel owl-theme" id="testimonial-carousel">

              <div class="item">
                <p class="carousel-title">Testimonials</p>
                <p class="carousel-content">
                  “The chair quality is absolutely top-notch. Comfortable, stylish, and perfectly designed for long hours of work.”
                </p>
                <div class="slider-image">
                  <img src="image/person-1.png" alt="image">
                </div>
                <p class="slider-image-name">Maria Jones</p>
                <p class="slider-image-content">CEO, Co-Founder, XYZ Inc.</p>
              </div>

              <div class="item">
                <p class="carousel-title">Testimonials</p>
                <p class="carousel-content">
                  “Amazing craftsmanship and support. This is not just furniture — it’s comfort redefined.”
                </p>
                <div class="slider-image">
                  <img src="image/person3.avif" alt="image">
                </div>
                <p class="slider-image-name">David Smith</p>
                <p class="slider-image-content">Interior Designer</p>
              </div>

              <div class="item">
                <p class="carousel-title">Testimonials</p>
                <p class="carousel-content">
                  “Delivery was quick and the product was exactly as described. Highly recommend this store!”
                </p>
                <div class="slider-image">
                  <img src="image/person2.jpeg" alt="image">
                </div>
                <p class="slider-image-name">Sofia Patel</p>
                <p class="slider-image-content">Customer</p>
              </div>

            </div>
          </div>
        </div>
      </section>
        <!--======= Testimonial Section End =====-->


        <!---============== Blog Section Start =================-->
        <section class="blog-section">
          <div class="container">
            <div class="blog-header">
              <h2>Recent Blog</h2>
              <a href="Blog.html" class="view-all">View All Posts</a>
            </div>

            <div class="blog-grid">
              <div class="blog-card">
                <img src="image/post-1.jpg" alt="Blog 1">
                <h3>First Time Home Owner Ideas</h3>
                <p>by <span>Kristin Watson</span> on Dec 19, 2021</p>
              </div>

              <div class="blog-card">
                <img src="image/post-2.jpg" alt="Blog 2">
                <h3>How To Keep Your Furniture Clean</h3>
                <p>by <span>Robert Fox</span> on Dec 15, 2021</p>
              </div>

              <div class="blog-card">
                <img src="image/post-3.jpg" alt="Blog 3">
                <h3>Small Space Furniture Apartment Ideas</h3>
                <p>by <span>Kristin Watson</span> on Dec 12, 2021</p>
              </div>
            </div>
          </div>
        </section>

        <!---============== Blog Section End =================-->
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
include 'layout/footer.php';
?>