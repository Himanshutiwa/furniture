<?php
include 'layout/sidebar.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $product_name = $_POST['product_name'];
    $sku = $_POST['sku'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $short_desc = $_POST['short_desc'];
    $long_desc = $_POST['long_desc'];
    foreach($_FILES['images']['name'] as $key=>$val){
        $name = time().$val;
        $imgarr[]= $name;
        $tmp_name = $_FILES['images']['tmp_name'][$key];
        if(!is_dir('product-image'))
            mkdir('product-image');
        move_uploaded_file($tmp_name,'product-image/'.$name);
    }
    $imgstr = implode(',',$imgarr);
    $sql = "insert into products(product_name,sku,price,category,short_desc,long_desc,images) 
    values('$product_name','$sku','$price',$category,'$short_desc','$long_desc','$imgstr')";
    if(mysqli_query($con,$sql)){
        $success = "Product Added successfully";
    }
}
?>
        <!-- Sidebar End -->
        <!-- Content Start -->
        <div class="content">
            <?php include 'layout/header.php';?>
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    
                    <div class="col-sm-12 col-xl-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="mb-4"><i class="fa fa-table px-2"></i>ADD PRODUCT FORM</h6>
                                <a href="product.php" class="btn btn-danger"><i class="fa fa-arrow-left px-2"></i>BACK</a>
                            </div>
                            <?php 
                            if(isset($success)){
                            ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                &#x2714; <?= $success?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php
                            }
                            ?>
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="product_name" id="floatingInput"
                                        placeholder="name@example.com">
                                    <label for="floatingInput">Product Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="sku" id="floatingSku"
                                        placeholder="name@example.com">
                                    <label for="floatingSku">SKU</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="price" id="floatingPassword"
                                        placeholder="price">
                                    <label for="floatingPassword">Price</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="floatingSelect"
                                        aria-label="Floating label select example" name="category">
                                        <option selected>--Select Category--</option>
                                        <?php
                                        $sql = "Select * from category";
                                        $cat = mysqli_query($con,$sql);
                                        while($row = mysqli_fetch_assoc($cat)){
                                        
                                        ?>
                                        <option value="<?= $row['id']?>"><?= $row['category_name']?></option>
                                        <?php
                                            
                                        }?>
                                    </select>
                                    <label for="floatingSelect">Category</label>
                                </div>
                                <div class="mb-3">
                                    <input class="form-control bg-dark py-3" name="images[]" multiple type="file" id="formFile">
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" placeholder="Short description"
                                        id="floatingTextarea" style="height: 150px;" name="short_desc"></textarea>
                                    <label for="floatingTextarea">Short Description</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" placeholder="Long description"
                                        id="floatingTextarea" style="height: 150px;" name="long_desc"></textarea>
                                    <label for="floatingTextarea">Long Description</label>
                                </div>
                                <div class="col-lg-3 mb-3">
                                    <input type="submit" value="ADD PRODUCT" class="p-3 form-control bg-danger text-white">
                                </div>
                            </form>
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