<?php
include('config.php');
include('link.php'); 
include('sidebar.php'); 
 

$id = intval($_GET['id']);

// Fetch return info
$return = mysqli_fetch_assoc(mysqli_query($link,"SELECT * FROM returns WHERE id=$id"));

// Fetch products in this return
$items = mysqli_query($link,"
    SELECT ri.quantity, p.productname, p.price, (ri.quantity * p.price) AS subtotal
    FROM return_items ri
    JOIN product p ON p.id = ri.product_id
    WHERE ri.return_id=$id
");

// Determine refund status
$refund_status = isset($return['refund_status']) ? $return['refund_status'] : 'Pending';
?>

<div class="content-page">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-lg-6">
                <h4>Return Reference: <span class="text-primary"><?php echo $return['reference_no']; ?></span></h4>
                <p>Customer: <b><?php echo $return['customer']; ?></b></p>
                <p>Date: <b><?php echo date("d M Y", strtotime($return['return_date'])); ?></b></p>
            </div>
            <div class="col-lg-6 text-end">
                <h5>Refund Status:</h5>
                <?php 
            if($refund_status == 'Completed'){
                echo '<span class="badge bg-success p-2 fs-6">COMPLETED</span>';
            } else {
                echo '<span class="badge bg-warning p-2 fs-6 text-dark">PENDING</span>';
            }
            ?>
            </div>
        </div>

        <table class="table table-bordered">
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
            <?php while($i = mysqli_fetch_assoc($items)){ ?>
            <tr>
                <td><?php echo $i['productname']; ?></td>
                <td><?php echo $i['quantity']; ?></td>
                <td><?php echo number_format($i['price'], 2); ?></td>
                <td><?php echo number_format($i['subtotal'], 2); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="3" class="text-right"><b>Total</b></td>
                <td><?php echo number_format($return['total'], 2); ?></td>
            </tr>
        </table>
    </div>
</div>
<?php include("footer.php")?>

<?php include("script.php")?>