<?php include('../config.php') ?>
<?php include('SttafHeader.php') ?>

<?php
if (isset($_POST['btnadd'])) {
    $date = $_POST["date"];
    $refno = $_POST["refno"];
    $supplier = $_POST["supplier"];
    $recstu = $_POST["recstu"];
    $gst = $_POST["gst"];
    $discount = $_POST["discount"];
    $total = $_POST["total"];
    $pay = $_POST["pay"];
    $insert_query = "insert into tblPurchase (date,referenceNo ,supplier_name ,recivedstatus ,gst,discount ,totalpayment ,paymentstatus) values ('$date','$refno','$supplier','$recstu','$gst','$discount','$total','$pay')";
    if (mysqli_query($link, $insert_query)) {
        echo "<script> alert('Purchase Inserted');window.location='listpurchase.php'; </script>";
    } else {
        echo "<script> alert('Error in add purchase'); </script>";
    }
    mysqli_close($link);
}
?>

<div class="content-page">
    <div class="container-fluid add-form-list">
        <form method="POST">

            <div class="row">

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" class="form-control" name="date" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Reference No *</label>
                        <input type="text" class="form-control" name="refno" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Supplier *</label>
                        <select name="supplier" class="form-control" required>
                            <option value="">Select Supplier</option>
                            <?php
                            include('../config.php');
                            $supplier = mysqli_query($link, "SELECT * FROM suppliers");
                            while ($row = mysqli_fetch_assoc($supplier)) {
                            ?>
                                <option value="<?= $row['name'] ?>">
                                    <?= $row['name'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Received Status</label>
                        <select name="recstu" class="form-control">
                            <option value="Received">Received</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Order Tax (GST)</label>
                        <input type="number" step="0.01" name="gst" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Discount</label>
                        <input type="number" step="0.01" name="discount" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Total Payment *</label>
                        <input type="number" step="0.01" name="total" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Payment Status</label>
                        <select name="pay" class="form-control">
                            <option value="Paid">Paid</option>
                            <option value="Unpaid">Unpaid</option>
                        </select>
                    </div>
                </div>

            </div>

            <button type="submit" class="btn btn-primary" name="btnadd">
                Add Purchase
            </button>
            <button type="reset" class="btn btn-danger">Reset</button>

        </form>
    </div>
</div>



<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>