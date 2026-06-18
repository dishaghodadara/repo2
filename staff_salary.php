<?php
include('config.php');
include('link.php');
include('sidebar.php');

$month = date("m");
$year = date("Y");
$salary_per_day = 500;

$q = mysqli_query($link,"
SELECT s.id,s.S_name,s.role,
COUNT(a.id) as present_count
FROM tblstaff s
LEFT JOIN staff_attendance a
ON s.id = a.staff_id 
AND a.status='Present'
AND MONTH(a.attendance_date)='$month'
AND YEAR(a.attendance_date)='$year'
GROUP BY s.id
");
?>

<div class="content-page">
<div class="container-fluid">

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Staff Salary Management</h4>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover text-center align-middle">

<thead class="bg-light">
<tr>
<th>Staff Name</th>
<th>Role</th>
<th>Total Attendance</th>
<th>Salary / Day</th>
<th>Total Salary</th>
</tr>
</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($q)){

$attendance = $row['present_count'];
$total_salary = $attendance * $salary_per_day;

?>

<tr>

<td><b><?php echo $row['S_name']; ?></b></td>

<td><?php echo $row['role']; ?></td>

<td><?php echo $attendance; ?></td>

<td>₹ <?php echo $salary_per_day; ?></td>

<td>
<span class="badge bg-success px-3 py-2">
₹ <?php echo $total_salary; ?>
</span>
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