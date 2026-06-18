


<?php
include('config.php');

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Get image name first
    $get = mysqli_query($link,"SELECT image FROM product WHERE id=$id");
    $data = mysqli_fetch_assoc($get);

    if($data){
        $image_path = "uploads/".$data['image'];
        if(file_exists($image_path) && !empty($data['image'])){
            unlink($image_path); // delete image file
        }
    }

    // Delete product
    mysqli_query($link,"DELETE FROM product WHERE id = '$id'");

    echo "<script>
            alert('Product Deleted Successfully');
            window.location='product_list.php';
          </script>";
}
?>
