<?php

include('../config.php');
include('link.php');
include('SttafHeader.php');

/* get first staff id */
if(isset($_SESSION['id'])){
$staff_id = $_SESSION['id'];
}

/* submit activity */

if(isset($_POST['submit']))
{

$type = $_POST['activity_type'];
$module = $_POST['module'];
$work = $_POST['work'];
$time = $_POST['time_spent'];
$date = date("Y-m-d");

mysqli_query($link," INSERT INTO staff_activity (staff_id,activity_date,activity_type,module_name,work_done,time_spent) VALUES ('$staff_id','$date','$type','$module','$work','$time')");

echo "<script>alert('Activity Submitted Successfully');</script>";

}

/* fetch staff activities */

$q = mysqli_query($link,"
SELECT * FROM staff_activity
WHERE staff_id='$staff_id'
ORDER BY activity_date DESC
");
?>

<div class="content-page">
    <div class="container-fluid">

        <!-- ACTIVITY FORM -->

        <div class="card shadow-lg mb-4">

            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Daily Staff Activity</h4>
            </div>

            <div class="card-body">

                <form method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Activity Type</label>
                            <select name="activity_type" class="form-control">
                                <option>Inventory Update</option>
                                <option>Billing</option>
                                <option>Customer Support</option>
                                <option>Order Management</option>
                                <option>Product Update</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Module</label>
                            <select name="module" class="form-control">
                                <option>Product</option>
                                <option>Orders</option>
                                <option>Returns</option>
                                <option>Suppliers</option>
                                <option>Reports</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Work Description</label>
                            <textarea name="work" class="form-control" rows="4"
                                placeholder="Explain what work you completed today"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time Spent</label>
                            <input type="text" name="time_spent" class="form-control" placeholder="Example: 2 Hours">
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-info text-white px-4" name="submit">
                                Submit Activity
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>


        <!-- STAFF ACTIVITY HISTORY -->

        <div class="card shadow-lg">

            <div class="card-header bg-light">
                <h5 class="mb-0">My Submitted Activities</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover text-center">

                        <thead class="bg-light">

                            <tr>
                                <th>Date</th>
                                <th>Activity Type</th>
                                <th>Module</th>
                                <th>Work</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while($row=mysqli_fetch_assoc($q)){ ?>

                            <tr>

                                <td><?php echo date("d M Y",strtotime($row['activity_date'])); ?></td>

                                
                                 <td><?php echo $row['activity_type']; ?></td>

                                <td><?php echo $row['module_name']; ?></td>

                                <td><?php echo $row['work_done']; ?></td>

                                <td><?php echo $row['time_spent']; ?></td>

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
<i class='ri-time-line'></i> Unseen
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