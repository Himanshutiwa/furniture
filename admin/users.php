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
                                <h6 class="mb-4"><i class="fa fa-users px-2"></i>Users List</h6>
                                <a href="add-users.php" class="btn btn-danger">ADD USERS</a>
                            </div>
                            <?php 
                            if(isset($_GET['msg'])){
                            ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                &#x2714; <?= $_GET['msg']?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php
                            }
                            ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">Timestamp</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "Select * from users";
                                        $data = mysqli_query($con,$sql);
                                        if(mysqli_num_rows($data)>0){
                                            while($result = mysqli_fetch_assoc($data)){
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $result['id']?></th>
                                            <td><?= $result['name']?></td>
                                            <td><?= $result['email']?></td>
                                            <td><?= $result['phone']?></td>
                                            <td><?= $result['timestamp']?></td>
                                            <td>
                                                <a href="users-edit.php?id=<?= $result['id']?>"><i class="fa fa-edit px-2 text-success"></i></a>
                                                <a href="users-delte.php"><i class="fa fa-trash"></i></a>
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