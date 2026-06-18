<?php

include('config.php');
if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

// 1. UPDATED SQL: Now fetching the actual Name and Product Name columns
$sql = "SELECT id, customer_name, product_name, order_status, order_date 
        FROM orders 
        WHERE DATE(order_date) = CURDATE() 
        ORDER BY order_date DESC";
$result = $link->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Today's Orders | Staff Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --accent: #FF8C00;
            --bg: #f8f9fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-light: #636e72;
            --border: #dfe6e9;
            --info: #00bcd4;
        }

        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); display: flex; color: var(--text-main); }

      
        /* Main Content */
        .main-content { margin-left: 260px; padding: 50px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { margin-bottom: 40px; }
        .header h1 { margin: 0; font-size: 1.8rem; color: var(--text-main); }

        /* Table Card */
        .card { background: var(--white); padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fafafa; color: var(--accent); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #f0f0f0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f5f5f5; font-size: 0.95rem; }
        
        .product-badge { background: var(--info); color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-pill { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff4e5; color: #b76e00; }
        
        .btn-ready { 
            background-color: #34a853; color: white; border: none; padding: 8px 16px; 
            border-radius: 6px; cursor: pointer; transition: 0.3s; font-weight: bold;
        }
        .btn-ready:hover { background-color: #2d8e47; transform: translateY(-1px); }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <h1>📦 Today's Order Processing</h1>
            <p style="color: var(--text-light);">Orders received on <?php echo date('d-M-Y'); ?></p>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            
                            <td><?php echo $row['customer_name']; ?></td>
                            
                            <td><span class="product-badge"><?php echo $row['product_name']; ?></span></td>
                            
                            <td>
                                <span class="status-pill status-pending">
                                    <?php echo $row['order_status']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="update_order_status.php">
                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="mark_ready" class="btn-ready">Mark as Ready</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 60px; color: var(--text-light);">
                                No orders have been placed today yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>