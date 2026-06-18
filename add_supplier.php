<?php include('config.php') ?>
<?php include('sidebar.php') ?>

<?php
if(isset($_POST['btnadd']))
{
    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $phone    = $_POST["phone"];
    $gst      = $_POST["gst"];
    $address  = $_POST["address"];
    $city     = $_POST["city"];
    $state    = $_POST["state"];
    $country  = $_POST["country"];

    $insert_query = "INSERT INTO suppliers (name,email,phone,gst_no,address,city,state,country) VALUES ('$name','$email','$phone','$gst','$address','$city','$state','$country')";

    if(mysqli_query($link,$insert_query))
    {
        echo "<script>alert('Supplier Inserted Successfully');window.location='list_suppliers.php';</script>";
    }
    else
    {
        echo "<script>alert('Error in adding supplier');</script>";
    }

    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Supplier - POS Dash</title>
     <?php include("link.php")?>
</head>
<body>
<?php include("sidebar.php") ?>

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add Supplier</h4>
                        </div>
                    </div>
                    <div class="card-body">
                       
                            <!--<div class="alert alert-success"></div> -->
                       
                   <form action="" method="POST" data-toggle="validator">
                            <div class="row"> 
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Name"  required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div>    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" name="email" class="form-control" placeholder="Enter Email"  required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div> 
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" name="phone" class="form-control" placeholder="Enter Phone Number"  required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div> 
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>GST Number</label>
                                        <input type="text" name="gst" class="form-control" placeholder="Enter GST Number" required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea name="address" class="form-control" rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>City</label>
                                        <input type="text" name="city" class="form-control" placeholder="Enter City" required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div> 
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>State *</label>
                                        <input type="text" name="state" class="form-control" placeholder="Enter State"  required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Country *</label>
                                        <input type="text" name="country" class="form-control" placeholder="Enter Country" required>
                                        <div class="text-danger"></div>
                                    </div>
                                </div>
                            </div>                            
                            <button type="submit" class="btn btn-primary mr-2" name="btnadd" id="btnadd">Add Supplier</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php")?>
<?php include("script.php") ?>
</body>
</html>
