<?php
include('config.php');
?>

<?php
if (!isset($_SESSION['reset_email'])) { header("location:forgot.php"); exit(); }
$error = "";

if (isset($_POST['verify_otp'])) {
    if ($_POST['otp'] == $_SESSION['temp_otp']) {
        header("location:reset_password.php");
        exit();
    } else {
        $error = "Invalid OTP code. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | Electro</title>
    <?php include('link.php'); ?>
    <style>
        :root { --accent: #ff7b00; }
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-top: 100px; }
        .otp-input { letter-spacing: 15px; text-align: center; font-size: 28px; font-weight: 800; border-radius: 15px; border: 2px solid #eee; }
        .btn-orange { background: var(--accent); color: white; border-radius: 50px; font-weight: bold; padding: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold" style="color:var(--accent)">Verification</h2>
                        <p class="text-muted small">Enter the 4-digit OTP sent to your email.</p>
                    </div>
                    <?php if($error != "") { echo "<div class='alert alert-danger small text-center rounded-pill'>$error</div>"; } ?>
                    <form method="POST">
                        <div class="mb-4">
                            <input type="text" name="otp" maxlength="4" class="form-control otp-input shadow-sm" required autofocus>
                        </div>
                        <button type="submit" name="verify_otp" class="btn btn-orange w-100 shadow-sm">Verify & Continue</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>