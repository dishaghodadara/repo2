<?php
include('config.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Messages</title>
<link rel="stylesheet" href="assets/css/backend.min.css">
<link rel="stylesheet" href="assets/css/backend.css">
</head>

<body>

<div class="wrapper">

<?php include('sidebar.php'); ?>


<div class="content-page">
<div class="container-fluid">

<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-header">
<h4 class="card-title">Contact Messages</h4>
</div>

<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered table-striped">
<thead class="bg-primary text-white">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$query = mysqli_query($link,"SELECT * FROM tblcontact ORDER BY id DESC");

while($row = mysqli_fetch_array($query))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>


<td>
<a href="delete_contact.php?id=<?php echo $row['id']; ?>"
   onclick="return confirm('Delete this message?')"
   class="btn btn-danger btn-sm">Delete</a>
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

</div>
</div>

<?php include('footer.php'); ?>

<script src="assets/js/backend-bundle.min.js"></script>
<script src="assets/js/app.js"></script>

</body>
</html>