<?php
include('../config.php');
include('UserHeader.php');
?>

<?php

// DELETE CODE
if (isset($_GET['delete_id'])) {

    $delete_id = $_GET['delete_id'];
    $uid = $_SESSION['id'];

    $delete_query = "DELETE FROM tbladdtocart 
                     WHERE id='$delete_id' 
                     AND customerid='$uid'";

    mysqli_query($link, $delete_query);

    // Redirect to refresh page
    echo "<script>
            alert('Product removed successfully');
            window.location='AddtoCart.php';
          </script>";
}


// INCREASE QTY
if (isset($_POST['increase'])) {
    $cart_id = $_POST['cart_id'];
    mysqli_query($link, "UPDATE tbladdtocart SET qty = qty + 1 WHERE id='$cart_id'");
    echo "<script>window.location='AddtoCart.php';</script>";
}

// DECREASE QTY
if (isset($_POST['decrease'])) {
    $cart_id = $_POST['cart_id'];

    mysqli_query($link, "
        UPDATE tbladdtocart 
        SET qty = IF(qty > 1, qty - 1, 1) 
        WHERE id='$cart_id'
    ");

    echo "<script>window.location='AddtoCart.php';</script>";
}


if(isset($_GET['wishlist_id'])) {

    $wid = $_GET['wishlist_id'];
    $uid = $_SESSION['id'];
    $fetch = mysqli_query($link, "SELECT * FROM tbladdtocart WHERE id='$wid'");
$data = mysqli_fetch_assoc($fetch);
$pid = $data['productid'];
//    $pid = isset($_GET['prod_id']) ? $_GET['prod_id'] : 0;

    $fetch = mysqli_query($link, "SELECT * FROM tbladdtocart WHERE id='$wid'");
    $data = mysqli_fetch_assoc($fetch);

    mysqli_query($link, "
        INSERT INTO tblwishlist (product_id,customerid, product_name, product_price, image)
        VALUES ('$pid','$uid', '{$data['product_name']}', '{$data['product_price']}', '{$data['image']}')
    ");

    //mysqli_query($link, "DELETE FROM tbladdtocart WHERE id='$wid'");

    echo "<script>
            alert('Moved to Wishlist');
            window.location='AddtoCart.php';
          </script>";
}
?>

<style>
    :root {
        --primary-text-color: #333;
        --secondary-text-color: #757575;
        --discount-color: #1a9e5e;
        --light-green-bg: #e6f7ef;
        --border-color: #e0e0e0;
        --background-color: #f8f8f8;
        --white: #fff;
    }

    /* 1. REMOVED flex from body so header stays on top */
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: var(--background-color);
        margin: 0;
        color: var(--primary-text-color);
    }

    /* 2. Added a wrapper to center ONLY the cart card */
    .cart-page-wrapper {
        display: flex;
        justify-content: center;
        padding: 40px 15px;
    }

    .cart-container {
        background-color: var(--white);
        width: 100%;
        max-width: 480px;
        /* Mobile-style width */
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .product-img-box {
        width: 100%;
        height: 280px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .product-img-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .product-info-box {
        padding: 20px;
        text-align: center;
    }

    .selection-controls {
        display: flex;
        gap: 10px;
        justify-content: center;
        padding-bottom: 20px;
    }

    .select-button {
        background: #f9f9f9;
        border: 1px solid var(--border-color);
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 14px;
    }

    .action-buttons {
        display: flex;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }

    .action-btn {
        flex: 1;
        padding: 15px;
        background: white;
        border: none;
        cursor: pointer;
        font-weight: 500;
    }

    .action-btn:first-child {
        border-right: 1px solid var(--border-color);
    }

    .price-details {
        padding: 20px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 20px;
        background: #fafafa;
        border-top: 1px solid var(--border-color);
        font-weight: bold;
        font-size: 18px;
    }
</style>

<div class="container mt-4">
    <div class="row">

        <?php
        $uid = $_SESSION['id'];
        $sql = "SELECT * FROM tbladdtocart WHERE customerid='$uid'";
        $result = mysqli_query($link, $sql);
        $grandTotal = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>

                <div class="col-md-6 col-sm-12 mb-4"> <!-- 2 per row -->
                    <div class="card shadow-sm h-100">

                        <img src="../assets/UserStyle/img/<?= $row['image'] ?>"
                            class="card-img-top p-3"
                            style="height:200px; object-fit:contain;">

                        <div class="card-body text-center">
                           
                            <h5><?= $row['product_name'] ?></h5>
                           
                            <h6 class="text-success">₹<?= $row['product_price'] ?></h6>
                            <div class="price-details">
                                <p class="text-muted small fw-bold mb-3">PRICE DETAILS</p>
                                <div class="selection-controls">
                                    <div class="select-button"><?= $row['discount'] ?></div>
                                    <form method="POST" class="d-flex justify-content-center align-items-center gap-2">
                                        <input type="hidden" name="cart_id" value="<?= $row['id']; ?>">
                                        <input type="hidden" name="prod_id" value="<?= $row['productid']; ?>">

                                        <button type="submit" name="decrease" class="btn btn-sm btn-outline-secondary">-</button>

                                        <span><?= $row['qty']; ?></span>

                                        <button type="submit" name="increase" class="btn btn-sm btn-outline-secondary">+</button>
                                    </form>
                                </div>

                                <div class="action-buttons">
                                    <a href="AddtoCart.php?wishlist_id=<?= $row['id']; ?>"
                                        class="action-btn text-primary">
                                        <i class="far fa-heart me-2"></i>Move to Wishlist
                                    </a>
                                    <a href="AddToCart.php?delete_id=<?= $row['id']; ?>"
                                        class="action-btn text-danger"
                                        onclick="return confirm('Are you sure you want to remove this cart product?');">
                                        <i class="fas fa-trash me-2"></i>Remove
                                    </a>
                                </div>
                                <div class="price-row">
                                    <span>Price (1 item)</span>
                                    <?php
                                    $itemTotal = $row['product_price'] * $row['qty'];
                                    $grandTotal += $itemTotal;
                                    ?>
                                    <span>₹<?= $itemTotal ?></span>
                                </div>
                                <div class="price-row text-success">
                                    <span>Discount</span>
                                    <span>- ₹0</span>
                                </div>
                            </div>

                            <div class="total-row">
                                <span>Total Amount</span>
                                <span>₹<?= $grandTotal ?></span>
                            </div>

                        </div>

                    </div>
                </div>

            <?php }
            ?>
            <!-- <div class="p-3">
                    <a href="order_now.php?id=<?php echo $row['id']; ?>" class="btn btn-warning w-100 py-3 fw-bold">PLACE ORDER</a>
                                <button class="btn btn-warning w-100 py-3 fw-bold">PLACE ORDER</button>
                            </div> -->
                            <div class="col-12 text-end p-3">
    <div class="card p-3 shadow-sm">
        <h4>Total Payable: ₹<?= $grandTotal ?></h4>
        <a href="checkout_products.php" class="btn btn-warning btn-lg fw-bold">PROCEED TO CHECKOUT</a>
    </div>
</div>
            <?php
        } // end if
        else {
            ?>
            <div class="col-12 text-center mt-5">
                <div class="no-product-wrapper">
                    <!-- <i class="fas fa-box-open fa-4x text-muted mb-3"></i> -->
                    <img src="../assets/UserStyle/img/shopping_girl.jpg" alt="" width="200px" height="200px" class="mb-3">
                    <h3 class="text-orange">Your Cart is Empty</h3>
                    <p class="text-secondary">Just relax, let us help you find some first-class products</p>
                    <a href="Home.php" class="btn btn-primary mt-2 mb-3">Start Shopping</a>
                </div>
            </div>
        <?php
        }
        ?>
  

    </div>
</div>

<?php
include('UserFooter.php');
include('UserScript.php');
?>