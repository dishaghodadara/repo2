<?php include('config.php'); ?>

<style>
    .nav-bar,
    .navbar {
        position: relative !important;
        top: auto !important;
    }
</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Libraries Stylesheet -->
<link href="assets/UserStyle/lib/animate/animate.min.css" rel="stylesheet">
<link href="assets/UserStyle/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


<!-- Customized Bootstrap Stylesheet -->
<link href="assets/UserStyle/css/bootstrap.min.css" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="assets/UserStyle/css/style.css" rel="stylesheet">

<style>
    /* ... your existing styles ... */

    .btn-orange {
        background: linear-gradient(45deg, #ff8c00, #ff4500);
        border: none;
        color: white;
        padding: 12px 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 50px;
        /* Rounded pill shape */
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 69, 0, 0.3);
        width: 100%;
        /* Full width for mobile friendliness */
    }

    .btn-orange:hover {
        background: linear-gradient(45deg, #ff4500, #ff8c00);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 69, 0, 0.4);
    }

    .btn-orange:active {
        transform: translateY(0);
    }

    /* Styling for the input fields to match the button */
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #eee;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.1);
    }
</style>



<?php
// SAME


$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    //Admin Login
    $queryAdmin =  "SELECT * FROM tbladmin WHERE email='$email' AND password='$password'";
    $resultAdmin = mysqli_query($link, $queryAdmin);
    $dataAdmin = mysqli_fetch_array($resultAdmin);
    $statusAdmin = false;
    if (mysqli_num_rows($resultAdmin) == 1) {
        $_SESSION["id"] = $dataAdmin['id'];
        $_SESSION["email"] = $dataAdmin['admin_email'];
        header("location:/major_project/index.php");
        $_SESSION["status"] = true;
    } else {
        $error = "Invalid Email or Password";
    }


    //User Login
    // $queryUser =  "SELECT * FROM tblregister WHERE email='$email' AND password='$password'";
    // $resultUser = mysqli_query($link, $queryUser);
    // $dataUser = mysqli_fetch_array($resultUser);
    // $statusUser = false;
    // if (mysqli_num_rows($resultUser) == 1) {
    //     $_SESSION["email"] = $dataUser['user_email'];
    //     $_SESSION["id"] = $dataUser['id'];
    //     header("location:/major_project/UserPanel/Home.php");
    //     $_SESSION["status"] = true;
    // } else {
    //     $error = "Invalid Email or Password";
    // }

    // ================= USER LOGIN =================
