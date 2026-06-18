<?php include('../config.php')?>
<?php include('SttafHeader.php')?>
<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <?php
                        // 1. DYNAMIC FILTER LOGIC
                        $filter_text = "Product List";
                        $sql = "SELECT * FROM product";

                        if (isset($_GET['filter']) && $_GET['filter'] == 'low') {
                            $sql .= " WHERE quantity < 10"; // Only fetch items with qty < 10
                            $filter_text = "Low Stock Alerts";
                        }

                        $sql .= " ORDER BY id DESC";
                        $result = mysqli_query($link, $sql);
                        ?>
                        
                        <h4 class="mb-3"><?php echo $filter_text; ?></h4>
                        <p class="mb-0">
                            The product list effectively dictates product presentation and provides space<br>
                            to list your products and offering in the most appealing way.
                        </p>
                    </div>

                    <div class="d-flex align-items-center">
                        <?php if (isset($_GET['filter'])): ?>
                            <a href="product_list.php" class="btn btn-light mr-2">Clear Filter</a>
                        <?php endif; ?>
                        <a href="addProduct.php" class="btn btn-primary add-list">
                            <i class="las la-plus mr-3"></i>Add Product
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                    <table class="data-tables table mb-0 tbl-server-info dataTable no-footer" id="DataTables_Table_0">
                        <thead class="bg-white text-uppercase">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Code</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Brand Name</th>
                                <th>Cost</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)){ 
                                // 2. VISUAL FEEDBACK: Highlight low stock rows
                                $row_class = ($row['quantity'] < 10) ? 'table-danger' : '';
                            ?>
                            <tr class="<?php echo $row_class; ?>">
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <img src="../assets/UserStyle/img/<?= $row['image'] ?>" width="60" height="60" style="border-radius:8px; object-fit: cover;"><br>
                                    <strong><?php echo $row['productname']; ?></strong>
                                </td>
                                <td><?php echo $row['code']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td>$<?php echo $row['price']; ?></td>
                                <td><?php echo $row['brand_name']; ?></td>
                                <td>$<?php echo $row['cost']; ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['quantity'] < 10) ? 'badge-danger' : 'badge-light'; ?>">
                                        <?php echo $row['quantity']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center list-action">
                                        
                                        <a class="badge bg-success mr-2" href="edit_product.php?id=<?php echo $row['id']; ?>">
                                            <i class="ri-pencil-line mr-0"></i>
                                        </a>
                                        <a class="badge bg-warning mr-2" href="delete_product.php?id=<?php echo $row['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="ri-delete-bin-line mr-0"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php include('footer.php')?>
    </div>
</div>

<?php include('script.php')?>
<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#DataTables_Table_0')) {
        $('#DataTables_Table_0').DataTable().destroy();
    }
    $('#DataTables_Table_0').DataTable({
        paging: true, // Re-enabled paging for better navigation
        info: true,
        searching: true // Enables the search bar to find specific products
    });
});
</script>