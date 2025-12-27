<?php

include 'layout/sidebar.php';

$id = $_GET['id'];

// Fetch old product data
$sql = "SELECT * FROM products WHERE id='$id'";
$data = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($data);

// Update Logic
if (isset($_POST['update_product'])) {

    $product_name = $_POST['product_name'];
    $sku          = $_POST['sku'];
    $price        = $_POST['price'];
    $category     = $_POST['category'];
    $short_desc   = $_POST['short_desc'];
    $long_desc    = $_POST['long_desc'];

    // Image update optional
    if (!empty($_FILES['images']['name'][0])) {
        $imgArr = [];
        foreach ($_FILES['images']['name'] as $key => $img) {
            $imgName = time() . '_' . $img;
            move_uploaded_file($_FILES['images']['tmp_name'][$key], "product-image/" . $imgName);
            $imgArr[] = $imgName;
        }
        $images = implode(',', $imgArr);

        $update = "UPDATE products SET
            product_name='$product_name',
            sku='$sku',
            price='$price',
            category='$category',
            images='$images',
            short_desc='$short_desc',
            long_desc='$long_desc'
            WHERE id='$id'";
    } else {
        $update = "UPDATE products SET
            product_name='$product_name',
            sku='$sku',
            price='$price',
            category='$category',
            short_desc='$short_desc',
            long_desc='$long_desc'
            WHERE id='$id'";
    }

    if (mysqli_query($con, $update)) {
        header("Location: product-list.php");
    }
}
?>

<!-- Content Start -->
<div class="content">
<?php include 'layout/header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Update Product</h6>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control"
                                   value="<?= $row['product_name']; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control"
                                   value="<?= $row['sku']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" class="form-control"
                                   value="<?= $row['price']; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control" required>
                                <?php
                                $cat = mysqli_query($con, "SELECT * FROM category");
                                while ($c = mysqli_fetch_assoc($cat)) {
                                ?>
                                <option value="<?= $c['id']; ?>"
                                    <?= ($row['category'] == $c['id']) ? 'selected' : ''; ?>>
                                    <?= $c['category_name']; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Existing Images</label><br>
                        <?php
                        $imgs = explode(',', $row['images']);
                        foreach ($imgs as $img) {
                            echo "<img src='product-image/$img' height='60' class='me-2 border p-1'>";
                        }
                        ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Change Images (Optional)</label>
                        <input type="file" name="images[]" class="form-control" multiple>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_desc" class="form-control" rows="3"><?= $row['short_desc']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_desc" class="form-control" rows="5"><?= $row['long_desc']; ?></textarea>
                    </div>

                    <button type="submit" name="update_product" class="btn btn-success">
                        Update Product
                    </button>
                    <a href="product-list.php" class="btn btn-secondary">Back</a>

                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'layout/footer.php'; ?>
