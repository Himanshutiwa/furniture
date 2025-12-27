<?php
ob_start();
include 'layout/header.php';
if(!isset($_GET['sku'])){
  header("Location:index.php");
}
$sku = $_GET['sku'];
$sql = "Select * from products where sku='$sku'";
$data = mysqli_query($con,$sql);
$result = mysqli_fetch_assoc($data);
$img = explode(',',$result['images']);
if(isset($_GET['pid'])){
  if(isset($_SESSION['userdata'])){
    $userid = $_SESSION['userdata']['id'];
    $productid = $_GET['pid'];
    $sql = "Insert into cart(userid,productid) values($userid,$productid)";
    if(mysqli_query($con,$sql)){
      echo "<script>
        alert('Product Added in cart');
      </script>";
    }
  }else{
    $_SESSION['cart'][] = $_GET['pid'] ;
  } 
}
?>
<section class="product-container">

  <!-- LEFT IMAGES -->
  <div class="img-card">
    <img src="admin/product-image/<?=$img[0];?>" id="featured-image" alt="Chair Image">

    <div class="small-Card">
      <?php
      foreach($img as $val){
      ?>
      <img src="admin/product-image/<?=$val?>" class="small-Img sm-card">
      <?php   
      }
      ?>
    </div>
  </div>

  <!-- RIGHT CONTENT -->
  <div class="product-info">
    <h3><?= $result['product_name']?></h3>
    <h5>INR <?= $result['price']?></h5>

    <p>
      <?= $result['short_desc']?>
    </p>


    <div class="quantity-top">
      <label>Quantity:</label>
      <input style="margin-bottom:0" type="number" id="qty" value="1" min="1">
    </div>
    <p style="color:green;font-weight:bold">&check; IN STOCK</p>
    <div class="button-row">
      <a href="<?= $_SERVER['REQUEST_URI'].'&pid='.$result['id']?>">Add To Cart</a>
      <a href="#" onclick="buyNow()" class="buy-now">Buy Now</a>
    </div>

   
    <div class="long-description">
      <h4>Product Description</h4>
      <p>
        <?= $result['long_desc']?>
      </p>
    </div>

  
    <div class="specifications">
      <h4>Product Specifications</h4>
      <table>
        <tr><td>Material</td><td>Solid Wood</td></tr>
        <tr><td>Color</td><td>Natural Brown</td></tr>
        <tr><td>Height</td><td>90 cm</td></tr>
        <tr><td>Weight Limit</td><td>120 kg</td></tr>
      </table>
    </div>

  </div>
</section>
<?php
include 'layout/footer.php';
?>
