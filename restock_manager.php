#update_stock_logic                                                                                                                                             <?php

include('config.php'); // Database connection

// 1. Check if the "Add" button was clicked
if (isset($_POST['quick_add'])) {
    
    // 2. Sanitize inputs to prevent SQL Injection
    $id = mysqli_real_escape_string($link, $_POST['product_id']);
    $add_qty = (int)$_POST['added_qty']; // Ensure it's a number

    // 3. Update Query: This adds the new quantity to the current stock
    // SQL Logic: SET quantity = quantity + 50 (for example)
    $update_sql = "UPDATE product SET quantity = quantity + $add_qty WHERE id = '$id'";

    if (mysqli_query($link, $update_sql)) {
        
        // 4. Record the restock in your activity log
        $log_msg = "Stock increased by $add_qty for Product ID #$id";
        mysqli_query($link, "INSERT INTO activity_log (action_done) VALUES ('$log_msg')");
        
        // 5. Redirect back to the filtered list with a success message
        header("Location: product_list.php?filter=low&msg=restocked");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($link);
    }
} else {
    // Redirect if someone tries to access this page directly without clicking a button
    header("Location: product_list.php");
    exit();
}
?>