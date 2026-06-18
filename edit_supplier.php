<?php
include('config.php');
include('sidebar.php');

// ID get from URL
$id = $_GET['id'];

// Old Data Fetch
$result = mysqli_query($link, "SELECT * FROM suppliers WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// Update Code
if(isset($_POST['btnupdate'])){

    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $phone    = $_POST["phone"];
    $gst      = $_POST["gst"];
    $address  = $_POST["address"];
    $city     = $_POST["city"];
    $state    = $_POST["state"];
    $country  = $_POST["country"];

    $update_query = "UPDATE suppliers SET 
        name='$name',
        email='$email',
        phone='$phone',
        gst_no='$gst',
        address='$address',
        city='$city',
        state='$state',
        country='$country'
        WHERE id='$id'";

    if(mysqli_query($link,$update_query)){
        echo "<script>alert('Supplier Updated Successfully');</script>";
        echo "<script>window.location='list_suppliers.php';</script>";
    } else {
        die("Error: " . mysqli_error($link));
    }
}
?>

<div class="content-page">
<div class="container-fluid">
<div class="card">
<div class="card-header">
    <h4>Edit Supplier</h4>
</div>
<div class="card-body">

<form method="post">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" class="form-control" value="<?= $row['name'] ?>">
</div>

<div class="form-group">
<label>Email</label>
<input type="text" name="email" class="form-control" value="<?= $row['email'] ?>">
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>">
</div>

<div class="form-group">
<label>GST No</label>
<input type="text" name="gst" class="form-control" value="<?= $row['gst_no'] ?>">
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" class="form-control"><?= $row['address'] ?></textarea>
</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city" class="form-control" value="<?= $row['city'] ?>">
</div>

<div class="form-group">
<label>State</label>
<input type="text" name="state" class="form-control" value="<?= $row['state'] ?>">
</div>

<div class="form-group">
<label>Country</label>
<input type="text" name="country" class="form-control" value="<?= $row['country'] ?>">
</div>

<br>
<button type="submit" name="btnupdate" class="btn btn-primary">Update Supplier</button>
<a href="list_suppliers.php" class="btn btn-danger">Cancel</a>

</form>

</div>
</div>
</div>
</div>

<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>