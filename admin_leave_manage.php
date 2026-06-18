<?php  include('config.php'); ?>
<?php include('sidebar.php') ?>
<?php
// Database connection


// Handle Admin Action (Approve or Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($link, $_GET['id']);
    $action = mysqli_real_escape_string($link, $_GET['action']);

    $status = ($action == 'approve') ? 'Approved' : 'Rejected';


    $update_query = "UPDATE leave_requests SET status = '$status' WHERE id = '$id'";

    if (mysqli_query($link, $update_query)) {
        echo "<script>alert('Request updated to $status'); window.location='admin_leave_manage.php';</script>";
    }
}

// Fetch all leave requests joined with a staff table (if exists) or just requests
// Pulling columns based on your database structure
// $query = "SELECT * FROM leave_requests ORDER BY id DESC";
// $result = mysqli_query($link, $query);

$query = "SELECT lr.*, s.S_name 
          FROM leave_requests lr 
          LEFT JOIN tblstaff s ON lr.staff_id = s.id 
          ORDER BY lr.id DESC";

$result = mysqli_query($link, $query);

// $staff_id = $result['staff_id'];
// $staffQuery = "select S_name from tblstaff where id = '$staff_id'";
// $data = mysqli_query($link,$staffQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Leave Management</title>
    <style>
        :root {
            --accent: #FF8C00;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text-dark: #2d3436;
            --border: #e0e0e0;
        }

        /* body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: var(--bg);
            display: flex;
            color: var(--text-dark);
        } */

        /* Consistent Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border);
            position: fixed;
            padding: 30px 20px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            color: var(--accent);
            text-align: center;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-size: 1.3rem;
        }

        .main-content {
            margin-left: 260px;
            padding: 50px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .card {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #fafafa;
            color: var(--accent);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #f0f0f0;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f5f5f5;
            font-size: 0.95rem;
        }

        /* Action Buttons */
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.85rem;
            transition: 0.3s;
            color: white;
            margin-right: 5px;
        }

        .btn-approve {
            background: #2ecc71;
        }

        .btn-approve:hover {
            background: #27ae60;
        }

        .btn-reject {
            background: #e74c3c;
        }

        .btn-reject:hover {
            background: #c0392b;
        }

        /* Status Badges */
        .status {
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 6px 12px;
            border-radius: 30px;
        }

        .Pending {
            background: #fff9e6;
            color: #d4a017;
        }

        .Approved {
            background: #e6fffa;
            color: #236961;
        }

        .Rejected {
            background: #fff5f5;
            color: #c53030;
        }
    </style>
</head>

<body>

    <div class="content-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 style="margin: 0 0 10px 0;">Staff Leave Requests</h1>
                    <p style="color: #636e72; margin-bottom: 30px;">Review, approve, or reject employee time-off applications.</p>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Staff ID</th>
                                    <th>Staff Name</th>
                                    <th>Leave From</th>
                                    <th>Leave To</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><strong><?php echo $row['staff_id']; ?></strong></td>
                                           <td><strong><?php echo $row['S_name'] ? $row['S_name'] : 'Unknown Staff'; ?></strong></td>
                                            <td><?php echo date('d M Y', strtotime($row['from_date'])); ?></td>
                                            <td><?php echo date('d M Y', strtotime($row['to_date'])); ?></td>
                                            <td style="color: #636e72; max-width: 250px;"><?php echo $row['reason']; ?></td>
                                            <td>
                                                <span class="status <?php echo $row['status']; ?>">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($row['status'] == 'Pending'): ?>
                                                    <a href="admin_leave_manage.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success">Approve</a>
                                                    <a href="admin_leave_manage.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger">Reject</a>
                                                <?php else: ?>
                                                    <span style="color: #b2bec3; font-style: italic;">Processed</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" align="center" style="padding: 60px; color: #b2bec3;">No leave requests found in the system.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>



<?php include('script.php') ?>
<?php include('link.php') ?>