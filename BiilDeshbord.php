<?php
include('../config.php');
include('BillHeader.php') ?>

<?php



// Fetch Statistics
// $total_revenue_query = mysqli_query($link, "SELECT SUM(final_amount) as total FROM orders");
// $total_revenue = mysqli_fetch_assoc($total_revenue_query)['total'] ?? 0;

$return_query = mysqli_query($link, "SELECT COUNT(id) as total FROM returns");
$return = mysqli_fetch_assoc($return_query)['total'] ?? 0;

$order_count_query = mysqli_query($link, "SELECT COUNT(id) as total FROM orders");
$order_count = mysqli_fetch_assoc($order_count_query)['total'] ?? 0;

// $avg_bill_query = mysqli_query($link, "SELECT AVG(final_amount) as total FROM orders");
// $avg_bill = mysqli_fetch_assoc($avg_bill_query)['total'] ?? 0;
$pending_bill_query = mysqli_query($link, "SELECT COUNT(bill_id) as total FROM tblbill where bill_status='Pending'");
$pending_bill = mysqli_fetch_assoc($pending_bill_query)['total'] ?? 0;

// Fetch Recent Orders for the table
$today = date('Y-m-d');
$recent_orders = mysqli_query($link, "SELECT * FROM tblbill WHERE DATE(created_at) = '$today' ORDER BY bill_id DESC");

$dataPoints = array();

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}


// --- 1. PREPARE DATA FOR CHART 1 (Billing Status) ---
$statusDataPoints = array();
$query = "SELECT bill_status as clean_status, COUNT(*) as bill_count 
          FROM tblbill 
         
          GROUP BY bill_status";

$result = mysqli_query($link, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // ucfirst() makes the first letter uppercase for a cleaner look (e.g., 'Pending')
        $displayStatus = ucfirst($row['clean_status']);

        $dataPoints[] = array(
            "label" => $displayStatus,
            "y" => (int)$row['bill_count']
        );
    }
} else {
    echo "Query Error: " . mysqli_error($link);
}

// --- 2. PREPARE DATA FOR CHART 2 (Daily Order Volume) ---
$orderDataPoints = array();
$query2 = "SELECT UNIX_TIMESTAMP(DATE(order_date)) * 1000 as timestamp, 
                  COUNT(id) as total_orders 
           FROM orders 
           WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
           GROUP BY DATE(order_date) 
           ORDER BY order_date ASC";

$result2 = mysqli_query($link, $query2);
if ($result2 && mysqli_num_rows($result2) > 0) {
    while ($row = mysqli_fetch_assoc($result2)) {
        $orderDataPoints[] = array(
            "x" => (float)$row['timestamp'],
            "y" => (int)$row['total_orders']
        );
    }
} else {
    // Fallback if no orders in last 7 days
    $orderDataPoints[] = array("x" => (float)(time() * 1000), "y" => 0);
}
?>


<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>


<style>
    .bg-primary {
        background-color: #ff7b00 !important;
    }

    /* Brand Orange */
    .text-primary {
        color: #ff7b00 !important;
    }

    .text-orange {
        color: #ff7b00;
    }

    .fw-bold {
        font-weight: 700;
    }

    .card {
        transition: transform 0.3s ease;
        border-radius: 15px;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .bg-soft-primary i {
        color: #007bff;
    }

    .bg-soft-warning i {
        color: #ff7b00;
    }

    .bg-soft-success i {
        color: #28a745;
    }
</style>

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="card card-block card-stretch card-height shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="rounded p-3 bg-soft-primary text-primary mr-3" style="background:#e7f3ff;">
                                <i class="ri-money-dollar-circle-line ri-2x"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-muted">Total Return Items</p>
                                <h4 class="mb-0 fw-bold"><?= number_format($return) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-block card-stretch card-height shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="rounded p-3 bg-soft-warning text-warning mr-3" style="background:#fff9f4;">
                                <i class="ri-shopping-basket-line ri-2x"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-muted">Total Orders</p>
                                <h4 class="mb-0 fw-bold"><?= $order_count ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-block card-stretch card-height shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="rounded p-3 bg-soft-success text-success mr-3" style="background:#e6fffa;">
                                <i class="ri-funds-line ri-2x"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-muted">Pending Bills</p>
                                <h4 class="mb-0 fw-bold"><?= $pending_bill ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="iq-card p-4">
                    <h4 class="mb-4 text-orange">Bill Status</h4>
                    <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="iq-card p-4">
                    <h4 class="mb-4 text-orange">Daily Orders</h4>
                    <div id="orderVolumeChartContainer" style="height: 370px; width: 100%;"></div>
                </div>
            </div>


        </div>


        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Recent Transactions</h4>
                        <a href="View_Bill.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="text-uppercase small font-weight-bold">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Contact Number</th>
                                        <th>Address</th>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Pay Method</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($recent_orders)): ?>
                                        <tr>
                                            <td><?= $row['fullname'] ?></td>
                                            <td><?= $row['mobile'] ?></td>
                                            <td><?= $row['address'] ?></td>
                                            <td><?= $row['prod_name'] ?></td>
                                            <td><?= $row['qty'] ?></td>
                                            <td><?= $row['payment_method'] ?></td>
                                            <td class="text-orange fw-bold">&#8377; <?= number_format($row['total_amount'], 2) ?></td>
                                            <td><?= $row['bill_status'] ?></td>
                                            <td><?= date('d M, Y', strtotime($row['created_at']))  ?> </td>
                                            <td>
                                                <a class="btn btn-sm btn-info mr-2 d-inline-flex align-items-center"
                                                    href="Bill_detail.php?id=<?= $row['bill_id'] ?>" title="View Bill">
                                                    <i class="ri-eye-line mr-1"></i>
                                                </a>
                                                <a href="download_invoice.php?id=<?= $row['bill_id'] ?>" class="btn btn-sm btn-light">
                                                    <i class="ri-download-2-line"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    window.onload = function() {
        // Check if variables have data in console (F12)
        console.log("Status Data:", <?php echo json_encode($statusDataPoints); ?>);
        console.log("Order Data:", <?php echo json_encode($orderDataPoints); ?>);

        // --- CHART 1: Billing Status (Pie) ---
        var chart = new CanvasJS.Chart("chartContainer", {
            animationEnabled: true,
            theme: "light2",
            title: {
                text: "Billing Status Overview"
            },
            data: [{
                type: "pie", // Using Pie for a classic look
                indexLabel: "{label}: {y} bills",
                showInLegend: true,
                legendText: "{label}",
                dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();

        // --- CHART 2: Daily Order Volume (Spline) ---
        var chart2 = new CanvasJS.Chart("orderVolumeChartContainer", {
            animationEnabled: true,
            theme: "light2",
            title: {
                text: "Daily Order Volume"
            },
            axisX: {
                title: "Date",
                valueFormatString: "DD MMM",
                labelAngle: -45
            },
            axisY: {
                title: "Number of Orders",
                includeZero: true
            },
            data: [{
                type: "spline",
                markerSize: 10,
                xValueType: "dateTime",
                dataPoints: <?php echo json_encode($orderDataPoints, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart2.render();
    }
</script>

<?php include('BillFooter.php') ?>
<?php include('../script.php') ?>
<?php include('../link.php') ?>