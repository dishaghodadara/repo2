<?php

include('../config.php');
include('link.php');
include('SttafHeader.php');

$staff_id = $_SESSION['id'];



$staff_id = $_SESSION['id'];
$currentMonth = date("F Y");

/* CURRENT */
$current = mysqli_fetch_assoc(mysqli_query($link,"
SELECT total_salary 
FROM staff_salary
WHERE staff_id='$staff_id' AND month='$currentMonth'
"));
$currentSalary = $current['total_salary'] ?? 0;

/* LAST PAID */
$lastPaid = mysqli_fetch_assoc(mysqli_query($link,"
SELECT month, total_salary 
FROM staff_salary 
WHERE staff_id='$staff_id' AND total_salary > 0 
ORDER BY id DESC LIMIT 1
"));

/* TOTAL */
$total = mysqli_fetch_assoc(mysqli_query($link,"
SELECT SUM(total_salary) as total 
FROM staff_salary
WHERE staff_id='$staff_id'
"));
$totalSalary = $total['total'] ?? 0;

/* AVERAGE */
$avg = mysqli_fetch_assoc(mysqli_query($link,"
SELECT AVG(total_salary) as avg_salary 
FROM staff_salary 
WHERE staff_id='$staff_id'
"));
$avgSalary = round($avg['avg_salary']);
?>

<style>
body {
    background: #f1f5f9;
}

/* CARD */
.salary-card {
    background: #fff;
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: 0.3s;
}
.salary-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

/* TEXT */
.title {
    font-size: 14px;
    color: #888;
}
.amount {
    font-size: 30px;
    font-weight: bold;
    margin: 8px 0;
}
.row.equal-height {
    display: flex;
    flex-wrap: wrap;
}

.row.equal-height > div {
    display: flex;
}

.salary-card {
    width: 100%;
    height: 200px; /* same height for all */
    display: flex;
    flex-direction: column;
    justify-content: center;
}
/* COLORS */
.green { color: #16a34a; }
.blue { color: #2563eb; }
.orange { color: #ea580c; }

/* BADGE */
.badge-custom {
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
}
.paid {
    background: #dcfce7;
    color: #16a34a;
}
.pending {
    background: #fef3c7;
    color: #d97706;
}

/* ALERT */
.alert-box {
    background: #fff7ed;
    color: #ea580c;
    padding: 14px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 25px;
}

/* TABLE */
.table-box {
    background: #fff;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}
.table th {
    background: #f8fafc;
}
.table tbody tr:hover {
    background: #f9fafb;
}
</style>

<div class="content-page">
<div class="container-fluid">

<h4 style="font-weight:600; margin-bottom:20px;"> Salary Dashboard</h4>

<!-- ALERT -->
<?php if($currentSalary == 0): ?>
<div class="alert-box">
    ⏳ Salary for this month is not processed yet
</div>
<?php endif; ?>

<div class="row mb-4 equal-height">

<!-- CURRENT -->
<div class="col-lg-3">
    <div class="salary-card">
        <div class="title"> Current Salary</div>
        <div class="amount green">₹ <?php echo $currentSalary; ?></div>
        <small><?php echo $currentMonth; ?></small><br><br>

        <?php if($currentSalary > 0): ?>
            <span class="badge-custom paid">Paid</span>
        <?php else: ?>
            <span class="badge-custom pending">Pending</span>
        <?php endif; ?>
    </div>
</div>

<!-- LAST -->
<div class="col-lg-3">
    <div class="salary-card">
        <div class="title"> Last Paid</div>
        <div class="amount">
            <?php echo $lastPaid['month'] ?? "N/A"; ?>
        </div>
        <small class="green">₹ <?php echo $lastPaid['total_salary'] ?? 0; ?></small>
    </div>
</div>

<!-- AVERAGE -->
<div class="col-lg-3">
    <div class="salary-card">
        <div class="title"> Average Salary</div>
        <div class="amount blue">₹ <?php echo $avgSalary; ?></div>
        <small>Per Month</small>
    </div>
</div>

<!-- TOTAL -->
<div class="col-lg-3">
    <div class="salary-card">
        <div class="title"> Total Earned</div>
        <div class="amount orange">₹ <?php echo $totalSalary; ?></div>
        <small>Overall</small>
    </div>
</div>

</div>

<!-- HISTORY -->
<div class="table-box">
    <h5 style="font-weight:600; margin-bottom:15px;">📅 Salary History</h5>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Month</th>
                <th>Salary</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $i = 1;
        $history = mysqli_query($link,"SELECT * FROM staff_salary WHERE staff_id='$staff_id' ORDER BY id DESC");

        while($row = mysqli_fetch_assoc($history)){
        ?>

        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $row['month']; ?></td>
            <td class="green" style="font-weight:600;">₹ <?php echo $row['total_salary']; ?></td>
            <td>
                <?php if($row['total_salary'] > 0): ?>
                    <span class="badge-custom paid">Paid</span>
                <?php else: ?>
                    <span class="badge-custom pending">Pending</span>
                <?php endif; ?>
            </td>
        </tr>

        <?php } ?>

        </tbody>
    </table>
</div>

</div>
</div>


<?php
include('footer.php');
include('script.php');
?>