<?php
include('config.php');
include('link.php');
include('sidebar.php');

if(isset($_POST['assign']))
{
$staff_id = $_POST['staff_id'];
$title = $_POST['task_title'];
$desc = $_POST['description'];
$deadline = $_POST['deadline'];

mysqli_query($link,"
INSERT INTO staff_tasks (staff_id,task_title,description,deadline,status)
VALUES ('$staff_id','$title','$desc','$deadline','Pending')
");

echo "<script>alert('Task Assigned Successfully');</script>";
}
?>

<div class="content-page">
<div class="container-fluid">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Assign Task to Staff</h4>
</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Select Staff</label>

<select name="staff_id" class="form-control">

<option value="">Select Staff</option>

<?php
$q=mysqli_query($link,"SELECT * FROM tblstaff");
while($row=mysqli_fetch_assoc($q))
{
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['S_name']; ?>
</option>

<?php } ?>

</select>
</div>


<div class="col-md-6 mb-3">
<label>Deadline</label>
<input type="date" name="deadline" class="form-control">
</div>


<div class="col-md-6 mb-3">
<label>Task Title</label>
<input type="text" name="task_title" class="form-control" placeholder="Enter Task Title">
</div>


<div class="col-md-6 mb-3">
<label>Status</label>
<select class="form-control" disabled>
<option>Pending</option>
</select>
</div>


<div class="col-md-12 mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="4"
placeholder="Write task details"></textarea>
</div>


<div class="col-md-12 text-center">

<button class="btn btn-success px-4" name="assign">
Assign Task
</button>

</div>

</div>

</form>

</div>

</div>


<!-- Assigned Tasks List -->

<div class="card shadow mt-4">

<div class="card-header bg-info text-white">
<h4 class="mb-0">All Assigned Tasks</h4>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered text-center">

<thead class="bg-light">

<tr>

<th>Staff</th>
<th>Task</th>
<th>Description</th>
<th>Deadline</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$q=mysqli_query($link,"
SELECT st.*, s.S_name
FROM staff_tasks st
JOIN tblstaff s ON s.id = st.staff_id
ORDER BY st.deadline ASC
");

while($row=mysqli_fetch_assoc($q))
{

?>

<tr>

<td><?php echo $row['S_name']; ?></td>

<td><?php echo $row['task_title']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['deadline']; ?></td>

<td>

<?php
if($row['status']=="Completed")
{
echo "<span class='badge bg-success'>Completed</span>";
}
else
{
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
?>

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

<?php
include('footer.php');
include('script.php');
?>