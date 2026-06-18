<?php
include('../config.php');

?>

<?php include('BillHeader.php') ?>

<?php
// Include connection for the sidebar links to work, 
// but we will use test variables for the profile details.


if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    $query = "select * from tblstaff where id = '$id'";
    $result = mysqli_query($link, $query);
    $row = mysqli_fetch_assoc($result);
}

// Handle Password Update 
if (isset($_POST['update_password'])) {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass === $confirm_pass) {
        $sql = "update tblstaff set password = '$new_pass' where id='$id'";
        $res = mysqli_query($link,$sql);
        $msg = "Success: Password updated";
        $msg_class = "success";
    } else {
        $msg = "Error: Passwords do not match!";
        $msg_class = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Staff Profile</title>
    <style>
        :root {
            /* --accent: #FF8C00; */
            --bg: #f8f9fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-light: #636e72;
            --border: #dfe6e9;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: var(--bg);
            display: flex;
            color: var(--text-main);
        }

        /* Sidebar Alignment */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border);
            position: fixed;
            padding: 25px;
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

        .nav-link {
            display: flex;
            align-items: center;
            color: var(--text-light);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            background: #fff4e6;
            color: var(--accent);
        }

        .active {
            background: var(--accent) !important;
            color: white !important;
        }

        /* Main Content Alignment */
        .content-page {
            margin-left: 260px;
            padding: 50px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        /* Profile Layout Grid */
        .profile-grid {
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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        /* Left Card Styling */
        .staff-info-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar-circle {
            width: 90px;
            height: 90px;
            background: #fff4e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--accent);
            margin: 0 auto 15px;
            border: 2px solid var(--accent);
        }

        .detail-row {
            margin-bottom: 20px;
            border-bottom: 1px solid #f1f1f1;
            padding-bottom: 10px;
        }

        .detail-label {
            font-size: 0.75rem;
            color: var(--text-light);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 1.05rem;
            color: var(--text-main);
            margin-top: 5px;
            font-weight: 500;
        }

        /* Form Styling */
        h3 {
            color: var(--accent);
            margin-top: 0;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-light);
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 1rem;
        }

        .btn-save {
            background: #e67e22;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .success {
            background: #e6fffa;
            color: #236961;
            border: 1px solid #b2f5ea;
        }

        .error {
            background: #fff5f5;
            color: #c53030;
            border: 1px solid #feb2b2;
        }
    </style>
</head>

<body>

    <div class="content-page">
        <div class="header">
            <h1>Billing Staff Profile</h1>
            <p style="color: var(--text-light);">Manage your account details and security settings.</p>
        </div>

        <?php if (isset($msg)): ?>
            <div class="alert <?php echo $msg_class; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="profile-grid">
            <div class="card">
                <div class="staff-info-header">
                    <div class="avatar-circle">👤</div>
                    <h2 style="margin: 0; color: var(--text-main);"><?php echo $row['S_name']; ?></h2>
                    <span style="font-weight: 600;" class="text-orange"><?php echo $row['role']; ?></span>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value"><?php echo $row['email']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Employee ID</div>
                    <div class="detail-value"><?php echo $row['id']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Employee Since</div>
                    <div class="detail-value"><?php echo $row['joining_date']; ?></div>
                </div>
            </div>

            <div class="card">
                <h3 class="text-orange">Account Security</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 25px;">
                    It is recommended to change your password every 90 days for better security.
                </p>

                <form method="POST">
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" required placeholder="Enter at least 8 characters">
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" required placeholder="Re-type new password">
                    </div>

                    <button type="submit" name="update_password" class="btn-save">Update Password</button>
                </form>

                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #f1f1f1;">
                    <h4 style="margin: 0; color: var(--text-light);">Need help?</h4>
                    <p style="font-size: 0.85rem; color: var(--text-light);">
                        Contact administrator at <strong class="text-orange">shruti.admin@gmail.com</strong> if you have trouble accessing your account.
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>


<?php include('BillScript.php') ?>
<?php include('BillLink.php') ?>