<?php

include('../config.php');
include('link.php');
include('SttafHeader.php');

/* get first staff id */
if (isset($_SESSION['id'])) {
    $staff_id = $_SESSION['id'];
}

/* submit activity */

if (isset($_POST['submit'])) {

    $type = $_POST['activity_type'];
    $module = $_POST['module'];
    $work = $_POST['work'];
    $time = $_POST['time_spent'];
    $date = date("Y-m-d");

    mysqli_query($link, "
INSERT INTO staff_activity
(staff_id,activity_date,activity_type,module_name,work_done,time_spent)
VALUES
('$staff_id','$date','$type','$module','$work','$time')
");

    echo "<script>alert('Activity Submitted Successfully');</script>";
}

/* fetch staff activities */

$q = mysqli_query($link, "
SELECT * FROM staff_activity
WHERE staff_id='$staff_id'
ORDER BY activity_date DESC
");
?>

<div class="content-page">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12 mb-4">
                <h4 class="mb-3">Returns List</h4>
                <p>Staff can view return requests, process refunds, and track returned items.</p>
            </div>

            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                    <table class="data-table table table-bordered table-striped mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data text-center">
                                <th>Date</th>
                                <th>Reference No</th>
                                <th>Order Id</th>
                                <th>Customer</th>
                                <th>Grand Total</th>
                                <th>Refund Status</th>
                                <!-- <th>Action</th> -->
                            </tr>
                        </thead>
                        <tbody class="ligth-body text-center">
                            <?php
                            $sql = "SELECT * FROM returns ORDER BY return_date DESC";
                            $result = mysqli_query($link, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $refund_status = isset($row['refund_status']) ? $row['refund_status'] : 'Pending';
                            ?>
                                    <tr>
                                        <td><?php echo date("d M Y", strtotime($row['return_date'])); ?></td>
                                        <td><?php echo $row['reference_no']; ?></td>
                                        <td><?php echo $row['order_id']; ?></td>
                                        <td><?php echo $row['customer']; ?></td>
                                        <td><?php echo number_format($row['total'], 2); ?></td>
                                        <td>
                                            <?php
                                            if ($refund_status == 'Completed') {
                                                echo '<span class="badge bg-success">Completed</span>';
                                            } else {
                                                echo '<span class="badge bg-warning">Pending</span>';
                                            }
                                            ?>
                                        </td>
                                        <!-- <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                               
                                                <a class="badge bg-info text-white mx-2"
                                                    href="view_return.php?id=<?php echo $row['id']; ?>">
                                                    <i class="ri-eye-line"></i> View
                                                </a>

                                                
                                                <?php if ($refund_status != 'Completed') { ?>
                                                    <a class="badge bg-success text-white mx-2"
                                                        href="return_list.php?refund_id=<?php echo $row['id']; ?>"
                                                        onclick="return confirm('Are you sure you want to process this refund?');">
                                                        <i class="ri-money-dollar-box-line"></i> Refund
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        </td> -->
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No Returns Found</td></tr>";
                            }
                            ?>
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