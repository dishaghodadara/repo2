<?php include('config.php') ?>
<?php include('sidebar.php') ?>



<div class="content-page">
    <div class="container-fluid add-form-list">


        <?php
        if (isset($_GET['id'])) {

            $id = intval($_GET['id']);

            $sql = "SELECT * FROM tblcategory";
            $result = mysqli_query($link, $sql);
            $row = mysqli_fetch_assoc($result)
        ?>
            <form action="" method="post">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Edit category</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="page-list-category.html" data-toggle="validator" novalidate="true">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <input type="file" class="form-control image-file" name="pic" id="pic" accept="image/*" value="<?= $row['image'] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>catagory </label>
                                                <select name="cat" class="form-control" required>
                                                    <option value="">Select category</option>
                                                    <?php

                                                    $supplier = mysqli_query($link, "SELECT * FROM tblcategory");
                                                    while ($res = mysqli_fetch_assoc($supplier)) {
                                                    ?>
                                                        <option value="<?= $res['category'] ?>">
                                                            <?= $res['category'] ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Code </label>
                                            <input type="text" name="code" id="code" class="form-control" required="" value="<?= $row['code'] ?>">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="btnedit" id="btnedit">Edit category</button>
                                    <button type="reset" class="btn btn-danger">Reset</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php }

        if (isset($_POST['btnedit'])) {
            $image = $_POST["pic"];

            $category = $_POST["cat"];
            echo $category;
            $code = $_POST["code"];
            $insert_query = "update tblcategory set image = '$image',code = '$code',category = '$category' where id='$id'";
            if (mysqli_query($link, $insert_query)) {
                echo "<script> alert('Category Edited'); </script>";
            } else {
                echo "<script> alert('Error in edit category'); </script>";
            }
            mysqli_close($link);
        }



        ?>




        <!-- Page end  -->
    </div>
</div>

<?php include('footer.php') ?>
<?php include('script.php') ?>
<?php include('link.php') ?>