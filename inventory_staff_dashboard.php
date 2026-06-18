<?php
include('../config.php');

include('SttafHeader.php') ?>

<?php


$staff_id = $_SESSION['id'];   // your staff id

$q = mysqli_query($link, "
SELECT * FROM staff_tasks
WHERE staff_id='$staff_id'
AND deadline < CURDATE()
AND status='Pending'
");

while ($row = mysqli_fetch_assoc($q)) {
    echo "<div class='alert alert-danger'>
Task deadline passed: " . $row['task_title'] . " (Deadline: " . $row['deadline'] . ")
</div>";
}



// Fetch Stats from your product table
$total_res = mysqli_query($link, "SELECT COUNT(*) as total FROM product");
$total_prod = mysqli_fetch_assoc($total_res)['total'] ?? 0;

$value_res = mysqli_query($link, "SELECT SUM(cost * quantity) as total_value FROM product");
$stock_value = mysqli_fetch_assoc($value_res)['total_value'] ?? 0;

$low_stock_res = mysqli_query($link, "SELECT COUNT(*) as total FROM product WHERE quantity < 10");
$low_stock = mysqli_fetch_assoc($low_stock_res)['total'] ?? 0;

$hour = date('H');
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 17) ? "Good Afternoon" : "Good Evening");


// --- 1. PREPARE DATA FOR CHART 1 (Billing Status) ---
$inventoryDataPoints = array();
$query1 = "SELECT IFNULL(category, 'Uncategorized') as cat_name, COUNT(*) as product_count 
           FROM product 
           GROUP BY category";
$result1 = mysqli_query($link, $query1);
if ($result1) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $inventoryDataPoints[] = array(
            "label" => ucfirst($row['cat_name']),
            "y" => (int)$row['product_count']
        );
    }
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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Staff Panel | Smart Inventory</title>
    <style>
        /* :root {
            --accent: #FF8C00;
            --bg: #f8f9fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-light: #636e72;
            --border: #dfe6e9;
        } */

        /* body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); display: flex; color: var(--text-main); } */

        /* .content-page { margin-left: 260px; padding: 50px; width: calc(100% - 260px); box-sizing: border-box; } */

        /* Modern Sidebar */
        /* .sidebar {
            width: 270px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid #e0e6ed;
            position: fixed;
            padding: 30px 20px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            color: var(--primary);
            text-align: center;
            font-weight: 800;
            font-size: 1.4rem;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            color: #636e72;
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: 0.3s;
            font-weight: 500;
        }
        /* Main Area */
        /* .content-page {
            margin-left: 270px;
            padding: 40px;
            width: calc(100% - 270px);
        }  */

        /* Attractive Greeting Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #738389, #ffffff);
            padding: 40px;
            border-radius: 24px;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            
        }

        .welcome-banner h1 {
            margin: 0;
            font-size: 2.2rem;
        }

        .welcome-banner p {
            opacity: 0.8;
            margin-top: 10px;
            font-size: 1.1rem;
        }

        .banner-circle {
            position: absolute;
            right: -50px;
            top: -50px;
            width: 200px;
            height: 200px;
            background: var(--primary);
            border-radius: 50%;
            opacity: 0.2;
        }

        /* Glass Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: 0.4s;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .stat-card .icon-box {
            width: 50px;
            height: 50px;
            background: #fff4e6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--primary);
            font-size: 1.5rem;
        }

        .stat-card small {
            color: #b2bec3;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .stat-card div {
            font-size: 2.2rem;
            font-weight: 800;
            margin-top: 10px;
            color: #2d3436;
        }
    </style>
</head>


<body>

    <div class="content-page">
        <div class="container-fluid">
            <div class="welcome-banner">
                <h1><?php echo $greeting; ?>, Staff!</h1>
                <p>Ready to manage the warehouse today?</p>
                <div class="banner-circle"></div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon-box">📦</div>
                    <small>Total Products</small>
                    <div style="color: var(--primary);"><?php echo $total_prod; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon-box">💰</div>
                    <small>Stock Value</small>
                    <div>₹<?php echo number_format($stock_value, 0); ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon-box">⚠️</div>
                    <small>Low Stock</small>
                    <div style="color: #e74c3c;"><?php echo $low_stock; ?></div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                   <div class="iq-card p-4">
            <h4 class="mb-4 text-orange">Warehouse Distribution</h4>
            <div id="inventoryChartContainer" style="height: 370px; width: 100%;"></div>
        </div>
                </div>

                <div class="col-lg-6">
                    <div class="iq-card p-4">
                        <h4 class="mb-4 text-orange">Daily Orders</h4>
                        <div id="orderVolumeChartContainer" style="height: 370px; width: 100%;"></div>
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

</body>

</html>


<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    window.onload = function() {
        // --- CHART 1: Inventory Composition (Doughnut) ---
        var chart1 = new CanvasJS.Chart("inventoryChartContainer", {
            theme: "light2",
            animationEnabled: true,
            title: {
                text: "Stock by Category"
            },
            data: [{
                type: "doughnut",
                indexLabel: "{label} - {y}",
                yValueFormatString: "#,##0\" items\"",
                showInLegend: true,
                legendText: "{label}",
                dataPoints: <?php echo json_encode($inventoryDataPoints, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart1.render();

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

<?php include('script.php') ?>
<?php include('link.php') ?>