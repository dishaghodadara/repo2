<?php include('../config.php'); ?>
<?php include('UserHeader.php'); ?>

<?php


if(isset($_GET['id'])){
    $product_id = $_GET['id'];
    $product_name = $_GET['name'];
}

// Insert Review
if (isset($_POST['btnreview'])) {
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $rating = $_POST['rating'];
    $review = mysqli_real_escape_string($link, $_POST['review']);
    $created_at = date('Y-m-d H:i:s');

    $insert = "INSERT INTO product_review 
               (product_id,product_name,name,rating,review,created_at)
               VALUES
               ('$product_id','$product_name','$name','$rating','$review','$created_at')";
    mysqli_query($link, $insert);
}

// Fetch Reviews
$reviews = mysqli_query($link, "SELECT * FROM product_review WHERE product_id='$product_id' ORDER BY id DESC");

$total_reviews = mysqli_num_rows($reviews);
$sum = 0;
$rating_count = [1=>0,2=>0,3=>0,4=>0,5=>0];

mysqli_data_seek($reviews, 0);
while ($row = mysqli_fetch_assoc($reviews)) {
    $sum += $row['rating'];
    $rating_count[$row['rating']]++;
}

$average = $total_reviews > 0 ? round($sum / $total_reviews, 1) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Reviews</title>

    <style>
        body{
            background:#f8f9fa;
            font-family:Arial;
        }

        .review-box{
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        .star{
            color:#ffa41c;
            font-size:20px;
        }

        .progress{
            background:#ddd;
            border-radius:10px;
            overflow:hidden;
            height:10px;
        }

        .progress-bar{
            background:#ffa41c;
            height:10px;
        }

        /* ===== SIDEBAR SHIFT FIX ONLY ===== */

        .content-page{
            transition: margin-left 0.3s ease;
        }

        /* IMPORTANT: change 250px if sidebar width different */
        body.sidebar-open .content-page{
            margin-left:250px;
        }
        .content-page{
    transition: margin-left 0.3s ease !important;
}

    </style>
</head>

<body>

<div class="content-page">
<div class="container-fluid">
<div class="row justify-content-center">

    <!-- WRITE REVIEW -->
    <div class="col-md-8 mt-4">
        <div class="review-box">
            <h4 class="mb-3">Write a Review</h4>

            <form method="POST">
                <input type="text" name="name" 
                       class="form-control mb-3" 
                       placeholder="Your Name" required>

                <select name="rating" 
                        class="form-control mb-3" required>
                    <option value="5">★★★★★ (5)</option>
                    <option value="4">★★★★ (4)</option>
                    <option value="3">★★★ (3)</option>
                    <option value="2">★★ (2)</option>
                    <option value="1">★ (1)</option>
                </select>

                <textarea name="review" 
                          class="form-control mb-3" 
                          rows="4"
                          placeholder="Write your review..." required></textarea>

                <button type="submit" 
                        name="btnreview" 
                        class="btn btn-warning">
                    Submit Review
                </button>
            </form>
        </div>
    </div>

    <!-- REVIEW SUMMARY -->
    <div class="col-md-8">
        <div class="review-box">
            <h4>Customer Reviews</h4>

            <h2><?= $average ?> <span class="star">★</span></h2>
            <p><?= $total_reviews ?> global ratings</p>

            <?php
            for ($i=5;$i>=1;$i--) {
                $percent = $total_reviews>0 ? ($rating_count[$i]/$total_reviews)*100 : 0;
            ?>
                <div class="d-flex align-items-center mb-2">
                    <span><?= $i ?> ★</span>
                    <div class="progress w-75 mx-2">
                        <div class="progress-bar" style="width:<?= $percent ?>%"></div>
                    </div>
                    <span><?= round($percent) ?>%</span>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- REVIEW LIST -->
    <div class="col-md-8">
        <?php
        mysqli_data_seek($reviews,0);
        while ($row = mysqli_fetch_assoc($reviews)) {
        ?>
            <div class="review-box">
                <strong><?= $row['name'] ?></strong><br>

                <?php
                for ($i=1;$i<=5;$i++){
                    echo $i <= $row['rating']
                    ? "<span class='star'>★</span>"
                    : "<span class='star' style='color:#ccc;'>★</span>";
                }
                ?>

                <p class="mt-2"><?= $row['review'] ?></p>
                <small class="text-muted">
                    <?= $row['created_at'] ?>
                </small>
            </div>
        <?php } ?>
    </div>

</div>
</div>
</div>

<?php include('UserFooter.php'); ?>
<?php include('UserScript.php'); ?>

<!-- ===== If sidebar toggle JS not already present ===== -->
<script>
function toggleSidebar(){
    document.body.classList.toggle("sidebar-open");
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    var sidebar = document.querySelector(".sidebar"); 
    var content = document.querySelector(".content-page");

    if(!sidebar || !content) return;

    function adjustContent() {
        if(sidebar.classList.contains("active") || 
           document.body.classList.contains("sidebar-open")) {

            var width = sidebar.offsetWidth;
            content.style.marginLeft = width + "px";
        } else {
            content.style.marginLeft = "0px";
        }
    }

    // Run on load
    adjustContent();

    // Observe class change on sidebar
    var observer = new MutationObserver(function() {
        adjustContent();
    });

    observer.observe(sidebar, { attributes: true });

});
</script>

</body>
</html>