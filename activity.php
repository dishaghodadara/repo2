<?php
include('../config.php');

?>
<?php include('SttafHeader.php')?>

<?php
// 1. Connection with your database 'major_project' 

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Fetch data from your 3 columns: id, action_done, activity_time
// We filter for today's date so staff only see current shift activities
$query = "SELECT id, action_done, activity_time FROM activity_log 
          WHERE DATE(activity_time) = CURDATE() 
          ORDER BY activity_time DESC";
$result = mysqli_query($link, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log | Staff Panel</title>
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

        /* Sidebar Styling - Consistent with your Dashboard */
        .sidebar { width: 260px; height: 100vh; background: var(--white); border-right: 1px solid var(--border); position: fixed; padding: 25px; box-sizing: border-box; }
        .sidebar h2 { color: var(--accent); text-align: center; border-bottom: 2px solid var(--accent); padding-bottom: 15px; margin-bottom: 30px; font-size: 1.3rem; }
        
        .nav-link { 
            display: flex; align-items: center; color: var(--text-light); text-decoration: none; 
            padding: 12px 15px; border-radius: 8px; margin-bottom: 8px; font-weight: 500; transition: 0.3s; 
        }
        .nav-link:hover { background: #fff4e6; color: var(--accent); }
        .active { background: var(--accent) !important; color: white !important; box-shadow: 0 4px 12px rgba(255,140,0,0.2); }
        .nav-link img { width: 20px; margin-right: 10px; }

        /* Main Content Alignment */
        .main-content { margin-left: 260px; padding: 50px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { margin-bottom: 40px; }
        .header h1 { margin: 0; font-size: 1.8rem; color: var(--text-main); }

        /* Activity Table Card */
        .card { background: var(--white); padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fafafa; color: var(--accent); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #f0f0f0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f5f5f5; font-size: 0.95rem; }
        
        .time-badge { color: var(--accent); font-weight: 700; background: #fff4e6; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; }
        .action-text { color: var(--text-main); font-weight: 500; }
    </style>
</head>
<body>

   

    <div class="main-content">
        <div class="header">
            <h1>Activity Records</h1>
            <p style="color: var(--text-light);">Detailed log of your actions for today: <?php echo date('d M Y'); ?></p>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action Performed</th>
                        <th style="text-align: right;">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td style="color: var(--text-light); width: 50px;">#<?php echo $row['id']; ?></td>
                            <td class="action-text"><?php echo $row['action_done']; ?></td>
                            <td style="text-align: right;">
                                <span class="time-badge">
                                    <?php echo date('h:i A', strtotime($row['activity_time'])); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" align="center" style="padding: 60px; color: var(--text-light);">
                                No activity recorded for today yet.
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