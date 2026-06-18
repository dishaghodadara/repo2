<?php
include('../config.php');
include('SttafHeader.php');

if(isset($_POST['submit'])){

$productname = $_POST['productname'];
$code = $_POST['code'];
$category = $_POST['category'];
$price = $_POST['price'];
$brand = $_POST['brand'];
$cost = $_POST['cost'];
$quantity = $_POST['quantity'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$upload_dir = "uploads/";

// Create unique image name
if(!empty($image)){
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $image_name = "product_".time().".".$ext;
    move_uploaded_file($tmp, $upload_dir.$image_name);
}else{
    $image_name = "";
}

$query = "INSERT INTO product
(productname,image,code,category,price,brand_name,cost,quantity)
VALUES
('$productname','$image_name','$code','$category','$price','$brand','$cost','$quantity')";

mysqli_query($link,$query);

echo "<script>alert('Product Added Successfully');
window.location='product_list.php';</script>";
}

?>




<div class="content-page">
  <div class="container-fluid add-form-list">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          
          <div class="card-header d-flex justify-content-between">
            <div class="header-title">
              <h4 class="card-title">Add Product</h4>
            </div>
          </div>

          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

              <div class="row">

                <!-- Product Name -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="productname" class="form-control" placeholder="Enter Product Name" required>
                  </div>
                </div>

                <!-- Code -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Code *</label>
                    <input type="text" name="code" class="form-control" placeholder="Enter Code" required>
                  </div>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="form-control" required>
                      <option value="">Select Category</option>
                      <option>Beauty</option>
                      <option>Grocery</option>
                      <option>Food</option>
                      <option>Furniture</option>
                      <option>Shoes</option>
                      <option>Frames</option>
                      <option>Jewellery</option>
                      <option>Electronics</option>
                    </select>
                  </div>
                </div>

                <!-- Brand -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Brand Name</label>
                    <input type="text" name="brand" class="form-control" placeholder="Enter Brand Name">
                  </div>
                </div>

                <!-- Cost -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Cost *</label>
                    <input type="number" name="cost" class="form-control" placeholder="Enter Cost" required>
                  </div>
                </div>

                <!-- Price -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Price *</label>
                    <input type="number" name="price" class="form-control" placeholder="Enter Price" required>
                  </div>
                </div>

                <!-- Quantity -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Quantity *</label>
                    <input type="number" name="quantity" class="form-control" placeholder="Enter Quantity" required>
                  </div>
                </div>

                <!-- Image (Full Row) -->
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                  </div>
                </div>

              </div>

              <!-- Buttons -->
              <button type="submit" name="submit" class="btn btn-primary mr-2">
                Add Product
              </button>
              <button type="reset" class="btn btn-danger">
                Reset
              </button>

            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
<?php include('script.php'); ?>