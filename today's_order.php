<?php
include('../config.php');

?>
<?php include('SttafHeader.php')?>

<?php
// Database connection

if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

// Fetching today's orders
$sql = "SELECT id, user_id, order_status, order_date 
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
    <style>
        :root {
            --accent: #FF8C00;
            --bg: #f8f9fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-light: #636e72;
            --border: #dfe6e9;
        }

        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); display: flex; color: var(--text-main); }

        /* Sidebar Styling - Consistent across all files */
        .sidebar { width: 260px; height: 100vh; background: var(--white); border-right: 1px solid var(--border); position: fixed; padding: 25px; box-sizing: border-box; }
        .sidebar h2 { color: var(--accent); text-align: center; border-bottom: 2px solid var(--accent); padding-bottom: 15px; margin-bottom: 30px; font-size: 1.3rem; }
        
        .nav-link { 
            display: flex; align-items: center; color: var(--text-light); text-decoration: none; 
            padding: 12px 15px; border-radius: 8px; margin-bottom: 8px; font-weight: 500; transition: 0.3s; 
        }
        .nav-link:hover { background: #fff4e6; color: var(--accent); }
        .active { background: var(--accent) !important; color: white !important; box-shadow: 0 4px 12px rgba(255,140,0,0.2); }

        /* Main Content Alignment */
        .main-content { margin-left: 260px; padding: 50px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { margin-bottom: 40px; }
        .header h1 { margin: 0; font-size: 1.8rem; color: var(--text-main); }

        /* Order Table Card */
        .card { background: var(--white); padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fafafa; color: var(--accent); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #f0f0f0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f5f5f5; font-size: 0.95rem; }
        
        .status-pill { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff4e5; color: #b76e00; }
        
        .btn-ready { 
            background-color: #34a853; color: white; border: none; padding: 8px 16px; 
            border-radius: 6px; cursor: pointer; transition: 0.3s; font-weight: bold;
        }
        .btn-ready:hover { background-color: #2d8e47; transform: translateY(-1px); }
    </style>
</head>
<body>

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
                        <th>Customer ID</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            <td>User: <?php echo $row['user_id']; ?></td>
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
                            <td colspan="4" style="text-align:center; padding: 60px; color: var(--text-light);">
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


<?php include('script.php')?>
<?php include('link.php')?>