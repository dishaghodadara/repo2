<?php include('config.php') ?>
<?php include('sidebar.php') ?>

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
        echo "<script> alert('Purchase Inserted'); </script>";
    } else {
        echo "<script> alert('Error in add purchase'); </script>";
    }
    mysqli_close($link);
}
?>

<div class="content-page">
    <div class="container-fluid add-form-list">
        <?php
        if (isset($_GET['id'])) {

            $id = intval($_GET['id']);

            $sql = "SELECT * FROM tblPurchase";
            $result = mysqli_query($link, $sql);
            $row = mysqli_fetch_assoc($result)
        ?>
            <form method="POST">

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" class="form-control" name="date" required value="<?= $row['date'] ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Reference No *</label>
                            <input type="text" class="form-control" name="refno" required value="<?= $row['referenceNo'] ?>">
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
                            <input type="number" step="0.01" name="gst" class="form-control" value="<?= $row['gst'] ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Discount</label>
                            <input type="number" step="0.01" name="discount" class="form-control" value="<?= $row['discount'] ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Total Payment *</label>
                            <input type="number" step="0.01" name="total" class="form-control" required value="<?= $row['totalpayment'] ?>">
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

                <button type="submit" class="btn btn-primary" name="btnedit">
                    Edit Purchase
                </button>
                <button type="reset" class="btn btn-danger">Reset</button>

            </form>

        <?php }

        if (isset($_POST['btnedit'])) {
            $date = $_POST["date"];
            $refno = $_POST["refno"];
            $supplier = $_POST["supplier"];
            $recstu = $_POST["recstu"];
            $gst = $_POST["gst"];
            $discount = $_POST["discount"];
            $total = $_POST["total"];
            $pay = $_POST["pay"];
            $insert_query = "update tblPurchase set date = '$date',referenceNo= '$refno',supplier_name  = '$supplier',recivedstatus = '$recstu',gst='$gst',discount='$discount',totalpayment='$total',paymentstatus='$pay' where id='$id'";
            if (mysqli_query($link, $insert_query)) {
                echo "<script> alert('Purchase Edited'); window.location='listpurchase.php';</script>";
            } else {
                echo "<script> alert('Error in edit purchase'); </script>";
            }
            mysqli_close($link);
        }

        ?>
    </div>
</div>



<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>