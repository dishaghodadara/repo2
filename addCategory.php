<?php include('../config.php') ?>
<?php include('SttafHeader.php') ?>


<?php
if(isset($_POST['btnadd']))
    {
        $image = $_POST["pic"];
        $pname = $_POST["pname"];
        $category = $_POST["cat"];
        echo $category;
        $code = $_POST["code"];
        $insert_query = "insert into tblcategory (prod_name,image,code,category) values ('$pname','$image','$code','$category')";
        if(mysqli_query($link,$insert_query))
            {
                echo "<script> alert('Category Inserted'); </script>";

            }
            else
                {
                    echo "<script> alert('Error in add category'); </script>";
                }
                mysqli_close($link);
     }

    
?>
<div class="content-page">
    <div class="container-fluid add-form-list">
        <form action="" method="post">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add category</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="page-list-category.html" data-toggle="validator" novalidate="true">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Image</label>
                                        <input type="file" class="form-control image-file" name="pic" id="pic" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Product Name </label>
                                        <input type="text" name="pname" id="pname" class="form-control" placeholder="Enter Product Name" >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Category </label>
                                        <div class="dropdown bootstrap-select form-control">
                                            <select name="cat" id="cat" class="selectpicker form-control" data-style="py-0">
                                                <option value="Beauty">Beauty</option>
                                                <option value="Grocery">Grocery</option>
                                                <option value="Food">Food</option>
                                                <option value="Furniture">Furniture</option>
                                                <option value="Shoes">Shoes</option>
                                                <option value="Frames">Frames</option>
                                                <option value="Jewellery">Jewellery</option>
                                                <option value="Jewellery">Electronics</option>
                                            </select>
                                            <!-- <button type="button" tabindex="-1" class="btn dropdown-toggle py-0" data-toggle="dropdown" role="combobox" aria-owns="bs-select-1" aria-haspopup="listbox" aria-expanded="false" title="Beauty">
                                            </button> -->
                                            <div class="dropdown-menu ">
                                                <div class="inner show" role="listbox" id="bs-select-1" tabindex="-1">
                                                    <ul class="dropdown-menu inner show" role="presentation"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Code </label>
                                        <input type="text" name="code" id="code" class="form-control" placeholder="Enter Code" required="">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" name="btnadd" id="btnadd">Add category</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </form>
        <!-- Page end  -->
    </div>
</div>

<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>