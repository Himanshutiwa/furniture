<?php
include 'layout/header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(empty($_POST['firstname'])){
    $fnameerr = "* First name is required";
  }elseif(empty($_POST['lastname'])){
    $lnameerr = "* Last name is required";
  }elseif(empty($_POST['email'])){
    $emailerr = "* Email is required";
  }elseif(empty($_POST['message'])){
    $msgerr = "* Message is required";
  }else{
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    $query = "Insert into contact(firstname,lastname,email,message) values('$fname','$lname','$email','$msg')";
    if(mysqli_query($con,$query)){
      $success = "Your message send successfully";
    }
  }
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
                <h1 class="hero-heading">Contact Us</h1>
               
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


        <!-- ============ Contact Section Start ============ -->
        <section class="contact-section">
          <div class="contact-container">
            <!-- Top Info Boxes -->
            <div class="contact-info">
              <div class="info-box">
                <div class="icon">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <p>43 Raymouth Rd. Baltemoer, London 3910</p>
              </div>
              <div class="info-box">
                <div class="icon">
                  <i class="fa-solid fa-envelope"></i>
                </div>
                <p>info@yourdomain.com</p>
              </div>
              <div class="info-box">
                <div class="icon">
                  <i class="fa-solid fa-phone"></i>
                </div>
                <p>+1 294 3925 3939</p>
              </div>
            </div>

            <!-- Contact Form -->
             <?php 
              if(isset($success)){
             ?>
              <div class="alert alert-success" role="alert">
                &#x2714; <?= $success;?>
              </div>
            <?php } ?>
            <form class="contact-form" action="" method="post">
              <div class="form-row">
                <div class="form-group">
                  <label for="fname">First name</label>
                  <input type="text" id="fname" name="firstname" placeholder="">
                  <small style="color:red"><?= isset($fnameerr) ? $fnameerr:''?></small>
                </div>

                <div class="form-group">
                  <label for="lname">Last name</label>
                  <input type="text" id="lname" name="lastname" placeholder="">
                  <small style="color:red"><?= isset($lnameerr) ? $lnameerr:''?></small>
                </div>
              </div>

              <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="">
                <small style="color:red"><?= isset($emailerr) ? $emailerr:''?></small>
              </div>

              <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5"></textarea>
                <small style="color:red"><?= isset($msgerr) ? $msgerr:''?></small>
              </div>

              <button type="submit" class="send-btn">Send Message</button>
            </form>
          </div>
        </section>
        <!-- ============ Contact Section End ============ -->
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