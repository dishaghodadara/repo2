<?php
include('config.php');
?>
<?php


// if (isset($_POST['register'])) {

//     $fname  = $_POST['fname'];
//     $lname = $_POST['lname'];
//     $email =  $_POST['email'];
//     $phone =  $_POST['phone'];
//     $password = $_POST['password'];
//     $cpassword = $_POST['cpassword'];


//     if ($password != $cpassword) {

//         echo "<script>alert('Password & Confirm Password not match');</script>";
//     } else {

//         $check = mysqli_query($link, "SELECT * FROM tblregister WHERE email='$email'");
//         if (mysqli_num_rows($check) > 0) {

//             echo "<script>alert('Email already registered');</script>";
//         } else {


//             $insert = "INSERT INTO tblregister (fname, lname, email, mno, password)
//                        VALUES ('$fname', '$lname', '$email', '$phone', '$password')";

//             if (mysqli_query($link, $insert)) {

//                 echo "<script>
//                         alert('Registration Successful');
//                         window.location = 'login.php';
//                       </script>";
//             } else {

//                 echo "<script>alert('Something went wrong');</script>";
//             }
//         }
//     }
// }



if (isset($_POST['register'])) {

    $fname  = trim($_POST['fname']);
    $lname  = trim($_POST['lname']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // ✅ Validation
    if (!preg_match("/^[a-zA-Z ]+$/", $fname)) {
        echo "<script>alert('Invalid First Name');</script>";
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) {
        echo "<script>alert('Invalid Last Name');</script>";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid Email');</script>";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Phone must be 10 digits');</script>";
    }
    elseif (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters');</script>";
    }
    elseif ($password != $cpassword) {
        echo "<script>alert('Passwords do not match');</script>";
    }
    else {

        // ✅ Check email (Prepared Statement)
        $stmt = $link->prepare("SELECT id FROM tblregister WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<script>alert('Email already registered');</script>";
        } else {

            // Hash Password (IMPORTANT)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            //  Insert Data Securely
            $stmt = $link->prepare("INSERT INTO tblregister (fname, lname, email, mno, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fname, $lname, $email, $phone, $hashed_password);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Registration Successful');
                        window.location='login.php';
                      </script>";
            } else {
                echo "<script>alert('Something went wrong');</script>";
            }
        }

        $stmt->close();
    }
}

?>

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



<!-- header -->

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
            <div class="col-md-4 col-lg-6 text-center">
                <div class="position-relative ps-4">
                    <div class="d-flex border rounded-pill">
                        <input class="form-control border-0 rounded-pill w-100 py-3" type="text"
                            data-bs-target="#dropdownToggle123" placeholder="Search Looking For?">
                        <select class="form-select text-dark border-0 border-start rounded-0 p-3" style="width: 200px;">
                            <option value="All Category">All Category</option>
                            <option value="Pest Control-2">Category 1</option>
                            <option value="Pest Control-3">Category 2</option>
                            <option value="Pest Control-4">Category 3</option>
                            <option value="Pest Control-5">Category 4</option>
                        </select>
                        <button type="button" class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;"><i
                                class="fas fa-search"></i></button>
                    </div>
                </div>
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

                            <!-- LEFT FORM -->
                            <div class="col-lg-7">
                                <div class="p-4">

                                    <h2 class="mb-2">Sign Up</h2>
                                    <p>Please Sign Up Here !!</p>

                                    <form method="POST">

                                        <div class="row">

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="text" name="fname" required>
                                                    <label>First Name</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="text" name="lname" required>
                                                    <label>Last Name</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="email" name="email" required>
                                                    <label>Email</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="text" name="phone" required>
                                                    <label>Phone No.</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="password" name="password" required>
                                                    <label>Password</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="floating-label form-group">
                                                    <input class="form-control validate-input" type="password" name="cpassword" required>
                                                    <label>Confirm Password</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox mb-3">
                                                    <input type="checkbox" class="custom-control-input" id="terms" required>
                                                    <label class="custom-control-label" for="terms">
                                                        I agree with the terms of use
                                                    </label>
                                                </div>
                                            </div>

                                        </div>

                                        <button type="submit" name="register" class="btn btn-orange">
                                            Sign Up
                                        </button>

                                    </form>

                                </div>
                            </div>

                            <!-- RIGHT IMAGE -->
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