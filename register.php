<?php
include 'layout/header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(empty($_POST['name'])){
    $nameerr ="Please enter your name";
  }elseif(empty($_POST['email'])){
    $emailerr = "Please enter your email address";
  }elseif(empty($_POST['phone'])){
    $phoneerr = "Please enter your phone number";
  }elseif(empty($_POST['password'])){
    $passerr = "Please enter your strong password";
  }elseif(empty($_POST['c_password'])){
    $cpasserr = "Please enter your confirm password";
  }elseif($_POST['c_password']!=$_POST['password']){
    $cpasserr = "Your confirm is not match with password";
  }else{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = $_POST['password'];
    $sql = "Insert into users(name,email,phone,password) values('$name','$email','$phone','$pass')";
    if(mysqli_query($con,$sql)){
      $success = "User Created successfully. You can login your account";
    }
  }
}
?>
<!--Registration Section Start-->
    <div class="register-container">
        <?php 
          if(isset($success)){
          ?>
          <div class="alert alert-success" role="alert">
            &#x2714; <?= $success;?>
          </div>
        <?php } ?>
        <h2>Create Your Account</h2>
        <form id="registerForm" action="" method="post">
            <div class="form-group">
                <input type="text" id="fname" placeholder="Enter Name" name="name">
                <small style="color:red"><?= isset($nameerr)?$nameerr:''?></small>
            </div>
            <div class="form-group">
                <input type="email" id="email" placeholder="Email Address" name="email">
                <small style="color:red"><?= isset($emailerr)?$emailerr:''?></small>
            </div>
            <div class="form-group">
                <input type="tel" id="phone" placeholder="Phone Number" name="phone">
                <small style="color:red"><?= isset($phoneerr)?$phoneerr:''?></small>
            </div>
            <div class="form-group password-box">
                <input type="password" id="password" placeholder="Password" name="password">
                <i class="fa-solid fa-eye" onclick="togglePassword('password')"></i>
                <small style="color:red"><?= isset($passerr)?$passerr:''?></small>
            </div>
            <div class="form-group password-box">
                <input type="password" id="c_password" placeholder="Confirm Password" name="c_password">
                <i class="fa-solid fa-eye" onclick="togglePassword('c_password')"></i>
                <small style="color:red"><?= isset($cpasserr)?$cpasserr:''?></small>
            </div>
            <button type="submit" class="btn-link">Register</button>
            <p class="log">Already have an account? <a href="login.php" class="an">Login</a></p>
        </form>
    </div>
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
<?php
include 'layout/footer.php';
?>