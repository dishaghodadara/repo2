<?php
require_once('config.php');
include('sidebar.php');

if(isset($_POST['submit'])){

$title = $_POST['title'];
$subtitle = $_POST['subtitle'];
$discount = $_POST['discount'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$image);

$query = "INSERT INTO tblschemes (title,subtitle,discount,image)
VALUES ('$title','$subtitle','$discount','$image')";

mysqli_query($conn,$query);

echo "<script>alert('Scheme Added Successfully');
window.location='schemes_list.php';</script>";
}
?>

<div class="content-page">
<div class="container-fluid">

<div class="card shadow mt-4">
<div class="card-header ">
<h4>Add Scheme</h4>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Subtitle</label>
<input type="text" name="subtitle" class="form-control">
</div>

<div class="mb-3">
<label>Discount (%)</label>
<input type="number" name="discount" class="form-control" required>
</div>

<div class="mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<div class="text-center">
<button type="submit" name="submit" class="btn btn-success">
Add Scheme
</button>

<button type="reset" class="btn btn-secondary">
Reset
</button>
</div>
</form>
</div>
</div>

</div>
</div>

<?php include('footer.php'); ?>
<?php include('script.php');?>
