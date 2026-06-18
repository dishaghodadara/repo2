<?php
include('config.php');
?>

<!DOCTYPE html>
<html>

<head>
   <title>Bill List</title>
   <link rel="stylesheet" href="assets/css/backend.min.css">
   <link rel="stylesheet" href="assets/css/backend.css">
</head>

<body>

   <div id="loading"></div>

   <div class="wrapper">

      <?php include('sidebar.php'); ?>

      <div class="content-page">
         <div class="container-fluid">

            <div class="row">
               <div class="col-lg-12">

                  <div class="card">
                     <div class="card-header">
                        <h4 class="card-title">Bill List</h4>
                     </div>

                     <div class="card-body">
                        <div class="table-responsive">

                           <table class="table table-bordered table-striped">
                              <thead class="bg-primary text-white">
                                 <tr>
                                    <th>ID</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    
                                 </tr>
                              </thead>

                              <tbody>

                                 <?php
                                 $query = mysqli_query($link, "SELECT * FROM tblbill ORDER BY bill_id DESC");

                                 while ($row = mysqli_fetch_array($query)) {
                                 ?>
                                    <tr>
                                       <td><?php echo $row['bill_id']; ?></td>
                                       <td><?php echo $row['user_id']; ?></td>
                                       <td><?php echo $row['fullname']; ?></td>
                                       <td><?php echo $row['address']; ?></td>
                                       <td><?php echo $row['mobile']; ?></td>
                                       <td>₹ <?php echo $row['total_amount']; ?></td>
                                       <td><?php echo $row['payment_method']; ?></td>
                                       <td>
                                          <?php if ($row['bill_status'] == "Paid") { ?>
                                             <span class="badge badge-success">Paid</span>
                                          <?php } else { ?>
                                             <span class="badge badge-warning">Pending</span>
                                          <?php } ?>
                                       </td>
                                       <td><?php echo $row['created_at']; ?></td>

                                      
                                    </tr>
                                 <?php } ?>

                              </tbody>
                           </table>

                        </div>
                     </div>
                  </div>

               </div>
            </div>

         </div>
      </div>

      <?php include('footer.php'); ?>

   </div> <!-- wrapper end -->

   <script src="assets/js/backend-bundle.min.js"></script>
   <script src="assets/js/app.js"></script>

</body>

</html>