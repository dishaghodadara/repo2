<?php 
include('../config.php');
include('BillHeader.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>

<?php 


if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($link, $_GET['id']);
    $query = "SELECT * FROM tblbill WHERE bill_id = '$id'";
    $result = mysqli_query($link, $query);
    $order = mysqli_fetch_assoc($result);

    if(!$order) {
        echo "<div class='container mt-5'><h4>Order not found.</h4></div>";
        exit;
    }
} else {
    header("Location: view_orders.php");
    exit;
}
?>


<style>
/* Invoice Card Styling */
body { 
            /* Montserrat for a modern look, DejaVu Sans for Rupee symbol fallback */
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif; 
            color: #333; 
            margin: 0; 
            padding: 0; 
            font-size: 13px;
        }
        
        .invoice-box { padding: 30px; line-height: 22px; }
        
        .header { border-bottom: 3px solid #ff7b00; padding-bottom: 20px; margin-bottom: 25px; }
        
        /* Branding */
        .brand { 
            font-size: 32px; 
            font-weight: 700; 
            color: #ff7b00; 
            letter-spacing: -1px;
        }
        
        .invoice-title { 
            font-size: 28px; 
            text-align: right; 
            color: #ddd; 
            font-weight: 700;
            text-transform: uppercase;
        }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        
        .items-table th { 
            background: #222; 
            color: #fff; 
            padding: 12px; 
            text-align: center; 
            text-transform: uppercase;
            font-size: 11px;
        }
        
        .items-table td { 
            padding: 15px; 
            border-bottom: 1px solid #eee; 
            text-align: center; 
        }
        
        /* Summary Section */
        .totals-table { width: 35%; float: right; margin-top: 20px; }
        .totals-table td { padding: 8px 0; text-align: right; }
        
        .grand-total { 
            font-size: 20px; 
            font-weight: 700; 
            color: #ff7b00; 
            border-top: 2px solid #ff7b00;
        }

        .text-danger { color: #e63946; }
        .text-muted { color: #888; }
        
        .footer { 
            margin-top: 60px; 
            text-align: center; 
            font-size: 10px; 
            color: #bbb; 
            border-top: 1px solid #f1f1f1; 
            padding-top: 20px; 
        }

.brand {
    font-family: 'Helvetica', sans-serif;
}

.invoice-card {
    border: none;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 15px;
}

.text-orange {
    color: #ff7b00 !important;
}

.fw-bold {
    font-weight: 700;
}

/* Table styling */
.table-bordered thead th {
    background-color: #f8f9fa !important;
    border-bottom: 2px solid #dee2e6;
}

/* PRINT MEDIA QUERIES */
@media print {

    /* Hide navigation and buttons when printing */
    .iq-sidebar,
    .iq-top-navbar,
    .no-print,
    .UserFooter,
    footer {
        display: none !important;
    }

    .content-page {
        margin: 0 !important;
        padding: 0 !important;
    }

    .invoice-card {
        box-shadow: none !important;
        border: none !important;
    }

    body {
        background: white !important;
    }
}
</style>

<body>


    <div class="content-page">
        <div class="container-fluid">
            <div class="row mt-6">
                <div class="col-lg-12">
                    <div class="d-flex justify-content-end mb-3 no-print">
                        <!-- <a href="download_invoice.php?id=<?= $order['bill_id'] ?>"
                            class="btn btn-primary mr-2 d-inline-flex align-items-center">
                            Download PDF
                        </a> -->
                         <a href="../UserPanel/download_invoice.php?id=<?= $order['bill_id'] ?>" class="btn btn-primary mt-4">Download PDF</a>
                        <a href="view_Bill.php" class="btn btn-light mt-4">Back</a>
                    </div>

                    <div class="card card-block card-stretch card-height invoice-card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h2 class="text-orange fw-bold">ELECTRO</h2>
                                    <p class="mb-0">123 Tech Park, Digital Street</p>
                                    <p>Surat, Gujarat - 395001</p>
                                </div>
                                <div class="col-sm-6 text-sm-right">
                                    <h4 class="text-uppercase text-muted">Bill</h4>
                                    <p class="mb-0">Order ID: #ORD-<?= $order['bill_id'] ?></p>
                                    <p>Date: <?= date('d M, Y', strtotime($order['created_at'])) ?></p>
                                </div>
                            </div>

                            <hr>

                            <div class="row mt-4">
                                <div class="col-sm-6">
                                    <h6 class="text-muted text-uppercase mb-2">Billed To:</h6>
                                    <h5><?= $order['fullname'] ?></h5>
                                    <p class="mb-1"><?= $order['address'] ?></p>
                                    <p>Contact: <?= $order['mobile'] ?></p>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr class="bg-light">
                                                    <th>#</th>
                                                    <th>Product Description</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td><?= $order['prod_name'] ?></td>
                                                    <td>&#8377; <?php echo number_format($order['total_amount'], 2); ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-sm-5">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="text-left"><strong>Quantity:</strong></td>
                                            <td class="text-right"><?= number_format($order['qty'],2) ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-left"><strong>Subtotal:</strong></td>
                                            <td class="text-right">&#8377; <?= number_format($order['sub_total'], 2) ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-left"><strong>Discount:</strong></td>
                                            <td class="text-right text-danger">
                                                -&#8377; <?= number_format($order['discount'], 2) ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-left"><strong>Tax (GST):</strong></td>
                                            <td class="text-right text-success">+&#8377; <?= number_format($order['gst'], 2) ?>
                                            </td>
                                        </tr>
                                        <tr class="border-top">
                                            <td class="text-left">
                                                <h5 class="fw-bold">Grand Total:</h5>
                                            </td>
                                           <td class="grand-total">&#8377; <?= number_format($order['total_amount'], 2) ?></td>
                                        </tr>
                                    </table>

                                   
                                </div>
                            </div>

                            <hr class="mt-5">
                            <div class="text-center text-muted">
                                <p>Thank you for shopping with Electro! If you have any questions, contact us at
                                    support@electro.com.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include('BillFooter.php')?>
<?php include('../script.php')?>
<?php include('../link.php')?>

</body>

</html>