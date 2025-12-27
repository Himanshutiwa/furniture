<?php
include 'layout/sidebar.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $editorData = htmlspecialchars($_POST['blog-editor']);
    $title = $_POST['title'];
    $imagename = time().$_FILES['main_image']['name'];
    $imagetmpname = $_FILES['main_image']['tmp_name'];
    if(!is_dir('blog-image')){
        mkdir('blog-image');
    }
    move_uploaded_file($imagetmpname,'blog-image/'.$imagename);
    $sql = "Insert into blog(title,main_image,blog_data) values('$title','$imagename','$editorData')";
    if(mysqli_query($con,$sql)){
        $success = "Blog Created successfully";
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
                                <h6 class="mb-4"><i class="fa fa-blog px-2"></i>ADD BLOG FORM</h6>
                                <a href="blog.php" class="btn btn-danger"><i class="fa fa-arrow-left px-2"></i>BACK</a>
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
                                        placeholder="category name">
                                    <label for="floatingInput">Title</label>
                                </div>
                                <div class="mb-3">
                                    <input class="form-control bg-dark p-3" name="main_image" type="file" id="formFile">
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea name="blog-editor" id="blog-textarea" class="form-control" placeholder="Enter blog data"></textarea>
                                    <label for="floatingInput">Blog Data</label>
                                </div>
                                <div class="col-lg-3 mb-3">
                                    <input type="submit" class="p-3 form-control bg-danger text-white">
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