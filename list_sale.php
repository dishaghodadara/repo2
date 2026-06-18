<?php
include('config.php');
include('sidebar.php');

// DELETE Sale
if(isset($_POST['btndelete'])){
    $id = $_POST['txtid'];
    $delete = "DELETE FROM sales WHERE id='$id'";
    if(mysqli_query($link, $delete)){
        echo "<script>alert('Sale deleted successfully');</script>";
        // header("Location: list_sales.php"); exit; // optional page refresh
    } else {
        echo "<script>alert('Error deleting sale');</script>";
    }
}
?>

<div class="content-page">
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-3">Sales List</h4>
                    <p class="mb-0">This list shows all your sales. You can delete any sale if needed.</p>
                </div>
                <a href="addsale.php" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Sale</a>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <table class="data-table table mb-0 tbl-server-info">
                    <thead class="bg-white text-uppercase">
                        <tr class="ligth ligth-data">
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Paid</th>
                            <th>Status</th>
                            <th>Billar</th>
                            <th>Tax</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT * FROM sales ORDER BY id DESC";
                    $result = mysqli_query($link, $sql);
                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                        <tr class="text-success">
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['sale_date'] ?></td>
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td><?= $row['paid'] ?></td>
                            <td><?= $row['status'] ?></td>
                            <td><?= htmlspecialchars($row['billar']) ?></td>
                            <td><?= htmlspecialchars($row['tax']) ?></td>
                            <td>
                                <div class="d-flex align-items-center list-action">
                                   <a class="badge bg-success mr-2" href="edit_sale.php?id=<?= $row['id'] ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Are you sure you want to delete this sale?');">
                                        <input type="hidden" name="txtid" value="<?= $row['id'] ?>">
                                        <button type="submit" name="btndelete" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php include('footer.php'); ?>
<?php include('script.php'); ?>
<?php include('link.php'); ?>