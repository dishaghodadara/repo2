<?php
include('config.php');

$id = $_GET['id'];

$query = "DELETE FROM tblbill WHERE bill_id='$id'";
$result = mysqli_query($conn,$query);

if($result)
{
    echo "<script>
            alert('Bill Deleted Successfully');
            window.location='manage_bill.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}
?>
