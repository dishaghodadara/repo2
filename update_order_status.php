<?php
include('config.php');

if (isset($_POST['mark_ready'])) {
    $order_id = $_POST['order_id'];

    // 1. Update the status in the orders table
    $sql1 = "UPDATE orders SET order_status = 'Ready' WHERE id = '$order_id'";
    $link->query($sql1);

    // 2. Log the activity in the activity_log table
    $action = "Packed Order #" . $order_id;
    $sql2 = "INSERT INTO activity_log (action_done) VALUES ('$action')";
    $link->query($sql2);

    header("Location: order_list.php"); // Send them back to the dashboard
    exit();
}
?>