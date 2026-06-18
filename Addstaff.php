<?php include('config.php') ?>
<?php include('sidebar.php') ?>

<?php
if (isset($_POST['btnadd'])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $pwd = $_POST["password"];
    $cno = $_POST["contact"];
    $role = $_POST["role"];
    $insert_query = "insert into tblstaff (S_name,email ,password ,role ,contactNo,joining_date) values ('$name','$email','$pwd','$role','$cno',NOW())";
    if (mysqli_query($link, $insert_query)) {
        echo "<script> alert('Staff Registerd');window.location='staffList.php'; </script>";
    } else {
        echo "<script> alert('Error in add Staff'); </script>";
    }
    mysqli_close($link);
}
?>

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="card-header d-flex justify-content-between align-items-center bg-white p-4">
            <h4 class="card-title text-orange fw-bold">Registerd New Staff</h4>

        </div>
        <form method="POST">

            <div class="row">

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" class="form-control" name="contact" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" id="" class="form-control">
                            <option value="Inventory">Inventory</option>
                            <option value="Billing">Billing</option>
                        </select>
                    </div>
                </div>


                <button type="submit" class="btn btn-primary mr-3" name="btnadd">
                    Registerd Staff
                </button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </div>
        </form>
    </div>
</div>



<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>