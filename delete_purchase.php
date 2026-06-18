<?php
include('config.php');

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Get image name first
    // $get = mysqli_query($link,"SELECT image FROM tblPurchase WHERE id=$id");
    // $data = mysqli_fetch_assoc($get);

    // Delete product
    mysqli_query($link,"DELETE FROM tblPurchase WHERE id=$id");

    echo "<script>
            alert('Purchase Deleted Successfully');
            window.location='listpurchase.php';
          </script>";
}
?>