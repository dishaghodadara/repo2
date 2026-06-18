<?php
include('config.php');
include('sidebar.php');

if (isset($_POST['btnadd'])) {

    $sale_date = $_POST["date"];
    $customer_name = $_POST["customer"];
    $billar = $_POST["biller"];
    $tax = $_POST["order_tax"];
    $status = $_POST["sale_status"];
    $paid = $_POST["payment_status"];

    $insert_query = "INSERT INTO sales 
    (sale_date, customer_name, paid, status, billar, tax) VALUES ('$sale_date','$customer_name','$paid','$status','$billar','$tax')";

    if (mysqli_query($link, $insert_query)) {
        echo "<script>alert('Sale Added Successfully');</script>";
    } else {
        die("Error: " . mysqli_error($link));
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Sale | POS Dash</title>
    <?php include("link.php") ?>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content-page">
        <div class="container-fluid add-form-list">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Add Sale</h4>
                            </div>
                        </div>

                        <div class="card-body">


                            <!--<div class="alert alert-success"></div>-->


                            <form method="post" enctype="multipart/form-data">

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date *</label>
                                            <input type="date" name="date" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Reference No *</label>
                                            <input type="text" name="reference_no" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Biller *</label>
                                            <select name="biller" class="form-control">
                                                <option value="Test Biller">Test Biller</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Customer *</label>
                                            <input type="text" name="customer" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Order Tax</label>
                                            <select name="order_tax" class="form-control">
                                                <option value="No Tax">No Tax</option>
                                                <option value="GST @5%">GST @5%</option>
                                                <option value="VAT @10%">VAT @10%</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Order Discount</label>
                                            <input type="number" step="0.01" name="order_discount" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Shipping</label>
                                            <input type="number" step="0.01" name="shipping" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Attach Document</label>
                                            <input type="file" name="document" class="form-control">
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Sale Status *</label>
                                            <select name="sale_status" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Completed">Completed</option>
                                                <option value="Pending">Pending</option>
                                            </select>
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Payment Status *</label>
                                            <select name="payment_status" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Pending">Pending</option>
                                                <option value="Due">Due</option>
                                                <option value="Paid">Paid</option>
                                            </select>
                                            <div class="text-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Sale Note</label>
                                            <textarea name="sale_note" class="form-control"></textarea>
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary mr-2" name="btnadd" value="btnadd">Add Sale</button>
                                <button type="reset" class="btn btn-danger">Reset</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>
    <?php include("script.php"); ?>

</body>

</html>