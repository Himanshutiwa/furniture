<?php
include '../layout/header.php';
?>
<main class="account-wrapper">
    <?php include 'sidebar.php'?>
    <section class="account-content">
        <div class="orders-card">
            <h2>My Address</h2>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th>State</th>
                        <th>Zip Code</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Timestamp</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $userid = $_SESSION['userdata']['id'];
                    $sql = "Select * from address where userid=$userid";
                    $res = mysqli_query($con,$sql);
                    if(mysqli_num_rows($res)>0){
                        while($result = mysqli_fetch_assoc($res)){
                    ?>
                    <tr>
                        <td><?= $result['name']?></td>
                        <td><?= $result['country']?></td>
                        <td><?= $result['company_name']?></td>
                        <td><?= $result['address']?></td>
                        <td><?= $result['state']?></td>
                        <td><?= $result['zip_code']?></td>
                        <td><?= $result['email']?></td>
                        <td><?= $result['phone']?></td>
                        <td><?= $result['timestamp']?></td>
                        <td>
                            <a href="address-delete.php?id=<?= $result['id']?>"><i class="material-icons" style="color:red">delete</i></a>
                            <a href="address-edit.php?id=<?= $result['id']?>"><i class="material-icons" style="color:green">edit</i></a>
                        </td>
                    </tr>
                    <?php     
                        }
                    }else{
                    ?>
                    <tr>
                        <td colspan="10" class="no-orders">
                            No address found
                        </td>
                    </tr>
                    <?php
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </section>
</main>
<?php
include '../layout/footer.php';
?>