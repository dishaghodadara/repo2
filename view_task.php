<?php
include('../config.php');
include('link.php');
include('SttafHeader.php');

/* Example staff id */
if(isset($_SESSION['id'])){
$staff_id = $_SESSION['id'];
}

if(isset($_GET['complete']))
{
$id = $_GET['complete'];

mysqli_query($link,"
UPDATE staff_tasks
SET status='Completed'
WHERE id='$id'
");

echo "<script>alert('Task Completed');</script>";
}
?>

<div class="content-page">
    <div class="container-fluid">

        <div class="card shadow-lg">

            <div class="card-header bg-success text-white">
                <h4 class="mb-0">My Assigned Tasks</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover text-center">

                        <thead class="bg-light">

                            <tr>

                                <th>Task</th>
                                <th>Description</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

$q=mysqli_query($link,"
SELECT *
FROM staff_tasks
WHERE staff_id='$staff_id'
ORDER BY deadline ASC
");

while($row=mysqli_fetch_assoc($q))
{

?>

                            <tr>

                                <td><?php echo $row['task_title']; ?></td>

                                <td><?php echo $row['description']; ?></td>

                                <td><?php echo $row['deadline']; ?></td>

                                <td>

                                    <?php


if($row['status']=="Completed")
{
echo "<span class='badge rounded-pill bg-success px-3 py-2'>
<i class='fa fa-check-circle'></i> Completed
</span>";
}
else
{
echo "<span class='badge rounded-pill bg-warning text-dark px-3 py-2'>
<i class='fa fa-clock'></i> Pending
</span>";
}

?>

                                </td>

                                <td>

                                    <?php if($row['status']=="Pending"){ ?>

                                    <a href="?complete=<?php echo $row['id']; ?>" class="btn btn-success btn-Sm">

                                        Mark Complete

                                    </a>

                                    <?php } else { ?>

                                    <span class="text-success">Done</span>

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