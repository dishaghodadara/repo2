<?php include('config.php') ?>
<?php include('sidebar.php') ?>

<?php
if (isset($_POST['btndelete']) && isset($_GET['id'])) {
    $id = $_POST['txtid'];
    $delete = "DELETE FROM suppliers WHERE id='$id'";
    if (mysqli_query($link, $delete)) {
        echo "<script>alert('Supplier deleted successfully');</script>";
        exit;
    } else {
        echo "<script>alert('Error')</script>";
    }
}
?>

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">Supplier List</h4>
                        <p class="mb-0">Manage your suppliers from here.</p>
                    </div>
                    <a href="add_supplier.php" class="btn btn-primary add-list">
                        <i class="las la-plus mr-3"></i>Add Supplier
                    </a>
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
                                <th>Phone</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Country</th>
                                <th>GST No</th>
                                <th>Action</th>
                            </tr>
                        </thead>


                        <?php
                        $sql = "SELECT * FROM suppliers";
                        $result = mysqli_query($link, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['address'] ?></td>
                                <td><?= $row['city'] ?></td>
                                <td><?= $row['state'] ?></td>
                                <td><?= $row['country'] ?></td>
                                <td><?= $row['gst_no'] ?></td>

                                <td>
                                    <div class="d-flex align-items-center list-action">
                                        <a class="badge bg-success mr-2" href="edit_supplier.php?id=<?= $row['id'] ?>">
                                            <i class="ri-pencil-line mr-0"></i>
                                        </a>

                                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this Supplier?');" style="margin: 0;">
                                            <input type="hidden" name="txtid" value="<?= $row['id'] ?>">
                                            <button type="submit" name="btndelete" class="badge bg-warning border-0" style="cursor: pointer;">
                                                <i class="ri-delete-bin-line mr-0"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>