<?php
include('config.php');
include('sidebar.php');

// Get ID from URL
$id = $_GET['id'];

// Fetch existing data
$result = mysqli_query($link, "SELECT * FROM sales WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// Update Code
if(isset($_POST['btnupdate'])){

    $sale_date = $_POST["date"];
    $customer_name = $_POST["customer"];
    $billar = $_POST["biller"];
    $tax = $_POST["order_tax"];
    $status = $_POST["sale_status"];
    $paid = $_POST["payment_status"];

    $update = "UPDATE sales SET 
        sale_date='$sale_date',
        customer_name='$customer_name',
        billar='$billar',
        tax='$tax',
        status='$status',
        paid='$paid'
        WHERE id='$id'";

    if(mysqli_query($link,$update)){
        echo "<script>alert('Sale Updated Successfully');</script>";
        echo "<script>window.location='list_sales.php';</script>";
    } else {
        die("Error: " . mysqli_error($link));
    }
}
?>

<div class="content-page">
<div class="container-fluid">
<div class="card">
<div class="card-header">
    <h4>Edit Sale</h4>
</div>
<div class="card-body">

<form method="post">

<div class="form-group">
<label>Date</label>
<input type="date" name="date" class="form-control" value="<?= $row['sale_date'] ?>">
</div>

<div class="form-group">
<label>Customer</label>
<input type="text" name="customer" class="form-control" value="<?= $row['customer_name'] ?>">
</div>

<div class="form-group">
<label>Biller</label>
<input type="text" name="biller" class="form-control" value="<?= $row['billar'] ?>">
</div>

<div class="form-group">
<label>Order Tax</label>
<input type="text" name="order_tax" class="form-control" value="<?= $row['tax'] ?>">
</div>

<div class="form-group">
<label>Sale Status</label>
<input type="text" name="sale_status" class="form-control" value="<?= $row['status'] ?>">
</div>

<div class="form-group">
<label>Payment Status</label>
<input type="text" name="payment_status" class="form-control" value="<?= $row['paid'] ?>">
</div>

<br>
<button type="submit" name="btnupdate" class="btn btn-primary">Update Sale</button>
<a href="list_sales.php" class="btn btn-danger">Cancel</a>

</form>

</div>
</div>
</div>
</div>

<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>