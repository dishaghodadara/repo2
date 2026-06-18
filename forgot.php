<?php
session_start();
include('config.php');
$error = "";

if (isset($_POST['send_otp'])) {
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $check = mysqli_query($link, "SELECT * FROM tblregister WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $otp = rand(1000, 9999); 
        $_SESSION['reset_email'] = $email;
        $_SESSION['temp_otp'] = $otp;
        
        echo "<script>alert('Your OTP is: $otp'); window.location.href='verify_otp.php';</script>";
        exit();
    } else {
        $error = "Email address not found in our records!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Electro</title>
    <?php include('link.php'); ?>
    <style>
        :root { --accent: #ff7b00; --bg: #f4f7f6; }
        body { background-color: var(--bg); font-family: 'Poppins', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-top: 100px; }
        .btn-orange { background: var(--accent); color: white; border-radius: 50px; font-weight: bold; transition: 0.3s; padding: 12px; }
        .btn-orange:hover { background: #e66f00; transform: translateY(-2px); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold" style="color:var(--accent)">Forgot Password?</h2>
                        <p class="text-muted small">Enter your email to receive a 4-digit OTP.</p>
                    </div>
                    <?php if($error != "") { echo "<div class='alert alert-danger small rounded-pill px-3'>$error</div>"; } ?>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="small fw-bold mb-2">Registered Email</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4 shadow-sm" placeholder="example@mail.com" required>
                        </div>
                        <button type="submit" name="send_otp" class="btn btn-orange w-100 shadow-sm">Send OTP</button>
                        <div class="text-center mt-4">
                            <a href="login.php" class="text-muted small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>