<?php


//$dataPoints = array(); // Initialize as an array

// Query to get orders for the last 7 days
// $order_volume_query = mysqli_query($link, "
//     SELECT 
//         UNIX_TIMESTAMP(DATE(order_date)) * 1000 as timestamp, 
//         COUNT(id) as total_orders 
//     FROM orders 
//     WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
//     GROUP BY DATE(order_date) 
//     ORDER BY order_date ASC
// ");

// if ($order_volume_query && mysqli_num_rows($order_volume_query) > 0) {
//     while($row = mysqli_fetch_assoc($order_volume_query)) {
//         // CanvasJS needs 'x' for value and 'y' for data
//         // We use (float) to ensure numbers are passed correctly
//         $dataPoints[] = array(
//             "x" => (float)$row['timestamp'], 
//             "y" => (int)$row['total_orders']
//         );
//     }
// } else {
//     // Fallback if no data exists
//     $dataPoints[] = array("x" => (float)(time() * 1000), "y" => 0);
// }
?>
<!-- <!DOCTYPE HTML>
<html>
<head>
<script> -->
<!-- window.onload = function () {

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
} -->
<!-- </script>
</head>
<body>
    <div id="chartContainer" style="height: 370px; width: 100%;"></div>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>
</html> -->
<?php
include('config.php');

$dataPoints = array();

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

/**
 * 1. LOWER(status) ensures 'Pending' and 'pending' are treated the same.
 * 2. WHERE status IS NOT NULL filters out empty/null rows.
 * 3. WHERE status != '' filters out empty strings.
 */
$query = "SELECT bill_status as clean_status, COUNT(*) as bill_count 
          FROM tblbill 
         
          GROUP BY bill_status";

$result = mysqli_query($link, $query);

if($result) {
    while($row = mysqli_fetch_assoc($result)){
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
?>

<!DOCTYPE HTML>
<html>
<head>  
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script>
    window.onload = function () {
        var chart = new CanvasJS.Chart("chartContainer", {
            animationEnabled: true,
            theme: "light2",
            title:{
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
    }
    </script>
</head>
<body>
    <div id="chartContainer" style="height: 370px; width: 100%;"></div>
</body>
</html>