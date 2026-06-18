<?php
require_once('config.php');
include('sidebar.php');
?>

<div class="content-page">
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>All Schemes</h4>
    <a href="add_scheme.php" class="btn btn-primary">
        <i class="ri-add-line"></i> Add Scheme
    </a>
</div>

<div class="card shadow">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover">
<thead class="">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Title</th>
    <th>Subtitle</th>
    <th>Discount</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php
$sql = "SELECT * FROM tblschemes ORDER BY id DESC";
$result = mysqli_query($link,$sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>

<td>
<?php 
$image_path = "assets/UserStyle/img/".$row['image']; 

if(!empty($row['image']) && file_exists($image_path)) {
    echo '<img src="'.$image_path.'" width="70" height="60" style="object-fit:cover;">';
} else {
    echo '<img src="./userpanel/img/default.png" width="70" height="60" style="object-fit:cover;">'; // optional placeholder
}
?>
</td>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['subtitle']; ?></td>
<td><?php echo $row['discount']; ?>%</td>

<td>
<a href="edit_scheme.php?id=<?php echo $row['id']; ?>" 
class="btn btn-success btn-sm">
<i class="ri-pencil-line"></i>
</a>

<a href="delete_scheme.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">
<i class="ri-delete-bin-line"></i>
</a>
</td>

</tr>

<?php
}
}else{
echo "<tr><td colspan='6' class='text-center'>No Schemes Found</td></tr>";
}
?>

</tbody>
</table>

</div>
</div>

</div>
</div>

<?php include('footer.php'); ?>
<?php include('script.php'); ?>