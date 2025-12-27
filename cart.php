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
                <h1 class="hero-heading">Cart</h1>
               
               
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
    <div class="cart-container">
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php
          if(isset($_SESSION['userdata'])){
            $userid = $_SESSION['userdata']['id'];
            $sql = "Select productid from cart where userid=$userid";
            $response = mysqli_query($con,$sql);
            $result = mysqli_fetch_all($response,MYSQLI_ASSOC);
            $data =[];
            foreach($result as $res){
              array_push($data,$res['productid']);
            }
          }else{
            $data  = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
          }
          $maindata = array_count_values($data);
          $subtotal=0;
          foreach($maindata as $item=>$d){
            $sql = "Select * from products where id=$item";
            $res = mysqli_query($con,$sql);
            $result = mysqli_fetch_assoc($res);
            $qty=$d;
            $image = explode(',',$result['images']);
            $subtotal += $result['price']*$qty;
        ?>
        <tr>
          <td><img src="admin/product-image/<?= $image[0]?>" alt=""></td>
          <td><?= $result['product_name']?></td>
          <td>INR <?= $result['price']?></td>
          <td>
            <div class="quantity-box">
              <button>-</button>
              <input type="text" value="<?= $qty?>">
              <button>+</button>
            </div>
          </td>
          <td>INR <?= $result['price']*$qty?></td>
          <td>
            <a href="cart-delete.php?pid=<?=$result['id']?>" style="background:red;padding:5px 10px;border-radius:50px">x</a>
          </td>
        </tr>
        <?php
          }
        ?>
      </tbody>
    </table>

    <div class="cart-buttons">
      <button>Update Cart</button>
      <button><a href="index.php" style="color: white;">Continue Shopping</a></button>
    </div>

    <div class="cart-bottom">
      <!-- Coupon -->
      <div class="coupon">
        <h3>Coupon</h3>
        <p>Enter your coupon code if you have one.</p>
        <input type="text" placeholder="Coupon Code">
        <button><a href="Store.html" style="color: white;">Apply Coupon</a></button>
      </div>

      <!-- Cart Totals -->
      <div class="cart-totals">
        <h3>CART TOTALS</h3>
        <div class="totals-row">
          <span>Subtotal</span>
          <strong>INR <?= number_format($subtotal,2)?></strong>
        </div>
        <div class="totals-row">
          <span>GST</span>
          <strong>INR <?php $gst = $subtotal*(18/100);
            echo number_format($gst,2);
          ?></strong>
        </div>
        <div class="totals-row">
          <span>Total</span>
          <strong>INR <?= number_format($gst+$subtotal,2)?></strong>
        </div>
        <button class="checkout-btn"><a href="checkout.php" style="color: white;">Proceed To Checkout</a></button>
      </div>
    </div>
  </div> 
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