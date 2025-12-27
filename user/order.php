<?php
include '../layout/header.php';
?>
<main class="account-wrapper">
    <?php include 'sidebar.php'?>
    <section class="account-content">
        <div class="orders-card">
            <h2>My Orders</h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product Image</th>
                        <th>Date</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Product Quantity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $userid = $_SESSION['userdata']['id'];
                    $sql = "Select o.*,p.product_name,p.price,p.images from 
                    orders as o join products as p on o.productid=p.id where userid=$userid";
                    $result = mysqli_query($con,$sql);
                    if(mysqli_num_rows($result)>0){
                        while($row = mysqli_fetch_assoc($result)){
                            $image = explode(',',$row['images'])[0];
                    ?>
                    <tr>
                        <td><?= $row['id']?></td>
                        <td><img src="../admin/product-image/<?= $image?>" alt=""></td>
                        <td><?= $row['timestamp']?></td>
                        <td><?= $row['product_name']?></td>
                        <td>INR <?= $row['price']?></td>
                        <td><?= $row['qty']?></td>
                        <td><span class="status <?= $row['status']?>"><?= $row['status']?></span></td>
                        <td><button class="view-btn">View</button></td>
                    </tr>
                    <?php    
                        }
                    }else{
                    ?>
                    <tr>
                        <td colspan="8" class="no-orders">
                            No orders found
                        </td>
                    </tr>
                    <?php }?>

                </tbody>
            </table>
        </div>
    </section>
</main>
<?php
include '../layout/footer.php';
?>