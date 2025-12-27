<?php
include 'layout/sidebar.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $title = $_POST['title'];
    $pageKey = $_POST['page_key'];
    $checksql= "select *from pages where page_key='$pageKey'";
    $checkdata = mysqli_query($con,$checksql);
    if(mysqli_num_rows($checkdata)>0){
        echo "<script>alert('Page Key Already exists.')</script>";
    }else{
        $desc = $_POST['description'];
        if(!empty($_FILES['banner']['name'])){
            $banner = time().$_FILES['banner']['name'];
            $tmp_name = $_FILES['banner']['tmp_name'];
            if(!is_dir('pages-image'))
                mkdir('pages-image');
            move_uploaded_file($tmp_name,'pages-image/'.$banner);
        }
        $sql = "insert into pages(title,page_key,description,banner) 
        values('$title','$pageKey','$desc','$banner')";
        if(mysqli_query($con,$sql)){
            $success = "Pages Added successfully";
        }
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
                                <h6 class="mb-4"><i class="fa fa-table px-2"></i>ADD PAGES FORM</h6>
                                <a href="pages.php" class="btn btn-danger"><i class="fa fa-arrow-left px-2"></i>BACK</a>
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
                                    <input type="text" class="form-control" name="title" id="floatingInput"
                                        placeholder="name@example.com">
                                    <label for="floatingInput">Title</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="page_key" id="floatingSku"
                                        placeholder="name@example.com">
                                    <label for="floatingSku">Page Key</label>
                                </div>
                                <div class="mb-3">
                                    <input class="form-control bg-dark py-3" name="banner" type="file" id="formFile">
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" placeholder="Description"
                                        id="floatingTextarea" style="height: 150px;" name="description"></textarea>
                                    <label for="floatingTextarea">Description</label>
                                </div>
                                <div class="col-lg-3 mb-3">
                                    <input type="submit" value="ADD PAGES" class="p-3 form-control bg-danger text-white">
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