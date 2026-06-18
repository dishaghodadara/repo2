<?php
// Include your existing connection
include('config.php'); 

if (isset($_POST['mark_ready'])) {
    $order_id = mysqli_real_escape_string($link, $_POST['order_id']);

    // 1. Update the order status in the 'major_project' database
    $update_sql = "UPDATE orders SET order_status = 'Ready to Ship' WHERE id = '$order_id'";
    
    if (mysqli_query($link, $update_sql)) {
        
        // 2. Log this into 'activity_log' (Point 2 on your sketch)
        $action_text = "Packed Order #" . $order_id;
        $log_sql = "INSERT INTO activity_log (action_done) VALUES ('$action_text')";
        mysqli_query($link, $log_sql);

        // 3. Redirect back to dashboard to see the updated list
        header("Location: dashboard.php?msg=success");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($link);
    }
}
?>