<?php
include('config.php');
include('sidebar.php');

$id = $_GET['id']; // bill_id from URL

// UPDATE LOGIC
if(isset($_POST['update']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $total_amount = $_POST['total_amount'];
    $payment_method = $_POST['payment_method'];
    $bill_status = $_POST['bill_status'];

    $query = "UPDATE tblbill SET
                fullname='$fullname',
                email='$email',
                address='$address',
                total_amount='$total_amount',
                payment_method='$payment_method',
                bill_status='$bill_status'
              WHERE bill_id='$id'";

    $result = mysqli_query($conn,$query);

    if($result)
    {
        echo "<script>
                alert('Bill Updated Successfully');
                window.location='manage_bill.php';
              </script>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}

// FETCH DATA
$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tblbill WHERE bill_id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Bill</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-4">

<h3>Update Bill</h3>

<form method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control"
value="<?php echo $data['fullname']; ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $data['email']; ?>" required>
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" class="form-control" required><?php echo $data['address']; ?></textarea>
</div>

<div class="form-group">
<label>Total Amount</label>
<input type="number" name="total_amount" class="form-control"
value="<?php echo $data['total_amount']; ?>" required>
</div>

<div class="form-group">
<label>Payment Method</label>
<select name="payment_method" class="form-control">
<option value="Cash" <?php if($data['payment_method']=="Cash") echo "selected"; ?>>Cash</option>
<option value="Online" <?php if($data['payment_method']=="Online") echo "selected"; ?>>Online</option>
</select>
</div>

<div class="form-group">
<label>Bill Status</label>
<select name="bill_status" class="form-control">
<option value="Pending" <?php if($data['bill_status']=="Pending") echo "selected"; ?>>Pending</option>
<option value="Paid" <?php if($data['bill_status']=="Paid") echo "selected"; ?>>Paid</option>
</select>
</div>

<button type="submit" name="update" class="btn btn-primary">
Update Bill
</button>

<a href="manage_bill.php" class="btn btn-secondary">Cancel</a>

</form>

</div>
</body>
</html>