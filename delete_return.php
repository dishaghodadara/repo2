<?php
include('config.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $delete = "DELETE FROM returns WHERE id='$id'";
    $result = mysqli_query($conn, $delete);

    if($result){
        echo "<script>
                alert('Are You Sure..?');
                window.location.href='return_list.php';
              </script>";
        
       // header("Location: return_list.php");
    }else{
        echo "Delete Failed";
    }
}
?>