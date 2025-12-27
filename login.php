<?php
include 'layout/header.php';
if(isset($_SESSION['userdata']) && $_SESSION['userdata']['role']=='user'){
    header('Location:user');
}
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(empty($_POST['email'])){
    $error = "Email is required";
  }elseif(empty($_POST['password'])){
    $error = "Password is required";
  }else{
    $email = $_POST['email'];
    $pwd = $_POST['password'];
    $sql = "Select * from users where email='$email' and password='$pwd'";
    $data = mysqli_query($con,$sql);
    if(mysqli_num_rows($data) != 1){
      $error = "Invalid email or password";
    }else{
      $result = mysqli_fetch_assoc($data);
      $_SESSION['userdata']=$result;
      if($result['role']=='admin'){
        header('Location:admin');
      }else{
        header('Location:user');
      }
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
                <h1 class="hero-heading">Login</h1>
                
               
              </div>
             
            </div>
 
        </div>
           </div>
      
          
       </div>
        <div class="outer">
            <div class="login">
                <h1>Login Form</h1>
                <!-- onsubmit=" validateForm()" -->
                 <?php 
                  if(isset($error)){
                  ?>
                  <div class="alert alert-success" role="alert">
                    &#x2714; <?= $error;?>
                  </div>
                <?php } ?>
                <form id="loginForm" action="" method="post">
                    <input type="text" id="email" name="email" class="full-width" placeholder="Enter Email"><br>
                    <div class="password-box">
                        <input type="password" id="password" name="password"  class="full-width" placeholder="Enter Password">
                        <i class="fa-solid fa-eye show-password" onclick="passwordShow()"></i>
                    </div><br>
                    <!-- <input type="text" id="captcha" placeholder="Captcha"> -->
                     <!-- <span id="captcha">hjytvl</span>
                    <button type="button" id="refresh" onclick="generateCaptcha()"><i class="fa-solid fa-arrows-rotate"></i></button>
                    <input type="text" placeholder="Enter Captcha" id="matchCaptcha"> -->

                    <input type="submit" value="Login" class="submit-btn" onclick="submit(event)">
                    
                    <p>Not Registered? <a href="register.php">Create an account</a></p>

                </form>
            </div>
    </div>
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