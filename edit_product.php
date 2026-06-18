<?php

include('config.php');

// 1. Security Check
// if (!isset($_SESSION['id'])) {
//     header("location: login.php");
//     exit();
// }

$message = "";

// 2. Fetch Existing Product Data
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($link, $_GET['id']);
    $res = mysqli_query($link, "SELECT * FROM product WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);

    if (!$data) {
        die("Product not found.");
    }
}

// 3. Handle Update Form Submission
if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($link, $_POST['productname']);
    $category = mysqli_real_escape_string($link, $_POST['category']);
    $price = mysqli_real_escape_string($link, $_POST['price']);
    $quantity = mysqli_real_escape_string($link, $_POST['quantity']);
    $code = mysqli_real_escape_string($link, $_POST['code']);

    // Check if a new image is uploaded
    if ($_FILES['image']['name'] != "") {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $folder = "assets/images/product/" . $image_name;
        move_uploaded_file($image_tmp, $folder);
        $img_sql = ", image='$folder'";
    } else {
        $img_sql = ""; // Keep old image
    }

    $sql = "UPDATE product SET 
            productname='$name', 
            category='$category', 
            price='$price', 
            quantity='$quantity', 
            code='$code' 
            $img_sql 
            WHERE id='$id'";

    if (mysqli_query($link, $sql)) {
        // Log the activity
        $action = "Product ID #$id updated by admin";
        mysqli_query($link, "INSERT INTO activity_log (action_done) VALUES ('$action')");
        
        $message = "<div class='alert alert-success'>Product updated successfully! <a href='product_list.php'>Back to List</a></div>";
        // Refresh local data to show updates in the form
        $res = mysqli_query($link, "SELECT * FROM product WHERE id = '$id'");
        $data = mysqli_fetch_assoc($res);
    } else {
        $message = "<div class='alert alert-danger'>Update failed: " . mysqli_error($link) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product | Electro</title>
    <?php include('link.php'); ?>
</head>
<body class="color-light">
    <div class="wrapper">
        <?php include('sidebar.php'); ?>
        <div class="content-page">
            <div class="container-fluid">
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header p-4 bg-white border-bottom">
                        <h4 class="card-title text-orange fw-bold">Update Product: <?php echo $data['productname']; ?></h4>
                    </div>
                    <div class="card-body p-4">
                        <?php echo $message; ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="form-group col-md-6 mb-3">
                                    <label>Product Name</label>
                                    <input type="text" name="productname" class="form-control" value="<?php echo $data['productname']; ?>" required>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label>Product Code</label>
                                    <input type="text" name="code" class="form-control" value="<?php echo $data['code']; ?>" required>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label>Category</label>
                                    <input type="text" name="category" class="form-control" value="<?php echo $data['category']; ?>" required>
                                </div>
                                <div class="form-group col-md-3 mb-3">
                                    <label>Price ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                                </div>
                                <div class="form-group col-md-3 mb-3">
                                    <label>Quantity</label>
                                    <input type="number" name="quantity" class="form-control" value="<?php echo $data['quantity']; ?>" required>
                                </div>
                                <div class="form-group col-md-12 mb-3">
                                    <label>Update Product Image</label><br>
                                    <img src="assets/UserStyle/img/<?= $data['image'] ?>" width="100" class="mb-2 rounded shadow-sm"><br>
                                    <input type="file" name="image" class="form-control-file">
                                    <small class="text-muted">Leave blank to keep the current image.</small>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="submit" name="update_product" class="btn btn-primary">Save Changes</button>
                                    <a href="product_list.php" class="btn btn-light">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php include('footer.php');?>