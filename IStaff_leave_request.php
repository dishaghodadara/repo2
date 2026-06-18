<?php
include('../config.php');

?>

<?php include('SttafHeader.php') ?>


<?php
// Database connection

$id = $_SESSION['id'];
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. Handle New Leave Submission
if (isset($_POST['submit_leave'])) {

    $from_date = mysqli_real_escape_string($link, $_POST['from_date']);
    $to_date = mysqli_real_escape_string($link, $_POST['to_date']);
    $reason = mysqli_real_escape_string($link, $_POST['reason']);

    $insert_sql = "INSERT INTO leave_requests (staff_id, from_date, to_date, reason) 
                   VALUES ('$id', '$from_date', '$to_date', '$reason')";

    if (mysqli_query($link, $insert_sql)) {
        echo "<script>alert('Leave request submitted!'); window.location='IStaff_leave_request.php';</script>";
    }
}

// 2. Fetch history for the logged-in staff member
$query = "SELECT * FROM leave_requests WHERE staff_id = '$id' ORDER BY id DESC";
$result = mysqli_query($link, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Leave Request | Staff Panel</title>
    <style>
    

    /* Sidebar Styling for perfect alignment */
   

    textarea {
        margin-bottom: 25px;
        padding: 14px;
    }

    input[type="date"] {
        margin-bottom: 20px;
    }

    .btn-submit {
        margin-top: 10px;
        padding: 15px;
    }

    .layout-grid {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 30px;
        align-items: start;
    }

    .card {
        background: var(--white);
        padding: 30px;
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    h3 {
        color: var(--accent);
        margin-top: 0;
        margin-bottom: 25px;
    }

    input[type="date"],
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 20px;
        box-sizing: border-box;
        font-family: inherit;
    }

    .btn-submit {
         background: #e67e22;
      
        border: none;
        padding: 14px;
        width: 100%;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    

    /* Table UI */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 15px;
        color: var(--accent);
        font-size: 0.85rem;
        text-transform: uppercase;
        border-bottom: 2px solid #fff4e6;
    }

    td {
        padding: 18px 15px;
        border-bottom: 1px solid #f5f5f5;
        font-size: 0.95rem;
    }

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
        <div class="container-fluid card">
        <div style="margin-bottom: 40px;">
            <h1 style="margin: 0;" class="text-orange">Leave Management</h1>
            <p style="color: var(--text-light);">Apply for leaves and track your previous requests here.</p>
        </div>

        <div class="layout-grid">
            <div class="card">
                <h3>New Application</h3>
                <form method="POST">

                    <label style="margin-bottom:8px; display:block;">From Date</label>
                    <input type="date" name="from_date" required>

                    <label style="margin-bottom:8px; display:block;">To Date</label>
                    <input type="date" name="to_date" required>

                    <label style="margin-bottom:8px; display:block;">Reason</label>
                    <textarea name="reason" rows="6" placeholder="Describe your reason..." required></textarea>

                    <button type="submit" name="submit_leave" class="btn-submit">Submit Application</button>

                </form>
            </div>

            <div class="card">
                <h3>My Leave History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['from_date'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['to_date'])); ?></td>
                            <td><?php echo $row['reason']; ?></td>
                            <td style="text-align: center;">
                                <span class="status <?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="3" align="center" style="padding: 60px; color: var(--text-light);">No previous
                                requests found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
    </div>

</body>

</html>



<?php include('script.php') ?>
<?php include('link.php') ?>