<?php
session_start(); // Always start the session at the very top
include('config.php');

if (!isset($_SESSION['reset_email'])) { 
    header("location:forgot.php"); 
    exit(); 
}

$error = "";

if (isset($_POST['update_password'])) {
    // We don't need real_escape_string for the password because 
    // hashing it creates a safe string automatically.
    $p1 = $_POST['pass1'];
    $p2 = $_POST['pass2'];
    $email = $_SESSION['reset_email'];

    if ($p1 !== $p2) {
        $error = "Passwords do not match!";
    } elseif (strlen($p1) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        // Create a secure hash of the password
        $hashed_password = password_hash($p1, PASSWORD_BCRYPT);
        
        // Use a prepared statement for better security
        $stmt = mysqli_prepare($link, "UPDATE tblregister SET password=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $email);
        $update = mysqli_stmt_execute($stmt);

        if ($update) {
            unset($_SESSION['temp_otp']);
            unset($_SESSION['reset_email']);
            echo "<script>alert('Password updated successfully! Please login.'); window.location.href='login.php';</script>";
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password | Electro</title>
    <?php include('link.php'); ?>
    <style>
        :root { --accent: #ff7b00; }
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-top: 100px; }
        .btn-orange { background: var(--accent); color: white; border-radius: 50px; font-weight: bold; padding: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold" style="color:var(--accent)">Reset Password</h2>
                        <p class="text-muted small">Create a strong new password.</p>
                    </div>
                    <?php if($error != "") { echo "<div class='alert alert-danger small rounded-pill'>$error</div>"; } ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold">New Password</label>
                            <input type="password" name="pass1" class="form-control rounded-pill px-4 shadow-sm" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold">Confirm Password</label>
                            <input type="password" name="pass2" class="form-control rounded-pill px-4 shadow-sm" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-orange w-100 shadow-sm">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>