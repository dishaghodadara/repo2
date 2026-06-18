<?php
include('config.php');

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Get image name first
    $get = mysqli_query($link,"SELECT image FROM tblcategory WHERE id=$id");
    $data = mysqli_fetch_assoc($get);

    if($data){
        $image_path = "uploads/".$data['image'];
        if(file_exists($image_path) && !empty($data['image'])){
            unlink($image_path); // delete image file
        }
    }

    // Delete product
    mysqli_query($link,"DELETE FROM tblcategory WHERE id=$id");

    echo "<script>
            alert('Catagory Deleted Successfully');
            window.location='Catagory_list.php';
          </script>";
}
?>