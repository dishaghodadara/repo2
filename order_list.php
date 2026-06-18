<?php
include('../config.php');

// 1. Security Check


// 2. Fetch all orders including the product name
$order_query = "SELECT * FROM orders ORDER BY id DESC";
$order_result = mysqli_query($link, $order_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Order Management | Electro Inventory</title>
    <?php include('link.php'); ?>
    <link rel="stylesheet" href="assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="assets/css/backend.css?v=1.0.0">
</head>

<body class="color-light">
    <div class="wrapper">
        <?php include('SttafHeader.php'); ?>

        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="container card shadow-sm" style="border-radius: 15px;">
                            <div class="card-header d-flex justify-content-between align-items-center bg-white p-4">
                                <h4 class="card-title text-orange fw-bold">Order History</h4>

                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light text-uppercase">
                                            <tr>
                                                <th>ID</th>
                                                <th>Customer</th>
                                                <th>Product Purchased</th>
                                                <th>Contact</th>
                                                <th>Address</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (mysqli_num_rows($order_result) > 0) {
                                                while ($row = mysqli_fetch_assoc($order_result)) {
                                                    $date = date('d M, Y', strtotime($row['order_date']));

                                                    // Logic for status badges
                                                    $status = $row['order_status'];
                                                    if ($status == 'Pending') {
                                                        $status_badge = 'bg-orange-light text-orange';
                                                    } else if ($status == 'Ready' || $status == 'Completed') {
                                                        $status_badge = 'bg-success-light text-success';
                                                    } else {
                                                        $status_badge = 'bg-primary-light text-primary';
                                                    }
                                            ?>

                                                    <tr>
                                                        <td><?php echo $row['id']; ?></td>
                                                        <td class="fw-bold text-dark"><?php echo $row['customer_name']; ?></td>
                                                        <td><span><?php echo $row['product_name']; ?></span></td>
                                                        <td><?php echo $row['contact']; ?></td>
                                                        <td><small class="text-muted"><?php echo $row['address']; ?></small></td>
                                                        <td class="text-success fw-bold">₹<?php echo number_format($row['final_amount'], 2); ?></td>
                                                        <td><?php echo $date; ?></td>
                                                        <td>
                                                            <span class="badge <?php echo $status_badge; ?>" style="padding: 6px 12px; border-radius: 20px;">
                                                                <?php echo $status; ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php if ($status == 'Pending'): ?>
                                                                <form method="POST" action="update_order_status.php" style="display:inline;">
                                                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                                                    <button type="submit" name="mark_ready" class="btn btn-sm btn-success px-3 shadow-sm" title="Mark as Ready">
                                                                        <i class="ri-check-line"></i> 
                                                                    </button>
                                                                </form>
                                                            <?php else: ?>
                                                                <span class="text-success small"><i class="ri-checkbox-circle-fill"></i> Processed</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>

                                            <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='9' class='text-center p-5 text-muted'>No orders found.</td></tr>";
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
    </div>

</body>

</html>

<?php include('footer.php');
include('script.php');
?>