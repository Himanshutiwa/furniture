<?php
include 'layout/header.php';
if(!isset($_SESSION['userdata'])){
  header('Location:login.php');
}
$userid = $_SESSION['userdata']['id'];
$sql = "Select productid from cart where userid=$userid";
$response = mysqli_query($con,$sql);
$result = mysqli_fetch_all($response,MYSQLI_ASSOC);
$data =[];
foreach($result as $res){
  array_push($data,$res['productid']);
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
                <h1 class="hero-heading">Checkout</h1>
               
               
              </div>
             
            </div>
 
        </div>
           </div>
      
          
       </div>

        <!--======= Hero Section End =====-->

  <section class="checkout-section">
    <div class="checkout-container">

      <div class="checkout-top">
        <p>Returning customer? <a href="Login.html">Click here</a> to login</p>
      </div>

      <div class="checkout-grid">

        <!-- Billing Details -->
        <div class="address-container">
          <h3><span class="step">2</span> DELIVERY ADDRESS</h3>
          <div class="billing-details">
            <h2>Billing Details</h2>
            <?php
            $userid = $_SESSION['userdata']['id'];
            $sql = "select * from address where userid=$userid";
            $data1 = mysqli_query($con,$sql);
            while($res = mysqli_fetch_assoc($data1)){
            
            ?>
            <label class="address-card">
                <input type="radio" onclick="setAddress('<?= $res['id']?>')" name="address" value="<?= $res['id']?>">
                <div class="card-content">
                    <div class="top">
                        <strong><?= $res['name']?></strong>
                        <span class="tag">HOME</span>
                        <span class="phone"><?= $res['phone']?></span>
                    </div>
                    <p>
                        <?= $res['address'].' '.$res['state'].' '.$res['country'].' '.$res['zip_code']?>
                    </p>
                </div>
            </label>
            <?php
            }
            ?>
            <button id="address_button">Add Address</button>
            <form action="add-address.php" method="post" id="add_address">
              <label>Country *</label>
              <select name="country">  
              <option>Select a country</option>
                <option>India</option>
                <option>USA</option>
                <option>UK</option>
              </select>
              <label>Full Name *</label>
              <input type="text" name="name">
              <label>Company Name</label>
              <input type="text" name="company_name">

              <label>Address *</label>
              <textarea placeholder="Full address" name="address"></textarea>

              <div class="two-columns">
                <div>
                  <label>State *</label>
                  <input type="text" name="state">
                </div>
                <div>
                  <label>Post / Zip *</label>
                  <input type="text" name="zip">
                </div>
              </div>

              <div class="two-columns">
                <div>
                  <label>Email Address *</label>
                  <input type="text" name="email">
                </div>
                <div>
                  <label>Phone *</label>
                  <input type="text" name="phone">
                </div>
              </div>
              <input type="submit" name="save_address" class="place-order" value="Save Address" style="text-align:center;margin-top:15px">
            </form>
          </div>
        </div>

        <!-- Coupon + Order -->
        <div class="order-details">

          <!-- Coupon Code -->
          <div class="coupon-code">
            <h2>Coupon Code</h2>
            <p>Enter your coupon code if you have one</p>
            <div class="coupon-input">
              <input type="text" placeholder="Coupon Code">
              <button type="button"><a href="Checkout.html" style="color: white;">Apply</a></button>
            </div>
          </div>

          <!-- Your Order -->
          <div class="your-order">
            <h2>Your Order</h2>
            <table>
              <tr>
                <th>Product</th>
                <th>Total</th>
              </tr>
              <?php
              $maindata = array_count_values($data);
              $subtotal = 0;
              foreach($maindata as $item=>$d){
                $sql = "Select * from products where id=$item";
                $res = mysqli_query($con,$sql);
                $result = mysqli_fetch_assoc($res);
                $qty=$d;
                $subtotal += $result['price']*$qty;
              
              ?>
              <tr>
                <td><?= $result['product_name']?> × <?= $qty?></td>
                <td>INR <?= $result['price']*$qty?></td>
              </tr>
              <?php
              }
              ?>
              <tr class="subtotal">
                <td>Cart Subtotal</td>
                <td>INR <?= number_format($subtotal,2)?></td>
              </tr>
              <tr class="subtotal">
                <td>Cart GST</td>
                <td>INR <?= number_format($subtotal*(18/100),2)?></td>
              </tr>
              <tr class="total">
                <td><strong>Order Total</strong></td>
                <td><strong>INR <?= number_format($subtotal+($subtotal*(18/100)),2)?></strong></td>
              </tr>
            </table>
            <form action="cpayment.php" method="post">
              <?php $_SESSION['checkoutdata']=$maindata;?>
              <div class="payment-methods">
                <input type="hidden" name="addressid" id="addressid" value="">
                <button type="button"><input type="radio" name="payment" value="online">Online Payment</button>
                <button type="button"><input type="radio" name="payment" value="cod">COD</button>
              </div>
              <button class="place-order" type="submit">Place Order</button>
            </form>
          </div>
        </div>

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
    <script>
      function setAddress(id){
        document.getElementById("addressid").value=id;
      }
    </script>
<?php
include 'layout/footer.php';
?>