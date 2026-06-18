<?php
include('../config.php');
include('link.php'); ?>
<?php
include('SttafHeader.php');
?>
<?php

/* ---------- COUNTS ---------- */

$total_staff = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM tblstaff"))['total'];

$total_activity = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM staff_activity"))['total'];

$seen = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM staff_activity WHERE is_read=1"))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM staff_activity WHERE is_read=0"))['total'];


/* ---------- FILTER ---------- */

$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type == "staff") {
    $query = mysqli_query($link, "SELECT * FROM tblstaff");
} elseif ($type == "activity") {
    $query = mysqli_query($link, "
SELECT sa.*, s.S_name
FROM staff_activity sa
JOIN tblstaff s ON s.id = sa.staff_id
");
} elseif ($type == "seen") {
    $query = mysqli_query($link, "
SELECT sa.*, s.S_name
FROM staff_activity sa
JOIN tblstaff s ON s.id = sa.staff_id
WHERE sa.is_read=1
");
} elseif ($type == "pending") {
    $query = mysqli_query($link, "
SELECT sa.*, s.S_name
FROM staff_activity sa
JOIN tblstaff s ON s.id = sa.staff_id
WHERE sa.is_read=0
");
}


/* ---------- CHART DATA ---------- */

$chart = mysqli_query($link, "
SELECT activity_date, COUNT(*) as total 
FROM staff_activity
GROUP BY activity_date
ORDER BY activity_date ASC
");

$dates = [];
$counts = [];

while ($row = mysqli_fetch_assoc($chart)) {
    $dates[] = $row['activity_date'];
    $counts[] = $row['total'];
}

?>

<div class="content-page">
    <div class="container-fluid">

        <h3 class="mb-4">Staff Productivity Dashboard</h3>

        <div class="row justify-content-center">

            <div class="col-md-3">
                <a href="?type=activity" style="text-decoration:none;">
                    <div class="card shadow text-center p-3">
                        <div class="card-body">
                            <h5 class="text-info">Total Activities</h5>
                            <h2 class="text-primary"><?php echo $total_activity; ?></h2>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="?type=seen" style="text-decoration:none;">
                    <div class="card shadow text-center p-3">
                        <div class="card-body">
                            <h5 class="text-info">Admin Seen</h5>
                            <h2 class="text-success"><?php echo $seen; ?></h2>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="?type=pending" style="text-decoration:none;">
                    <div class="card shadow text-center p-3">
                        <div class="card-body">
                            <h5 class="text-info">Pending Review</h5>
                            <h2 class="text-danger"><?php echo $pending; ?></h2>
                        </div>
                    </div>
                </a>
            </div>

        </div>

    </div>


    <!-- CHART -->

    <div class="card shadow mt-4">

        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Daily Staff Activity Chart</h5>
        </div>

        <div class="card-body">

            <canvas id="activityChart"></canvas>

        </div>

    </div>


    <!-- FILTER RESULT -->

    <?php if (isset($query)) { ?>

        <div class="card shadow mt-4">

            <div class="card-header bg-light">
                <h5>Details</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered text-center">

                        <thead>

                            <tr>

                                <?php if ($type == "staff") { ?>

                                    <th>Staff Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Contact</th>

                                <?php } else { ?>

                                    
                                    <th>Date</th>
                                    <th>Activity</th>
                                    <th>Module</th>
                                    <th>Status</th>

                                <?php } ?>

                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $id = $_SESSION['id'];
                            $result = mysqli_query($link, "SELECT * FROM staff_activity where staff_id='$id'");
                            
                            while ( $row = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <?php if ($type == "staff") { ?>

                                        <td><?php echo $row['S_name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['role']; ?></td>
                                        <td><?php echo $row['contactNo']; ?></td>

                                    <?php } else { ?>

                                        <td><?php echo $row['activity_date']; ?></td>
                                        <td><?php echo $row['activity_type']; ?></td>
                                        <td><?php echo $row['module_name']; ?></td>

                                        <td>

                                            <?php
                                            if ($row['is_read'] == 1) {
                                                echo "<span class='badge rounded-pill bg-success px-3 py-2'>
<i class='ri-check-line'></i> Seen
</span>";
                                            } else {
                                                echo "<span class='badge rounded-pill bg-warning text-dark px-3 py-2'>
<i class='ri-time-line'></i> Pending
</span>";
                                            }
                                            ?>

                                        </td>

                                    <?php } ?>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    <?php } ?>

</div>
</div>


<?php include('footer.php'); ?>
<?php include('script.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    var ctx = document.getElementById('activityChart').getContext('2d');

    new Chart(ctx, {

        type: 'line',

        data: {

            labels: <?php echo json_encode($dates); ?>,

            datasets: [{

                label: 'Activities',

                data: <?php echo json_encode($counts); ?>,

                borderWidth: 3,

                fill: false

            }]

        }

    });
</script>