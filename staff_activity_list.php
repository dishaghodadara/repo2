<?php
include('config.php');
include('link.php');
include('sidebar.php');

/* -------- MARK AS READ ACTION -------- */

if(isset($_GET['read_id']))
{
$id = $_GET['read_id'];

mysqli_query($link,"
UPDATE staff_activity 
SET is_read='1'
WHERE id='$id'
");
}

/* -------- FETCH DATA -------- */

$q = mysqli_query($link,"
SELECT sa.*, s.S_name
FROM staff_activity sa
JOIN tblstaff s ON s.id = sa.staff_id
ORDER BY sa.activity_date DESC
");
?>

<div class="content-page">
<div class="container-fluid">

<div class="card shadow-lg">

<div class="card-header bg-info text-white">
<h4 class="mb-0">Staff Daily Activity Report</h4>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover text-center">

<thead class="bg-light">
<tr>
<th>Staff</th>
<th>Date</th>
<th>Activity Type</th>
<th>Module</th>
<th>Work Done</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>

<td><b><?php echo $row['S_name']; ?></b></td>

<td><?php echo date("d M Y",strtotime($row['activity_date'])); ?></td>

<td>
<div class="d-flex justify-content-center">
<p class="badge rounded-pill bg-info  px-3 py-2">
<i class="ri-briefcase-line"></i> <?php echo $row['activity_type']; ?>
</p>
</div>
</td>

<td><?php echo $row['module_name']; ?></td>

<td><?php echo $row['work_done']; ?></td>

<td><?php echo $row['time_spent']; ?></td>

<!-- STATUS -->

<td>

<?php
if($row['is_read']==1)
{
echo "<span class='badge rounded-pill bg-success px-3 py-2'>
<i class='ri-check-line'></i> Seen
</span>";
}
else
{
echo "<span class='badge rounded-pill bg-warning text-dark px-3 py-2'>
<i class='ri-time-line'></i> Pending
</span>";
}
?>

</td>

<!-- ACTION -->

<td>

<?php if($row['is_read']==0){ ?>

<a href="?read_id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-info rounded-pill px-3"
onclick="return confirm('Mark this activity as read?');">

<i class="ri-eye-line"></i> Mark Read

</a>

<?php } else { ?>

<span class="badge rounded-pill bg-secondary px-3 py-2">
<i class="ri-check-double-line"></i> Completed
</span>

<?php } ?>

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