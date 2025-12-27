<?php
ob_start();
include 'layout/sidebar.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $id = $_POST['uid'];
    $sql = "Update users set name='$name',email='$email',phone='$phone' where id=$id";
    if(mysqli_query($con,$sql)){
        header('Location:users.php?msg=Users Edit Successfully');
    }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "Select * from users where id=$id";
    $data = mysqli_query($con,$sql);
    $single = mysqli_fetch_assoc($data);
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
                                <h6 class="mb-4"><i class="fa fa-table px-2"></i>EDIT USERS</h6>
                                <a href="users.php" class="btn btn-danger"><i class="fa fa-arrow-left px-2"></i>BACK</a>
                            </div>
                            <form action="" method="post" class="p-5">
                                <input type="hidden" name="uid" value="<?= $single['id']?>">
                                <div class="form-floating mb-3">
                                    <input type="text" name="name" value="<?= $single['name']?>" class="form-control" id="floatingInput"
                                        placeholder="Name">
                                    <label for="floatingInput">Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="email" value="<?= $single['email']?>" class="form-control" id="floatingPassword"
                                        placeholder="Email">
                                    <label for="floatingPassword">Email</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="phone" value="<?= $single['phone']?>" class="form-control" id="floatingPhone"
                                        placeholder="Phone">
                                    <label for="floatingPhone">Phone Number</label>
                                </div>
                                <div class="col-lg-3 mb-3">
                                    <input type="submit" name="useredit" class="p-3 form-control bg-danger text-white">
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
}else{
    header('Location:users.php');
}
include 'layout/footer.php';
?>