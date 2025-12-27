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
                            <h6 class="mb-4"><i class="fa fa-table px-2"></i>Contact List</h6>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">First Name</th>
                                            <th scope="col">Last Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Message</th>
                                            <th scope="col">Response</th>
                                            <th scope="col">Timestamp</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "Select * from contact";
                                        $data = mysqli_query($con,$sql);
                                        if(mysqli_num_rows($data)>0){
                                            while($result = mysqli_fetch_assoc($data)){
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $result['id']?></th>
                                            <td><?= $result['firstname']?></td>
                                            <td><?= $result['lastname']?></td>
                                            <td><?= $result['email']?></td>
                                            <td><?= $result['message']?></td>
                                            <td><?= $result['response']?></td>
                                            <td><?= $result['timestamp']?></td>
                                            <td>
                                                <a href="contact-edit.php"><i class="fa fa-edit px-2 text-success"></i></a>
                                                <a href="contact-delte.php"><i class="fa fa-trash"></i></a>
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