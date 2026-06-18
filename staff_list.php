<?php include('config.php') ?>
<?php include('sidebar.php')?>



<div class="content-page">
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3 text-orange">STAFF MEMBERS</h4>
                       
                    </div>
                   
                </div>
            </div>
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                <table class="data-table table mb-0 tbl-server-info">
                    <thead class="bg-white text-uppercase">
                        <tr class="ligth ligth-data">
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joining Date</th>
                        </tr>
                    </thead>
                                        <?php
    $sql = "SELECT * FROM tblstaff";
    $result = mysqli_query($link, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
                    <tr class="text-success">
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['S_name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['role'] ?></td>
                        <td><?= $row['joining_date'] ?></td>
                       
                    </tr>

                    <?php } ?>
                   
                </table>
            </div>
        </div>
    </div>
        <!-- Page end  -->
    </div>
    </div>

<?php include('footer.php')?>
<?php include('script.php')?>
<?php include('link.php')?>
