
<?php include('sidebar.php') ?>
<?php


// 2. FETCH DYNAMIC STATS
$total_products = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as count FROM product"))['count'] ?? 0;
$stock_value = mysqli_fetch_assoc(mysqli_query($link, "SELECT SUM(price * quantity) as value FROM product"))['value'] ?? 0;
$low_stock = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as count FROM product WHERE quantity < 10"))['count'] ?? 0;
$total_staff = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as count FROM tblstaff"))['count'] ?? 0;
$pending_task = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as count FROM staff_tasks WHERE status='Pending'"))['count'] ?? 0;

// 3. FINANCIAL CALCULATIONS (For Donut Chart)
$bill_stats = mysqli_query($link, "
    SELECT 
        SUM(b.total_amount) as total_revenue,
        SUM(b.qty * p.price) as total_cost 
    FROM tblbill b
    JOIN product p ON b.prod_name = p.productname
");
$stats = mysqli_fetch_assoc($bill_stats);
$rev = (float)($stats['total_revenue'] ?? 0);
$cost = (float)($stats['total_cost'] ?? 0);
$profit = $rev - $cost;

$profit_percent = ($rev > 0) ? ($profit / $rev) * 100 : 0;
$cost_percent = ($rev > 0) ? ($cost / $rev) * 100 : 0;
$dataPoints = array(); // Initialize as an array

// Query to get orders for the last 7 days
$order_volume_query = mysqli_query($link, "
    SELECT 
        UNIX_TIMESTAMP(DATE(order_date)) * 1000 as timestamp, 
        COUNT(id) as total_orders 
    FROM orders 
    WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(order_date) 
    ORDER BY order_date ASC
");

if ($order_volume_query && mysqli_num_rows($order_volume_query) > 0) {
    while($row = mysqli_fetch_assoc($order_volume_query)) {
        // CanvasJS needs 'x' for value and 'y' for data
        // We use (float) to ensure numbers are passed correctly
        $dataPoints[] = array(
            "x" => (float)$row['timestamp'], 
            "y" => (int)$row['total_orders']
        );
    }
} else {
    // Fallback if no data exists
    $dataPoints[] = array("x" => (float)(time() * 1000), "y" => 0);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard | Electro Inventory</title>

    <link rel="stylesheet" href="assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="assets/css/backend.css?v=1.0.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --electro-orange: #ff7b00;
        }

        .iq-card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            border: none;
        }

        .iq-card:hover {
            transform: translateY(-5px);
        }

        .stats-icon {
            font-size: 1.8rem;
            padding: 15px;
            border-radius: 12px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-orange {
            color: var(--electro-orange) !important;
        }

        .bg-orange-light {
            background-color: #fff4e5;
        }
    </style>
</head>

<body class="color-light">
    <div class="wrapper">


        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 mb-4">
                        <div class="iq-card p-4 bg-white" style="border-left: 5px solid var(--electro-orange);">
                            <h2 class="fw-bold">Administrator Control Center</h2>
                            <p class="text-muted mb-0">Overview for <?php echo date('l, d M Y'); ?></p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <a href="product_list.php" class="text-decoration-none text-dark">
                            <div class="iq-card bg-white p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-light text-primary mr-3"><i class="fas fa-boxes"></i></div>
                                    <div><small class="text-muted">TOTAL PRODUCTS</small>
                                        <h3 class="mb-0 fw-bold"><?php echo $total_products; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <div class="iq-card bg-white p-4">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-light text-success mr-3"><i class="fas fa-wallet"></i></div>
                                <div><small class="text-muted">STOCK VALUE</small>
                                    <h3 class="mb-0 fw-bold">₹<?php echo number_format($stock_value, 2); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <a href="product_list.php?filter=low" class="text-decoration-none text-dark">
                            <div class="iq-card bg-white p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-light text-danger mr-3"><i class="fas fa-exclamation-triangle"></i></div>
                                    <div><small class="text-muted">LOW STOCK</small>
                                        <h3 class="mb-0 fw-bold"><?php echo $low_stock; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="staff_list.php" class="text-decoration-none text-dark">
                            <div class="iq-card bg-white p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-light text-info mr-3"><i class="fas fa-users"></i></div>
                                    <div><small class="text-muted">STAFF MEMBERS</small>
                                        <h3 class="mb-0 fw-bold"><?php echo $total_staff; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    


                  <div class="col-lg-6">
                        <div class="iq-card p-4 text-center">
                            <h4 class="mb-4">Profit Margin Analysis</h4>
                            <div id="profit-donut-chart"></div>
                            <div class="mt-3">
                                <span class="badge badge-success">Profit: <?= round($profit_percent, 1) ?>%</span>
                                <span class="badge badge-warning">Cost: <?= round($cost_percent, 1) ?>%</span>
                            </div>
                        </div>
                        <br>
                        <a href="staff_task.php" class="text-decoration-none text-dark">
                            <div class="iq-card bg-white p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-light text-info mr-3"><i class="fas fa-users"></i></div>
                                   <div><small class="text-muted"><h4>Assigned Task</h4></small>
                                    <p class="mb-0 fw-bold text-danger">Pending Task<?php echo $pending_task; ?></p>
                                </div>
                                </div>
                            </div>
                        </a>
                    
                    </div>

                    <div class="col-lg-6">
                        <div class="iq-card p-4">
                             <h4 class="mb-4 text-orange">📈 Daily Order Volume</h4>
                            <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                        </div>
                    </div>

                   


                </div>

                <div class="col-lg-12 mt-4">
                    <div class="iq-card bg-white">
                        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                            <h4 class="card-title text-orange mb-0">📦 Today's Order Processing</h4>
                            <a href="order_list.php" class="btn btn-sm btn-outline-primary">View All Orders</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer Name</th>
                                        <th>Product</th>
                                        <th>Status</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $today = date('Y-m-d');
                                    $order_res = mysqli_query($link, "SELECT * FROM orders WHERE DATE(order_date) = '$today' ORDER BY id DESC");
                                    if (mysqli_num_rows($order_res) > 0) {
                                        while ($row = mysqli_fetch_assoc($order_res)) {
                                            $status_badge = ($row['order_status'] == 'Pending') ? 'bg-orange-light text-orange' : 'bg-success-light text-success';
                                            echo "<tr>
                                                        <td><strong>#{$row['id']}</strong></td>
                                                        <td><div class='fw-bold'>{$row['customer_name']}</div><small class='text-muted'>{$row['contact']}</small></td>
                                                        <td><span class='badge badge-primary'>{$row['product_name']}</span></td>
                                                        <td><span class='badge {$status_badge}' style='padding: 6px 12px; border-radius: 20px;'>{$row['order_status']}</span></td>
                                                        <td class='text-right'>
                                                            <form method='POST' action='update_order_status.php' style='display:inline;'>
                                                                <input type='hidden' name='order_id' value='{$row['id']}'>
                                                                <button type='submit' name='mark_ready' class='btn btn-sm btn-success px-3'>Mark as Ready</button>
                                                            </form>
                                                        </td>
                                                      </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center p-5 text-muted'>No orders received today.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="assets/js/backend-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="assets/js/app.js"></script>
     <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

    <script>
        // 1. Low Stock Alert
        var lowStockCount = <?php echo $low_stock; ?>;
        if (lowStockCount > 0) {
            setTimeout(function() {
                if (confirm("NOTICE: There are " + lowStockCount + " items with low stock. Update inventory?")) {
                    window.location.href = "restock_manager.php";
                }
            }, 2000);
        }

     window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
    animationEnabled: true,
    theme: "light2", // Added a theme for better looks
    title:{
        text: "Daily Order Volume"
    },
    axisX: {
        title: "Date",
        valueFormatString: "DD MMM" // Shows '18 Mar'
    },
    axisY: {
        title: "Number of Orders",
        includeZero: true
    },
    data: [{
        type: "spline", // Smooth line
        markerSize: 10,
        xValueType: "dateTime",
        dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
    }]
});

chart.render();
}

    </script>



</body>

</html>