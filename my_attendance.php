<?php
include('../config.php');
include('link.php');
include('SttafHeader.php');

/* Example staff id */
if (isset($_SESSION['id'])) {
    $staff_id = $_SESSION['id'];
}



?>

<div class="content-page">
    <div class="container-fluid">

        <div class="card shadow-lg">

            <div class="card-header bg-success text-white">
                <h4 class="mb-0">My Attendance</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover text-center">

                        <thead class="bg-light">

                            <tr>

                                <th>Day</th>
                                <th>Status</th>


                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $q = mysqli_query($link, " SELECT * FROM staff_attendance WHERE staff_id='$staff_id' ORDER BY attendance_date ASC");

                            while ($row = mysqli_fetch_assoc($q)) {

                            ?>

                                <tr>

                                    <td><?php echo $row['attendance_date']; ?></td>





                                    <td>

                                        <?php


                                        if ($row['status'] == "Present") {
                                            echo "<span class='badge rounded-pill bg-success px-3 py-2'>
<i class='fa fa-check-circle'></i> Present
</span>";
                                        } else {
                                            echo "<span class='badge rounded-pill bg-warning text-dark px-3 py-2'>
<i class='fa fa-clock'></i> Adsent
</span>";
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