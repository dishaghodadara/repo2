<?php include('../config.php') ?>
<?php include('SttafHeader.php')?>

<?php

 if(isset($_POST['btndelete'])){
        $id = $_POST['txtid'];
        $delete = "delete from tblPurchase where id='$id'";
        if(mysqli_query($link,$delete)){
            echo "<script>alert('purchases deleted successfully');</script>";
            exit;
        }
        else{
            echo "<script>alert('Error')</script>";
        }
     }
?>

<div class="content-page">
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">Purchase List</h4>
                        <p class="mb-0">Use category list as to describe your overall core business from the provided list. <br>
                        Click the name of the category where you want to add a list item. .</p>
                    </div>
                    <a href="addPurchase.php" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Purchase</a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                <table class="data-table table mb-0 tbl-server-info">
                    <thead class="bg-white text-uppercase">
                        <tr class="ligth ligth-data">
                            <th>
                                <div class="checkbox d-inline-block">
                                    <input type="checkbox" class="checkbox-input" id="checkbox1">
                                    <label for="checkbox1" class="mb-0"></label>
                                </div>
                            </th>
                            <th>Date</th>
                            <th>Reference Number</th>
                            <th>Supplier</th>
                            <th>Recived Status</th>
                            <th>Discount</th>
                            <th>Total</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                                        <?php
    $sql = "SELECT * FROM tblPurchase";
    $result = mysqli_query($link, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
                    <tr class="text-success">
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['date'] ?></td>
                        <td><?= $row['referenceNo'] ?></td>
                        <td><?= $row['supplier_name'] ?></td>
                        <td><?= $row['recivedstatus'] ?></td>
                        <td><?= $row['discount'] ?></td>
                        <td><?= $row['totalpayment'] ?></td>
                        <td><?= $row['paymentstatus'] ?></td>

                             <td>
                                <div class="d-flex align-items-center list-action">

 
                              <form method="post" onsubmit="return confirm('Are you sure you want to delete this Purchase?');">       
                                <a class="badge bg-success mr-2" href="editPurchase.php?id=<?= $row['id'] ?>">
                                                            <i class="ri-pencil-line mr-0"></i>
                                 </a>
                                 
                                <input type="hidden" name="txtid" value="<?= $row['id'] ?>">
            
                                  <a class="badge bg-warning mr-2" href="delete_purchase.php?id=<?= $row['id'] ?>" name="btndelete">
                                                            <i class="ri-delete-bin-line mr-0"></i> 
                                </a>
                            </form>
                                   
                                </div>
                         </td>
                    </tr>

                    <?php } ?>
                   
                </table>
            </div>
        </div>
    </div>
        <!-- Page end  -->
    </div>
    </div>

<?php include('footer.php')?>
<?php include('script.php')?>
<?php include('link.php')?>