$stmt = $link->prepare("SELECT * FROM tblregister WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($dataUser = $result->fetch_assoc()) {

    $dbPassword = trim($dataUser['password']);
    $inputPassword = trim($password);

    // ✅ Check BOTH in one condition
    if (
        password_verify($inputPassword, $dbPassword) || 
        $inputPassword === $dbPassword
    ) {

        // 🔥 Auto convert old password to hash
        if ($inputPassword === $dbPassword) {
            $newHash = password_hash($inputPassword, PASSWORD_DEFAULT);

            $update = $link->prepare("UPDATE tblregister SET password=? WHERE id=?");
            $update->bind_param("si", $newHash, $dataUser['id']);
            $update->execute();
        }

        $_SESSION["email"] = $dataUser['email'];
        $_SESSION["id"] = $dataUser['id'];
        $_SESSION["status"] = true;
        header("location:/major_project/UserPanel/Home.php");
        exit();

    } else {
        $error = "Invalid Email or Password";
    }

} else {
    $error = "Invalid Email or Password";
}


    //Sttaf Login
    $querySttaf =  "SELECT * FROM tblstaff WHERE email='$email' AND password='$password'";
    $resultSttaf = mysqli_query($link, $querySttaf);
    $dataSttaf = mysqli_fetch_array($resultSttaf);
    $statusSttaf = false;
    if (mysqli_num_rows($resultSttaf) == 1) {
        // Set common session variables
        $_SESSION["email"] = $dataSttaf['email']; // Note: Ensure column name matches your DB (usually 'email' not 'user_email')
        $_SESSION["id"] = $dataSttaf['id'];
        $_SESSION["role"] = $dataSttaf['role']; // Store role in session for access control on other pages
        $_SESSION["status"] = true;
        $staffId = $dataSttaf['id'];
        $today = date("Y-m-d");
        // Check role and redirect accordingly
        if ($dataSttaf['role'] == 'Inventory') {
            /* CHECK IF RECORD EXISTS */

            $check = mysqli_query($link, "SELECT id FROM staff_attendance WHERE staff_id='$staffId' AND attendance_date='$today'");

            if (mysqli_num_rows($check) == 0) {
                mysqli_query($link, "INSERT INTO staff_attendance (staff_id,attendance_date,status) VALUES ('$staffId','$today','Present')");
            } else {
                mysqli_query($link, " UPDATE staff_attendance SET status='Present' WHERE staff_id='$staffId' AND attendance_date='$today'");
            }
            // mysqli_query($link, "INSERT INTO staff_attendance (staff_id,attendance_date,status) VALUES ('$id','$today','Present')");
            header("location:/major_project/SttafPanel/inventory_staff_dashboard.php");
            exit(); // Always use exit() after header to stop script execution
        } elseif ($dataSttaf['role'] == 'Billing') {
            $check = mysqli_query($link, "SELECT id FROM staff_attendance WHERE staff_id='$staffId' AND attendance_date='$today'");

            if (mysqli_num_rows($check) == 0) {
                mysqli_query($link, "INSERT INTO staff_attendance (staff_id,attendance_date,status) VALUES ('$staffId','$today','Present')");
            } else {
                mysqli_query($link, " UPDATE staff_attendance SET status='Present' WHERE staff_id='$staffId' AND attendance_date='$today'");
            }
            header("location:/major_project/BillPanel/BiilDeshbord.php"); // Replace with your actual billing page
            exit();
        } else {
            // Optional: Default redirection if role doesn't match specific cases
            header("location:/major_project/index.php");
            exit();
        }
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Electro Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        .text-orange { color: #ff7b00 !important; }
        .btn-primary { background-color: #ff7b00; border-color: #ff7b00; }
        .btn-primary:hover { background-color: #e66f00; border-color: #e66f00; }
        .forgot-link { font-size: 13px; text-decoration: none; color: #6c757d; transition: 0.3s; }
        .forgot-link:hover { color: #ff7b00; text-decoration: underline; }
    </style>
</head>

<body>
<!-- header start  -->
<!-- If user NOT logged in -->
<div class="container-fluid nav-bar p-0">
    <div class="container-fluid px-5 d-none border-bottom d-lg-block">
        <div class="row gx-0 align-items-center">
            <div class="col-lg-4 text-center text-lg-start mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <a href="#" class="text-muted me-2"> Help</a><small> / </small>
                    <a href="#" class="text-muted mx-2"> Support</a><small> / </small>
                    <a href="#" class="text-muted ms-2"> Contact</a>

                </div>
            </div>

        </div>
    </div>

    <div class="container-fluid px-5 py-4 d-none d-lg-block">
        <div class="row gx-0 align-items-center text-center">
            <div class="col-md-4 col-lg-3 text-center text-lg-start">
                <div class="d-inline-flex align-items-center">
                    <a href="" class="navbar-brand p-0">
                        <h1 class="display-5 text-primary m-0"><i
                                class="fas fa-shopping-bag text-secondary me-2"></i>Electro</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                </div>
            </div>

            <!-- SEARCH BAR -->
            <div class="col-md-4 col-lg-6 text-center">

                <form method="GET" action="AllList.php">

                    <div class="position-relative ps-4">
                        <div class="d-flex border rounded-pill">

                            <input class="form-control border-0 rounded-pill w-100 py-3" type="text" name="search"
                                placeholder="Search product..."
                                value="<?php if (isset($_GET['search'])) echo $_GET['search']; ?>">

                            <button type="submit" class="btn btn-primary rounded-pill py-3 px-5" style="border:0;">
                                <i class="fas fa-search"></i>
                            </button>

                        </div>
                    </div>

                </form>

            </div>
            <div class="col-md-4 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex align-items-center">

                    <a href="Wishlist.php" class="text-muted d-flex align-items-center justify-content-center me-3"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-heart"></i></a>
                    <a href="AddtoCart.php" class="text-muted d-flex align-items-center justify-content-center"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-shopping-cart"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Topbar End -->
    <div class="row gx-0 bg-primary px-5 align-items-center">
        <div class="col-lg-3 d-none d-lg-block">

            <nav class="navbar navbar-light position-relative" style="width: 250px;">
                <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                    data-bs-toggle="collapse" data-bs-target="#allCat">
                    <!-- <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4> -->
                </button>

            </nav>
        </div>
        <div class="col-12 col-lg-9">
            <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                <a href="" class="navbar-brand d-block d-lg-none">
                    <h1 class="display-5 text-secondary m-0"><i
                            class="fas fa-shopping-bag text-white me-2"></i>Electro</h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars fa-1x"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="UserPanel/Home.php" class="nav-item nav-link active">Home</a>
                        <a href="register.php" class="nav-item nav-link">Registration</a>
                        <a href="login.php" class="nav-item nav-link">Login</a>

                    </div>
                    <a href="" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i
                            class="fa fa-mobile-alt me-2"></i> +0123 456 7890</a>
                </div>
            </nav>
        </div>
    </div>



</div>

<!-- header end  -->

<div class="content-page mt-5 mb-5">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9 col-md-11">
                <div class="card auth-card">
                    <div class="card-body p-0">
                        <div class="row no-gutters align-items-center">


                            <div class="col-lg-7">
                                <div class="p-4">
                                    <h2 class="mb-2">Sign In</h2>
                                    <p>Login to stay connected.</p>

                                    <?php if ($error != "") { ?>
                                        <div class="alert alert-danger"><?php echo $error; ?></div>
                                    <?php } ?>

                                    <form method="POST">

                                        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

                                        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
                                          <div class="text-end mb-4">
                                    <a href="forgot.php" class="forgot-link">Forgot Password?</a>
                                </div>

                                         <button type="submit" name="login" class="btn btn-primary rounded-pill btn-block py-2 w-100 text-white shadow-sm">
                                    <i class="fas fa-sign-in-alt me-2"></i> Sign In
                                </button>

                                    </form>
                                </div>
                            </div>


                            <div class="col-lg-5 d-none d-lg-block">
                                <img src="assets/images/login/01.png"
                                    class="img-fluid h-100 w-100"
                                    style="object-fit:cover;">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php
include('UserPanel/UserFooter.php');
include('UserPanel/UserScript.php');
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="assets/UserStyle/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/UserStyle/lib/wow/wow.min.js"></script>
<script src="assets/UserStyle/lib/owlcarousel/owl.carousel.min.js"></script>


<!-- Template Javascript -->
<script src="assets/UserStyle/js/main.js"></script>
</body>
</html>