<?php 
include('../config.php');
include('BillHeader.php'); ?>

<?php 


  $today = date('Y-m-d');
$recent_orders = mysqli_query($link, "SELECT * FROM tblbill");
?>


<style>
   
    
    .text-orange { color: #ff7b00; }
    .fw-bold { font-weight: 700; }
    
    .card {
        transition: transform 0.3s ease;
        border-radius: 15px;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    
    .bg-soft-primary i { color: #007bff; }
    .bg-soft-warning i { color: #ff7b00; }
    .bg-soft-success i { color: #28a745; }
    .bg-grey {background-color: #a6a5a5;}
</style>

<div class="content-page">
    <div class="container-fluid">
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                       
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="text-uppercase small font-weight-bold bg-grey">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Contact Number</th>
                                        <th>Address</th>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Pay Method</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
                                    <tr>
                                        <td><?= $row['fullname'] ?></td>
                                        <td><?= $row['mobile'] ?></td>
                                        <td><?= $row['address'] ?></td>
                                        <td><?= $row['prod_name'] ?></td>
                                        <td><?= $row['qty'] ?></td>
                                        <td><?= $row['payment_method'] ?></td>
                                        <td class="text-orange fw-bold">&#8377; <?= number_format($row['total_amount'], 2) ?></td>
                                        <td><?= $row['bill_status'] ?></td>
                                         <td><?=  date('d M, Y', strtotime($row['created_at']))  ?> </td>
                                        <td>
                                            <a class="btn btn-sm btn-info mr-2 d-inline-flex align-items-center"
                                            href="Bill_detail.php?id=<?= $row['bill_id'] ?>" title="View Bill">
                                            <i class="ri-eye-line mr-1"></i> 
                                        </a>
                                            <a href="download_invoice.php?id=<?= $row['bill_id'] ?>" class="btn btn-sm btn-light" title="Download Bill">
                                                <i class="ri-download-2-line"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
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