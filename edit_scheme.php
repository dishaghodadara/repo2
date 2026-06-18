
<?php
require_once('config.php'); 
include('sidebar.php');

// Define upload folder at top
$upload_dir = "./userpanel/img/";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($link,"SELECT * FROM tblschemes WHERE id='$id'"));

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $discount = $_POST['discount'];

    $old_image = $data['image'];
    $new_image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if(!empty($new_image)){
        $ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $unique_name = "scheme_".time().".".$ext;

        if(move_uploaded_file($tmp, $upload_dir.$unique_name)){
            $image_to_store = $unique_name;

            // Delete old image if exists
            if(!empty($old_image) && file_exists($upload_dir.$old_image)){
                unlink($upload_dir.$old_image);
            }
        } else {
            $image_to_store = $old_image;
        }
    } else {
        $image_to_store = $old_image;
    }

    $update_sql = "UPDATE tblschemes SET title='$title', subtitle='$subtitle', discount='$discount', image='$image_to_store' WHERE id='$id'";
    $res = mysqli_query($link, $update_sql);

    if($res){
        echo "<script>
                alert('Scheme Updated Successfully');
                window.location='schemes_list.php';
              </script>";
    } else {
        echo "<script>
                alert('Update Failed: ".mysqli_error($link)."');
              </script>";
    }
}
?>

<div class="content-page">
<div class="container-fluid">

<div class="card shadow mt-4">
  <div class="card-header ">
    <h4>Edit Scheme</h4>
  </div>

  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($data['title']); ?>" required>
      </div>

      <div class="mb-3">
        <label>Subtitle</label>
        <input type="text" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($data['subtitle']); ?>">
      </div>

      <div class="mb-3">
        <label>Discount (%)</label>
        <input type="number" name="discount" class="form-control" value="<?php echo htmlspecialchars($data['discount']); ?>" required>
      </div>

      <div class="mb-3">
    <label>Current Image</label><br>
    <?php if(!empty($data['image']) && file_exists($upload_dir.$data['image'])): ?>
        <img src="<?php echo $upload_dir.$data['image']; ?>" width="120" class="mb-2" style="border-radius:8px;">
    <?php else: ?>
        <p>No image uploaded</p>
    <?php endif; ?>
</div>
      <div class="mb-3">
        <label>Change Image</label>
        <input type="file" name="image" class="form-control">
        <small class="text-muted">Leave blank to keep old image</small>
      </div>

      <div class="text-center mt-4">
        <button type="submit" name="update" class="btn btn-primary px-4">Update Scheme</button>
        <a href="schemes_list.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
      </div>
    </form>
  </div>
</div>

</div>
</div>