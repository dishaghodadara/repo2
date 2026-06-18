<?php
include('config.php');
include('link.php');
include('sidebar.php');

$today = date("Y-m-d");

/* FETCH ATTENDANCE */

$q = mysqli_query($link,"
SELECT s.S_name, s.role,
IFNULL(a.attendance_date,'$today') as attendance_date,
IFNULL(a.status,'Absent') as status
FROM tblstaff s
LEFT JOIN staff_attendance a 
ON s.id = a.staff_id 
AND a.attendance_date='$today'
ORDER BY s.S_name ASC
");

?>

<div class="content-page">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">

                <div class="card shadow-sm">
                    <div class="card-header ">
                        <h4 class="mb-0">Staff Attendance</h4>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover table-striped text-center">

                                <thead class="bg-light">
                                    <tr>
                                        <th>Staff Name</th>
                                        <th>Role</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php while ($row = mysqli_fetch_assoc($q)) { ?>

                                        <tr>

                                            <td><strong><?php echo $row['S_name']; ?></strong></td>

                                            <td><?php echo $row['role']; ?></td>

                                            <td><?php echo date("d M Y", strtotime($row['attendance_date'])); ?></td>

                                            <td>

                                                <?php
                                                if ($row['status'] == "Present") {
                                                    echo '<span class="badge bg-success px-3 py-2">Present</span>';
                                                } elseif ($row['status'] == "Leave") {
                                                    echo '<span class="badge bg-warning text-dark px-3 py-2">Leave</span>';
                                                } else {
                                                    echo '<span class="badge bg-danger px-3 py-2">Absent</span>';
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

    </div>
</div>

<?php
include('footer.php');
include('script.php');
?>