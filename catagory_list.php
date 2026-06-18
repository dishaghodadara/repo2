<?php include('../config.php') ?>
<?php include('SttafHeader.php')?>

<?php

 if(isset($_POST['btndelete'])){
        $id = $_POST['txtid'];
        $delete = "delete from tblcategory where id='$id'";
        if(mysqli_query($link,$delete)){
            echo "<script>alert('Category deleted successfully');</script>";
            exit;
        }
        else{
            echo "<script>alert('Error')</script>";
        }
     }

     if(isset($_POST['btnedit'])){
         $id = $_POST['txtid'];
        //  session_start($id);
         header("Location:editCategory.php?id='$id'");
         exit();
     }
?>

<div class="content-page">
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">Category List</h4>
                        <p class="mb-0">Use category list as to describe your overall core business from the provided list. <br>
                        Click the name of the category where you want to add a list item. .</p>
                    </div>
                    <a href="addCategory.php" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Category</a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                <table class="data-table table mb-0 tbl-server-info">
                    <thead class="bg-white text-uppercase">
                        <tr class="ligth ligth-data">
                            <th>
                                <div class="checkbox d-inline-block">
                                    <input type="checkbox" class="checkbox-input" id="checkbox1">
                                    <label for="checkbox1" class="mb-0"></label>
                                </div>
                            </th>
                           
                            <th>Image</th>
                            <th>Code</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                                        <?php
    $sql = "SELECT * FROM tblcategory";
    $result = mysqli_query($link, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
                    <tr class="text-success">
                        <td><?= $row['id'] ?></td>
                       
                        <td>
                        <!-- <img src="<?=$row['image'] ?>" alt="" style="height: 80px;weidth : 80px;">     -->
                         <img src="../assets/images/table/product/<?= $row['image'] ?>" alt="" style="height:80px; width:80px;">

                        </td>
                        <td><?= $row['code'] ?></td>
                        <td><?= $row['category'] ?></td>
                        <!-- <td>
                            <form method="post"
                                onsubmit="return confirm('Are you sure you want to delete this catagory?');">
                                <input type="hidden" name="txtid" value="<?= $row['id'] ?>">
                                <button type="submit" name="btndelete" class="btn btn-danger">Delete</button>
                            </form>
                        </td> -->
                        <td>
                                <div class="d-flex align-items-center list-action">

 
                              <form method="post" onsubmit="return confirm('Are you sure you want to delete this catagory?');">       
                                <a class="badge bg-success mr-2" href="editCategory.php?id=<?= $row['id'] ?>">
                                                            <i class="ri-pencil-line mr-0"></i>
                                 </a>
                                 
                                <input type="hidden" name="txtid" value="<?= $row['id'] ?>">
            
                                  <a class="badge bg-warning mr-2" href="deleteCategory.php?id=<?= $row['id'] ?>" name="btndelete">
                                                            <i class="ri-delete-bin-line mr-0"></i> 
                                </a>

                                     <!-- <button type="submit" name="btnedit" class="btn btn-success">Edit</button> -->
                                         <!-- <form method="post" -->
                                <!-- onsubmit="return confirm('Are you sure you want to delete this catagory?');"> -->
                                <!-- <input type="hidden" name="txtid" value="<?= $row['id'] ?>"> -->
                               
                                <!-- <button type="submit" name="btndelete" class="btn btn-danger">Delete</button> -->
                                  <!-- <a class="badge bg-warning mr-2" type="button" data-toggle="tooltip" name="btndelete" data-placement="top" title="" data-original-title="Delete" href="#"> -->
                                        <!-- <i class="ri-delete-bin-line mr-0"></i></a> -->
                            </form>
                                   
                                </div>
                         </td>
                    </tr>

                    <?php } ?>
                   
                </table>
            </div>
        </div>
    </div>
        <!-- Page end  -->
    </div>
    </div>

<?php include('footer.php')?>
<?php include('script.php')?>
<?php include('link.php')?>
