<?php
include 'layout/sidebar.php';
?>
        <!-- Sidebar End -->
        <!-- Content Start -->
        <div class="content">
            <?php include 'layout/header.php';?>
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="mb-4"><i class="fa fa-table px-2"></i>Products List</h6>
                                <a href="add-product.php" class="btn btn-danger">ADD PRODUCT</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Product Name</th>
                                            <th scope="col">SKU</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Images</th>
                                            <th scope="col">Short Description</th>
                                            <th scope="col">Long Description</th>
                                            <th scope="col">Timestamp</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sql = "Select * from products join category on products.category=category.id";
                                            $data = mysqli_query($con,$sql);
                                            if(mysqli_num_rows($data)>0){
                                                while($result = mysqli_fetch_assoc($data)){
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $result['id']?></th>
                                            <td><?= $result['product_name']?></td>
                                            <td><?= $result['sku']?></td>
                                            <td><?= $result['price']?></td>
                                            <td><?= $result['category_name']?></td>
                                            <td>
                                                <?php
                                                    $img = explode(',',$result['images']);
                                                    foreach($img as $val){
                                                        echo "<img class='mx-2 border border-1 border-white p-2' src='product-image/$val' height='50' width='50'>";
                                                    }
                                                ?>
                                            </td>
                                            <td><?= $result['short_desc']?></td>
                                            <td><?= $result['long_desc']?></td>
                                            <td><?= $result['timestamp']?></td>
                                            <td>
                                                <a href="product-update.php?id=<?= $result['id']?>"><i class="fa fa-edit px-2 text-success"></i></a>
                                                <a href="product-delete.php?id=<?= $result['id']?>"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content End -->
        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
<?php
include 'layout/footer.php';
?>